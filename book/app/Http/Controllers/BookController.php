<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libros = Book::whereNull("deleted_at")->get();
        return response()->json($libros,Response::HTTP_OK);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // aqui creamos la cita
         $libros = Book::create([
            'titulo' => htmlspecialchars($request->input("titulo")),
            'autor' =>  htmlspecialchars($request->input("autor")),
            'disponibilidad' => htmlspecialchars($request->input("disponibilidad")),
         ]);
         return response()->json($libros, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $libro = Book::find($id);
        // si no encuentra el id que retorne libro no encontrado
        if(!$libro){
            return response()->json(['error' => 'Libro no encontrado'],Response::HTTP_NOT_FOUND);
        }

        return response()->json($libro,Response::HTTP_OK);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    
            $libro = Book::find($id);
            if ($libro) {
                $libro-> titulo = $request->input("titulo");
                $libro-> autor = $request->input("autor");
                $libro-> disponibilidad = $request->input("disponibilidad");
                $libro->save();
                return response()->json(["OKEY"=>"Actualizado con exito"], Response::HTTP_OK);
               
                }
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $libro = Book::find($id);
         // si no encuentra el id que retorne libro no encontrado
        if(!$libro){
            return response()->json(['error' => 'Libro no encontrado'],Response::HTTP_NOT_FOUND);
        }

        $libro->delete();

        return response()->json(true,Response::HTTP_OK);
    }
}
