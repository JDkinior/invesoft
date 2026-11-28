<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Product;
use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(PurchaseOrder::statuses())],
            'product_id' => [
                'nullable',
                Rule::exists('products', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'sort' => ['nullable', Rule::in(['id', 'product', 'quantity', 'status', 'creator', 'due_date'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $sort = $validated['sort'] ?? 'id';
        $direction = $validated['direction'] ?? 'desc';
        $sortColumns = [
            'id' => 'purchase_orders.id',
            'product' => 'products.name',
            'quantity' => 'purchase_orders.quantity',
            'status' => 'purchase_orders.status',
            'creator' => 'users.name',
            'due_date' => 'purchase_orders.due_date',
        ];

        $query = PurchaseOrder::with('product', 'creator')
            ->select('purchase_orders.*')
            ->join('products', 'purchase_orders.product_id', '=', 'products.id')
            ->leftJoin('users', 'purchase_orders.created_by', '=', 'users.id')
            ->where('products.company_id', $companyId);

        if ($request->filled('status')) {
            $query->where('purchase_orders.status', $validated['status']);
        }

        if ($request->filled('product_id')) {
            $query->where('purchase_orders.product_id', $validated['product_id']);
        }

        $query->orderBy($sortColumns[$sort], $direction)
            ->orderBy('purchase_orders.id', 'desc');

        $orders = $query->paginate(20)->appends($request->query());
        $statuses = PurchaseOrder::statuses();
        $products = Product::where('company_id', $companyId)->get();

        return view('procurement.index', compact('orders', 'statuses', 'products', 'sort', 'direction'));
    }

    public function create(Request $request)
    {
        $companyId = auth()->user()->company_id;
        $products = Product::where('company_id', $companyId)->get();
        $product = null;

        if ($request->filled('product_id')) {
            $product = Product::where('company_id', $companyId)->find($request->product_id);
        }

        return view('procurement.create', compact('products', 'product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                Rule::exists('products', 'id')->where(fn ($query) => $query->where('company_id', Auth::user()->company_id)),
            ],
            'quantity' => 'required|integer|min:1|max:1000000',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000'
        ], [
            'due_date.after_or_equal' => 'La fecha de vencimiento debe ser hoy o una fecha posterior.',
            'due_date.required' => 'La fecha de vencimiento es obligatoria.',
            'due_date.date' => 'La fecha de vencimiento no tiene un formato válido.',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['company_id'] = Auth::user()->company_id;
        $validated['status'] = 'pending';

        // Asegurar que el producto pertenece a la empresa del usuario
        $product = Product::where('id', $validated['product_id'])
            ->where('company_id', Auth::user()->company_id)
            ->first();

        if (!$product) {
            return back()->with('error', 'Producto no encontrado para su empresa');
        }

        PurchaseOrder::create($validated);

        return redirect()->route('procurement.index')
            ->with('success', 'Orden de compra creada exitosamente');
    }

    public function edit(PurchaseOrder $order)
    {
        $companyId = auth()->user()->company_id;
        abort_unless($order->product->company_id === $companyId, 403);
        $products = Product::where('company_id', $companyId)->get();
        return view('procurement.edit', compact('order', 'products'));
    }

    public function update(Request $request, PurchaseOrder $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'No se puede editar una orden que no está pendiente');
        }

        $companyId = auth()->user()->company_id;
        if (($order->product->company_id ?? null) !== $companyId) {
            return back()->with('error', 'Orden no encontrada para su empresa');
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:1000000',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000'
        ], [
            'due_date.after_or_equal' => 'La fecha de vencimiento debe ser hoy o una fecha posterior.',
            'due_date.required' => 'La fecha de vencimiento es obligatoria.',
            'due_date.date' => 'La fecha de vencimiento no tiene un formato válido.',
        ]);

        $order->update($validated);

        return redirect()->route('procurement.index')
            ->with('success', 'Orden actualizada exitosamente');
    }

    public function markAsReceived(PurchaseOrder $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Solo se pueden marcar como recibidas órdenes pendientes');
        }

        $companyId = auth()->user()->company_id;
        if (($order->product->company_id ?? null) !== $companyId) {
            return back()->with('error', 'Orden no encontrada para su empresa');
        }

        try {
            DB::transaction(function() use ($order) {
                // Actualizar orden
                $order->update(['status' => 'received']);

                // Crear movimiento de entrada
                Movement::create([
                    'product_id' => $order->product_id,
                    'company_id' => $order->product->company_id ?? Auth::user()->company_id,
                    'type' => 'entrada',
                    'quantity' => $order->quantity,
                    'reason' => 'Purchase Order #' . $order->id,
                    'user_id' => Auth::id()
                ]);
            });

            return back()->with('success', 'Orden marcada como recibida');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al procesar la orden: ' . $e->getMessage());
        }
    }

    public function cancel(PurchaseOrder $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Solo se pueden cancelar órdenes pendientes');
        }

        $companyId = auth()->user()->company_id;
        if (($order->product->company_id ?? null) !== $companyId) {
            return back()->with('error', 'Orden no encontrada para su empresa');
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Orden cancelada exitosamente');
    }

    public function destroy(PurchaseOrder $order)
    {
        if ($order->status === 'received') {
            return back()->with('error', 'No se pueden eliminar órdenes recibidas');
        }
        $companyId = auth()->user()->company_id;
        if (($order->product->company_id ?? null) !== $companyId) {
            return back()->with('error', 'Orden no encontrada para su empresa');
        }

        $order->delete();
        return redirect()->route('procurement.index')
            ->with('success', 'Orden eliminada exitosamente');
    }
}
