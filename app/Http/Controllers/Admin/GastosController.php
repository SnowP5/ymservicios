<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conceptos;
use App\Models\Gastos;
use Illuminate\Http\Request;

class GastosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Return view('admin.gastos.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $conceptos = Conceptos::all();
        Return view('admin.gastos.create', compact('conceptos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'concepto_id' => 'required',
            'valor' => 'required'
        ]);

        Gastos::create($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Gasto creado correctamente!',
        ]);

        return redirect()->route('admin.gastos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gastos $gastos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gastos $gasto)
    {
        $conceptos = Conceptos::all();
        return view('admin.gastos.edit', compact('gasto', 'conceptos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gastos $gasto)
    {
        $request->validate([
            'n_factura' => 'required',
            'empresa' => 'required',
            'concepto_id' => 'required',
            'descripcion' => 'required',
            'valor' => 'required',
        ]);

        $gasto->update($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Gasto actualizado con éxito!',
        ]);

        return redirect()->route('admin.gastos.edit', $gasto);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gastos $gasto)
    {
        $gasto->delete();

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Gasto eliminado con éxito!',
        ]);

        return redirect()->route('admin.gastos.index');
    }
}
