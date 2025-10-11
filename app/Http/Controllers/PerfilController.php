<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PerfilController extends Controller
{
    // Mostrar perfil del usuario autenticado
    public function show()
    {
        return view('perfiles.show', ['user' => Auth::user()]);
    }

    // Mostrar formulario para editar perfil
    public function edit()
    {
        return view('perfiles.edit', ['user' => Auth::user()]);
    }

    // Actualizar información del perfil
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data['profile_photo_url'] = '/storage/' . $path;
        }

        $user->update($data);

        return redirect()->route('perfil.show')->with('success', 'Perfil actualizado correctamente.');
    }

    // Mostrar formulario para cambiar contraseña
    public function changePassword()
    {
        return view('perfiles.change-password');
    }

    // Actualizar contraseña del usuario
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Verificar contraseña actual
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Contraseña actual incorrecta']);
        }

        // Actualizar contraseña
        $user->password = Hash::make($request->password);
        $user->save();

        // Cerrar sesión automáticamente
        Auth::logout();

        // Redirigir al login
        return redirect()->route('login')->with('success', 'Contraseña actualizada. Por favor, inicia sesión de nuevo.');
    }

    // 👉 Nuevo método para registrar y redirigir al login
    public function registerAndRedirect(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 🚫 No logueamos al usuario automáticamente
        return redirect()->route('login')->with('success', '✅ Cuenta creada exitosamente. Ahora inicia sesión.');
    }
}
