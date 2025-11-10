<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.usuarios.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::pluck('name', 'id');
        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
   
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required', Password::min(8)],
            'role_id' => ['required','exists:roles,id']
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        $role = Role::find($data['role_id']);
        $user->syncRoles([$role->name]);

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Usuario creado correctamente!',
        ]);

        return redirect()->route('admin.usuarios.index');
    }

    public function edit(User $usuario)
    {
        $roles = Role::pluck('name', 'id');
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email,'.$usuario->id],
            'password' => ['nullable', Password::min(8)],
            'role_id' => ['required','exists:roles,id'],
            'is_active' => ['nullable','boolean']
        ]);

        // Actualiza campos básicos
        $usuario->name = $data['name'];
        $usuario->email = $data['email'];
        $usuario->is_active = $request->boolean('is_active');

        // Solo actualiza la contraseña si fue enviada
        if ($request->filled('password')) {
            $usuario->password = Hash::make($data['password']);
        }

        $usuario->save();

        // Sincroniza el rol
        $role = Role::find($data['role_id']);
        $usuario->syncRoles([$role->name]);

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Usuario actualizado correctamente!',
        ]);

        return redirect()->route('admin.usuarios.edit', $usuario);
    }

}
