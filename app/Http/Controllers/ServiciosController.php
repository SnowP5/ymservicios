<?php

namespace App\Http\Controllers;

use App\Models\Formulario;
use Illuminate\Http\Request;

class ServiciosController extends Controller
{
    public function index()
    {
        return view('admin.servicios.index');
    }

    public function edit(Formulario $servicio)
    {
        return view('admin.servicios.edit', compact('servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Formulario $servicio)
    {
        $request->validate([
            'multa' => 'nullable|numeric',
            'valor_servicio' => 'nullable|numeric|max:99999',
        ]);

        $servicio->update($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Servicio actualizado con éxito!',
        ]);

        return redirect()->route('admin.servicios.edit', $servicio);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Formulario $servicio)
    {
        // $servicio->delete();

        // session()->flash('swal',[
        //     'icon'=>'success',
        //     'title'=>'¡Bien hecho!',
        //     'text'=>'Servicio eliminado con éxito!',
        // ]);

        // return redirect()->route('admin.servicios.index');
    }
}
