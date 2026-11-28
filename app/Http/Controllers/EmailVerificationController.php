<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Events\Verified;

class EmailVerificationController extends Controller
{
    /**
     * Mostrar el aviso de verificación de correo
     */
    public function notice(Request $request)
    {
        $email = $request->query('email');
        return view('auth.verify-email', compact('email'));
    }

    /**
     * Verificar el correo usando el token
     */
    public function verify(Request $request, $email, $token)
    {
        if (!$request->hasValidSignature()) {
            return redirect()->route('verification.notice', ['email' => $email])
                ->withErrors(['token' => 'El enlace de verificación no es válido o expiró.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Usuario no encontrado.']);
        }

        if ($user->email_verified_at) {
            return redirect()->route('dashboard')->with('info', 'Tu correo ya ha sido verificado.');
        }

        // Verificar el token (usando hash)
        $expectedToken = hash('sha256', $email . $user->id . config('app.key'));
        if (!hash_equals($expectedToken, (string) $token)) {
            return redirect()->route('verification.notice', ['email' => $email])
                ->withErrors(['token' => 'Token inválido o expirado.']);
        }

        // Marcar correo como verificado
        $user->update(['email_verified_at' => now()]);
        event(new Verified($user));

        auth()->login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', '¡Correo verificado correctamente! Bienvenido a Invesoft.');
    }

    /**
     * Reenviar correo de verificación
     */
    public function resend(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No encontramos un usuario con ese correo.']);
        }

        if ($user->email_verified_at) {
            return redirect()->route('dashboard')->with('info', 'Tu correo ya ha sido verificado.');
        }

        $user->notify(new \App\Notifications\VerifyEmailNotification($user));

        return back()->with('success', 'Se ha enviado un nuevo enlace de verificación.');
    }
}
