<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conceptos;
use Illuminate\Http\Request;

class ConceptosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {    
        return view('admin.conceptos.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.conceptos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Conceptos::create($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Concepto creado correctamente!',
        ]);

        return redirect()->route('admin.conceptos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Conceptos $conceptos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conceptos $concepto)
    {
        return view('admin.conceptos.edit', compact('concepto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Conceptos $concepto)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $concepto->update($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Concepto actualizado con éxito!',
        ]);

        return redirect()->route('admin.conceptos.edit', $concepto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conceptos $concepto)
    {
        if($concepto->gastos()->count() > 0){
            session()->flash('swal',[
                'icon'=>'error',
                'title'=>'¡Error!',
                'text'=>'No se puede eliminar este concepto porque tiene gastos asociados.',
            ]);

            return redirect()->route('admin.conceptos.index');
        }
        $concepto->delete();

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Concepto eliminado con éxito!',
        ]);

        return redirect()->route('admin.conceptos.index');
    }
}
