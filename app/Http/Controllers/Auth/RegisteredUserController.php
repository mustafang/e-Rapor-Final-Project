<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // ========================
    // 🔐 Register View Tiap Role
    // ========================
    public function createAdmin(): View
    {
        return view('auth.register-role', ['role' => 'admin']);
    }

    public function createTeacher(): View
    {
        return view('auth.register-role', ['role' => 'teacher']);
    }

    public function createWali(): View
    {
        return view('auth.register-role', ['role' => 'wali']);
    }

    // ========================
    // ✅ Store Logic Tiap Role
    // ========================
    public function storeAdmin(Request $request): RedirectResponse
    {
        return $this->storeWithRole($request, 'admin');
    }

    public function storeTeacher(Request $request): RedirectResponse
    {
        return $this->storeWithRole($request, 'teacher');
    }

    public function storeWali(Request $request): RedirectResponse
    {
        return $this->storeWithRole($request, 'wali');
    }

    // ========================
    // 🔁 Logika Registrasi Umum (Helper)
    // ========================
    private function storeWithRole(Request $request, string $role): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $role,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect('/redirect-role');
    }
}
