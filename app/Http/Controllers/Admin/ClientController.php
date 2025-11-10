<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::orderBy('id', 'desc')
        ->paginate(10); 
        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Client::create($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Cliente creado correctamente!',
        ]);

        return redirect()->route('admin.clients.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $client->update($request->all());

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Cliente actualizado con éxito!',
        ]);

        return redirect()->route('admin.clients.edit', $client);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        if($client->formularios()->count() > 0){
            session()->flash('swal',[
                'icon'=>'error',
                'title'=>'¡Error!',
                'text'=>'No se puede eliminar este cliente porque tiene formularios asociados.',
            ]);

            return redirect()->route('admin.clients.index');
        }
        $client->delete();

        session()->flash('swal',[
            'icon'=>'success',
            'title'=>'¡Bien hecho!',
            'text'=>'Cliente eliminado con éxito!',
        ]);

        return redirect()->route('admin.clients.index');
    }
}
