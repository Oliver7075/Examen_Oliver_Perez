<?php

namespace App\Http\Controllers;

use App\Models\libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libros = libro::all();
        return view('admin.libros.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.libros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'genero_literario' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'fotoportada' => 'image|mimes:jpeg,png,jpg',

        ]);

        $libro = new Libro();
        $libro->titulo = $request->titulo;
        $libro->autor = $request->autor;
        $libro->editorial = $request->editorial;
        $libro->genero_literario = $request->genero_literario;
        if ($request->hasFile('fotoportada')) {
            $fotoPath = $request->file('fotoportada');
            $nombreArchivo = time() . '_' . $fotoPath->getClientOriginalName();
            $rutaDestino = public_path('uploads/fotoportada');
            $fotoPath->move($rutaDestino, $nombreArchivo);
            $libro->fotoportada = '/uploads/fotoportada/' . $nombreArchivo;
        }
        $libro->save();

        return redirect()->route('admin.libros.index')
        ->with('mensaje', 'Libro creado exitosamente.')
        ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(libro $libro)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $libro = Libro::find($id);
        return view('admin.libros.edit', compact('libro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'genero_literario' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'fotoportada' => 'image|mimes:jpeg,png,jpg',
        ]);

        $libro = Libro::find($id);
        $libro->titulo = $request->titulo;
        $libro->genero_literario = $request->genero_literario;
        $libro->autor = $request->autor;
        $libro->editorial = $request->editorial;
        if ($request->hasFile('fotoportada')) {
            if ($libro->fotoportada) {
                unlink(public_path($libro->fotoportada));
            }
            $fotoPath = $request->file('fotoportada');
            $nombreArchivo = time() . '_' . $fotoPath->getClientOriginalName();
            $rutaDestino = public_path('uploads/fotoportada');
            $fotoPath->move($rutaDestino, $nombreArchivo);
            $libro->fotoportada = '/uploads/fotoportada/' . $nombreArchivo;
        }
        $libro->save();

        return redirect()->route('admin.libros.index')
            ->with('mensaje', 'Libro actualizado exitosamente.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $libro = Libro::find($id);
        if ($libro->fotoportada) {
            unlink(public_path($libro->fotoportada));
        }
        $libro ->delete();

        return redirect()->route('admin.libros.index')
            ->with('mensaje', 'Libro eliminado exitosamente.')
            ->with('icono', 'success');
    }
}
