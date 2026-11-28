<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Listar usuarios de la empresa del admin
     */
    public function index()
    {
        $company = auth()->user()->company;
        $users = User::where('company_id', $company->id)->with('roles')->paginate(15);

        return view('admin.users.index', compact('users', 'company'));
    }

    /**
     * Mostrar formulario para crear usuario
     */
    public function create()
    {
        $company = auth()->user()->company;
        $roles = Role::where('company_id', $company->id)->where('is_active', true)->get();

        return view('admin.users.create', compact('roles', 'company'));
    }

    /**
     * Guardar nuevo usuario
     */
    public function store(Request $request)
    {
        $company = auth()->user()->company;

        $request->merge([
            'generate_email' => $request->boolean('generate_email'),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:users'],
            'generate_email' => ['sometimes', 'boolean'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array'],
            'roles.*' => [
                Rule::exists('roles', 'id')->where(fn ($query) => $query
                    ->where('company_id', $company->id)
                    ->where('is_active', true)
                ),
            ],
        ]);

        $email = $validated['email'] ?? null;

        if ($request->boolean('generate_email')) {
            $email = $this->generateCompanyEmailFromName($validated['name'], $company->email);
        }

        if (! $email) {
            return back()->withErrors(['email' => 'Debes proporcionar un correo o activar la generación automática.'])->withInput();
        }

        if (User::where('email', $email)->exists()) {
            return back()->withErrors(['email' => 'El correo generado ya existe. Prueba con otro nombre o desactiva la generación automática.'])->withInput();
        }

        try {
            $user = User::create([
                'company_id' => $company->id,
                'name' => $validated['name'],
                'email' => $email,
                'password' => Hash::make($validated['password']),
                'role' => 'user', // Compatibilidad con sistema anterior
            ]);

            // Asignar roles seleccionados
            $user->roles()->attach($validated['roles']);

            // Enviar notificación (opcional)
            event(new Registered($user));

            return redirect()->route('users.index')
                ->with('success', 'Usuario creado exitosamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al crear el usuario: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar formulario para editar usuario
     */
    public function edit(User $user)
    {
        $this->ensureUserBelongsToCurrentCompany($user);

        $company = auth()->user()->company;
        $roles = Role::where('company_id', $company->id)->where('is_active', true)->get();
        $userRoles = $user->roles()->pluck('roles.id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'userRoles', 'company'));
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, User $user)
    {
        $this->ensureUserBelongsToCurrentCompany($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array'],
            'roles.*' => [
                Rule::exists('roles', 'id')->where(fn ($query) => $query
                    ->where('company_id', auth()->user()->company_id)
                    ->where('is_active', true)
                ),
            ],
        ]);

        try {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
            ]);

            // Actualizar roles
            $user->roles()->sync($validated['roles']);

            return redirect()->route('users.index')
                ->with('success', 'Usuario actualizado exitosamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al actualizar el usuario: ' . $e->getMessage()]);
        }
    }

    /**
     * Eliminar usuario
     */
    public function destroy(User $user)
    {
        $this->ensureUserBelongsToCurrentCompany($user);

        try {
            // No permitir eliminar al único admin
            if ($user->hasRole('admin_empresa')) {
                $companyId = $user->company_id;
                $adminCount = User::whereHas('roles', function ($q) use ($companyId) {
                    $q->where('name', 'admin_empresa')
                      ->where('company_id', $companyId);
                })->count();

                if ($adminCount === 1) {
                    return back()->withErrors(['error' => 'No puedes eliminar el único administrador de la empresa.']);
                }
            }

            $user->delete();

            return redirect()->route('users.index')
                ->with('success', 'Usuario eliminado exitosamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al eliminar el usuario: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar usuario
     */
    public function show(User $user)
    {
        $this->ensureUserBelongsToCurrentCompany($user);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Asegurar que el usuario objetivo pertenece a la misma empresa del usuario autenticado.
     */
    private function ensureUserBelongsToCurrentCompany(User $user): void
    {
        $currentUser = auth()->user();

        abort_unless(
            $currentUser && $currentUser->company_id === $user->company_id,
            403,
            'No tienes permisos para gestionar este usuario.'
        );
    }

    private function generateCompanyEmailFromName(string $name, ?string $companyEmail): ?string
    {
        if (! $companyEmail || ! str_contains($companyEmail, '@')) {
            return null;
        }

        [$localPart, $domain] = explode('@', $companyEmail, 2);
        $localPart = Str::slug($name, '.');

        if ($localPart === '') {
            return null;
        }

        $baseEmail = $localPart . '@' . $domain;
        $email = $baseEmail;
        $suffix = 1;

        while (User::where('email', $email)->exists()) {
            $email = $localPart . $suffix . '@' . $domain;
            $suffix++;
        }

        return $email;
    }
}
