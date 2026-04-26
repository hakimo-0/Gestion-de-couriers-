<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{
    // ✅ Login
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email','password'), $request->remember)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.']);
    }

    // ✅ Register
    public function register(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
        'code_admin' => 'nullable|string',
    ]);

    // Ila dkhel code secret = directeur, sinon = secretaire
    $role = ($request->code_admin === 'ORMVATF2025') ? 'directeur' : 'secretaire';

    User::create([
        'username' => $request->username,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => $role,
    ]);

    return redirect()->route('login')->with('success', 'Compte créé avec succès !');
}

    // ✅ Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ✅ Forgot Password
    public function showForgotPassword()
    {
        return view('auth.forgot_password');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Aucun compte associe a cet email.']);
        }

        $code = strval(rand(100000, 999999));

        session([
            'reset_email'   => $request->email,
            'reset_code'    => $code,
            'reset_expires' => time() + (15 * 60),
        ]);

        try {
            Mail::to($request->email)->send(new ResetPasswordMail($code));
        } catch (\Throwable $e) {
            session()->forget(['reset_email','reset_code','reset_expires']);
            report($e);
            return back()->withErrors(['email' => "Impossible d'envoyer l'email. Vérifiez la configuration SMTP (MAIL_*) dans .env."]);
        }

        return redirect()->route('reset.password')
                 ->with('code_sent', true);
    }

    // ✅ Reset Password
    public function showResetPassword()
    {
        if (!session('reset_email')) {
            return redirect()->route('forgot.password');
        }
        return view('auth.reset_password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'code'     => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (time() > session('reset_expires')) {
            return back()->withErrors(['code' => 'Code expire. Demandez un nouveau code.']);
        }

        if ($request->code !== session('reset_code')) {
            return back()->withErrors(['code' => 'Code invalide.']);
        }

        User::where('email', session('reset_email'))
            ->update(['password' => Hash::make($request->password)]);

        session()->forget(['reset_email','reset_code','reset_expires']);

        return redirect()->route('login')->with('success', 'Mot de passe modifie avec succes !');
    }
}
