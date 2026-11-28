<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Category;
use App\Models\User;
use App\Models\Role;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Las credenciales no son válidas.']);
        }

        if (!$user->company || !$user->company->is_active) {
            return back()->withErrors(['email' => 'La empresa no está activa.']);
        }

        // En desarrollo: permitir login sin email verificado
        // En producción: requerir email verificado
        if (!$user->email_verified_at && !$this->isDevelopment()) {
            return redirect()->route('verification.notice', ['email' => $user->email])
                ->with('info', 'Por favor verifica tu email antes de continuar.');
        }

        auth()->login($user, $request->filled('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Bienvenido ' . $user->name);
    }

    /**
     * Verificar si estamos en desarrollo
     */
    private function isDevelopment(): bool
    {
        return config('app.env') === 'local' ||
               in_array(request()->ip(), ['127.0.0.1', 'localhost', '::1']);
    }

    /**
     * Mostrar formulario de registro de empresa
     */
    public function showRegister()
    {
        return view('auth.register', [
            'companyTypes' => Company::companyTypes(),
        ]);
    }

    /**
     * Procesar registro de empresa
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255', 'unique:companies,name'],
            'company_type' => ['required', 'string', Rule::in(array_keys(Company::companyTypes()))],
            'company_email' => ['required', 'email', 'unique:companies,email'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Crear empresa
                $company = Company::create([
                    'name' => $validated['company_name'],
                    'company_type' => $validated['company_type'],
                    'email' => $validated['company_email'],
                    'phone' => $validated['company_phone'] ?? null,
                    'is_active' => true,
                ]);

                foreach (Company::defaultCategoriesForType($company->company_type) as $categoryData) {
                    Category::firstOrCreate(
                        [
                            'company_id' => $company->id,
                            'name' => $categoryData['name'],
                        ],
                        [
                            'description' => $categoryData['description'] ?? null,
                        ]
                    );
                }

                // Crear usuario admin de la empresa
                $adminUser = User::create([
                    'company_id' => $company->id,
                    'name' => $validated['admin_name'],
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'admin_empresa', // Mantener compatibilidad
                ]);

                // Crear roles por defecto para la empresa
                $defaultRoles = Role::getDefaultRoles($company);
                $roleObjects = [];
                foreach ($defaultRoles as $roleData) {
                    $role = Role::create([
                        'company_id' => $company->id,
                        'name' => $roleData['name'],
                        'description' => $roleData['description'],
                        'permissions' => $roleData['permissions'],
                        'is_active' => true,
                    ]);
                    $roleObjects[$roleData['name']] = $role;
                }

                // Asignar rol admin_empresa al usuario
                $adminUser->roles()->attach($roleObjects['admin_empresa']->id);

                // Enviar notificación de verificación de email
                $adminUser->notify(new VerifyEmailNotification($adminUser));
            });

            return redirect()->route('verification.link', ['email' => $validated['admin_email']])
                ->with('success', 'Empresa registrada exitosamente. Por favor verifica tu email para continuar.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al registrar la empresa: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar enlace de verificación para desarrollo
     */
    public function showVerificationLink()
    {
        abort_unless($this->isDevelopment(), 404);

        $email = request()->query('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Usuario no encontrado.']);
        }

        if ($user->email_verified_at) {
            return redirect()->route('dashboard')->with('info', 'Tu email ya ha sido verificado.');
        }

        $token = hash('sha256', $user->email . $user->id . config('app.key'));
        $verificationUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'email.verify',
            now()->addMinutes(60),
            [
                'email' => $user->email,
                'token' => $token,
            ]
        );

        return view('auth.verification-link', compact('verificationUrl', 'email'));
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }
}
