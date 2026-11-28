<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;


class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => [
                'nullable',
                ValidationRule::exists('categories', 'id')->where(fn ($query) => $query
                    ->where('company_id', $companyId)
                    ->orWhereNull('company_id')
                ),
            ],
            'sort' => ['nullable', ValidationRule::in(['id', 'name', 'category', 'stock', 'stock_minimo', 'precio_compra'])],
            'direction' => ['nullable', ValidationRule::in(['asc', 'desc'])],
        ]);

        $sort = $validated['sort'] ?? 'id';
        $direction = $validated['direction'] ?? 'desc';
        $sortColumns = [
            'id' => 'products.id',
            'name' => 'products.name',
            'category' => 'categories.name',
            'stock' => 'products.stock',
            'stock_minimo' => 'products.stock_minimo',
            'precio_compra' => 'products.precio_compra',
        ];

        $query = Product::with('category')
            ->select('products.*')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('products.company_id', $companyId);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'like', "%$search%")
                  ->orWhere('products.id', 'like', "%$search%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('products.category_id', $validated['category_id']);
        }

        $query->orderBy($sortColumns[$sort], $direction)
            ->orderBy('products.id', 'desc');

        $products = $query->paginate(20)->appends($request->query());
        $categories = $this->companyCategories($companyId);

        return view('inventory.index', compact('products', 'categories', 'sort', 'direction'));
    }

    public function create()
    {
        $categories = $this->companyCategories(auth()->user()->company_id);
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => [
                'required',
                ValidationRule::exists('categories', 'id')->where(fn ($query) => $query->where('company_id', auth()->user()->company_id)->orWhereNull('company_id')),
            ],
            'stock' => 'required|integer|min:0|max:1000000',
            'stock_minimo' => 'required|integer|min:0|max:1000000',
            'precio_compra' => 'required|numeric|min:0|max:999999999'
        ]);

        $validated['company_id'] = auth()->user()->company_id;
        Product::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Producto creado exitosamente');
    }

    public function edit(Product $product)
    {
        $this->ensureCompanyProduct($product);
        $categories = $this->companyCategories(auth()->user()->company_id);
        $recentMovements = Movement::where('product_id', $product->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('inventory.edit', compact('product', 'categories', 'recentMovements'));
    }

    public function update(Request $request, Product $product)
    {
        $this->ensureCompanyProduct($product);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => [
                'required',
                ValidationRule::exists('categories', 'id')->where(fn ($query) => $query->where('company_id', $product->company_id ?? auth()->user()->company_id)->orWhereNull('company_id')),
            ],
            'stock' => 'required|integer|min:0|max:1000000',
            'stock_minimo' => 'required|integer|min:0|max:1000000',
            'precio_compra' => 'required|numeric|min:0|max:999999999'
        ]);

        $validated['company_id'] = $product->company_id ?? auth()->user()->company_id;
        $product->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(Product $product)
    {
        $this->ensureCompanyProduct($product);
        $product->delete();
        return redirect()->route('inventory.index')
            ->with('success', 'Producto eliminado exitosamente');
    }

    public function show(Product $product)
    {
        $this->ensureCompanyProduct($product);
        $movements = $product->movements()->orderBy('created_at', 'desc')->paginate(20);
        return view('inventory.show', [
            'product' => $product,
            'movements' => $movements,
            'reasonOptions' => $this->movementReasonOptions(),
        ]);
    }

    public function storeMovement(Request $request, Product $product)
    {
        $this->ensureCompanyProduct($product);
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:1000000',
            'reason' => ['required', 'string', ValidationRule::in($this->movementReasonOptions())],
        ]);

        if ($validated['quantity'] > $product->stock) {
            return back()
                ->withErrors(['quantity' => 'La cantidad supera el stock disponible.'])
                ->withInput();
        }

        Movement::create([
            'product_id' => $product->id,
            'company_id' => $product->company_id ?? auth()->user()->company_id,
            'user_id' => auth()->id(),
            'type' => 'salida',
            'quantity' => $validated['quantity'],
            'reason' => $validated['reason'],
        ]);

        return redirect()->route('inventory.show', $product)
            ->with('success', 'Salida registrada correctamente.');
    }

    private function companyCategories(int $companyId)
    {
        return Category::where(function ($query) use ($companyId) {
            $query->where('company_id', $companyId)
                ->orWhereNull('company_id');
        })
            ->orderBy('name')
            ->get();
    }

    private function ensureCompanyProduct(Product $product): void
    {
        if (($product->company_id ?? null) !== auth()->user()->company_id) {
            abort(403);
        }
    }

    private function movementReasonOptions(): array
    {
        return [
            'Venta',
            'Ajuste físico',
            'Traslado',
            'Devolución',
            'Merma',
            'Inventario inicial',
            'Corrección',
        ];
    }
}
