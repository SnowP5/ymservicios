<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\configurations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    public function edit()
    {
        $empresa = configurations::first();
        return view('admin.configuracion.edit', [
            'empresa' => $empresa,
            'user' => Auth::user()
        ]);
    }

    public function updateEmpresa(Request $request)
    {
        try{
            $request->validate([
                'nombre' => 'required',
                'nit' => 'required',
                'direccion' => 'required',
                'telefono' => 'required',
                'correo' => 'required|email',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:1024'
            ]);

            $empresa = configurations::first();

            if ($request->hasFile('logo')) {
                if ($empresa->logo) {
                    Storage::delete($empresa->logo);
                }
                $path = $request->file('logo')->store('logos', 'public');
                $empresa->logo = $path;
            }

            $empresa->update($request->except('logo'));

            session()->flash('swal',[
                'icon'=>'success',
                'title'=>'¡Bien hecho!',
                'text'=>'Datos de empresa actualizado correctamente!',
            ]);

            return redirect()->back()->with('tab', 'empresaConfiguracion');
        }catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->route('admin.configuracion.edit')
                ->with('tab', 'empresaConfiguracion')
                ->withErrors($e->validator)
                ->withInput();
        }
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        try{
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            ]);

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            session()->flash('swal',[
                'icon'=>'success',
                'title'=>'¡Bien hecho!',
                'text'=>'Perfil actualizado correctamente!',
            ]);

            return redirect()->back()->with('tab', 'editProfile');
        }catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->route('admin.configuracion.edit')
                ->with('tab', 'editProfile')
                ->withErrors($e->validator)
                ->withInput();
        }
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        try{
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'min:8', 'confirmed'],
                'password_confirmation' => ['required'],
            ], [
                'current_password.current_password' => 'La contraseña actual no es correcta',
                'password.confirmed' => 'Las contraseñas no coinciden',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            ]);

            $user->update([
                'password' => bcrypt($request->password)
            ]);

            session()->flash('swal',[
                'icon'=>'success',
                'title'=>'¡Bien hecho!',
                'text'=>'Contraseña actualizada correctamente!',
            ]);

            return redirect()->back()->with('tab', 'passwordSettings');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->route('admin.configuracion.edit')
                ->with('tab', 'passwordSettings')
                ->withErrors($e->validator)
                ->withInput();
        }
    }

}
