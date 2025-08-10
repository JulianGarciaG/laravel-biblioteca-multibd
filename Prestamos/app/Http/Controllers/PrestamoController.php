<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prestamo = Prestamo::whereNull("deleted_at")->get();
        return response()->json($prestamo,Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
        {
            // aqui estamos verificando si el usuario existe
            $UsuarioId = $request->input('usuario_id');
            $Usuario = Usuario::on('usuarios_db')->find($UsuarioId);
                
                    
            if (!$Usuario) {
                return response()->json(['error' => 'Usuario no encontrada'], Response::HTTP_NOT_FOUND);
            }
            
            $bookId = $request->input('book_id');
            $book = Book::on('book_db')->find($bookId);
                
            if (!$book) {
                return response()->json(['error' => 'Libro no encontrado'], Response::HTTP_NOT_FOUND);
            }

            // Verificar el estado del libro consultando la API de 'book'
            // Verificar si el libro está disponible
            if ($book->disponibilidad == 0) {
            // Si el libro no está disponible (disponibilidad == 0), devolver un error
            return response()->json(['error' => 'Libro ocupado'], Response::HTTP_CONFLICT);
            }


    
            
            // aqui creamos el prestamo
            $prestamos = Prestamo::create([
                'usuario_id' => htmlspecialchars($request->input("usuario_id")),
                'book_id' =>  htmlspecialchars($request->input("book_id")),
                'fecha_prestamo' => htmlspecialchars($request->input("fecha_prestamo")),
                "fecha_limite" => htmlspecialchars($request->input("fecha_limite"))

            ]);

            // Cambiar el estado del libro a 'prestado' en la API de 'book'
            // Si el libro está disponible, cambiar la disponibilidad a 0 (ya no disponible)
            $book->disponibilidad = 0; // Cambiar el libro a no disponible
            $book->save();
        
            return response()->json($prestamos, Response::HTTP_CREATED);
        }
        

    /**
     * Display the specified resource.
     */
    public function show(string $id)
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
        //
    }
}
