<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\Response as HttpResponse;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = Usuario::whereNull("deleted_at")->get();
        return response()->json($usuarios, Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $existencia = Usuario::where("email", $request->input("email"))->first();
        if ($existencia){
            return response()->json(["error"=>"Este email de usuarios ya existe en el aplicativo"], Response::HTTP_CONFLICT);
        }
        $usuarios = Usuario::create([
            'nombre' => htmlspecialchars($request->input("nombre")),
            'email' => htmlspecialchars($request->input("email"))
        ]);

        return response()->json($usuarios, HttpResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $usuarios = Usuario::find($id);
        if (!$usuarios) {
            return response()->json(["error"=>"No encontrado"], Response::HTTP_NOT_FOUND);
        }
        return response()->json($usuarios, Response::HTTP_OK);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $existencia = Usuario::where("email", $request->input("email"))->where("id", "!=", $id)->first();
        if ($existencia){
            return response()->json(["error"=>"Este email ya existe en el aplicativo"], Response::HTTP_CONFLICT);
        }
        $usuarios = Usuario::find($id);
        if ($usuarios) {
            $usuarios-> nombre = $request->input("nombre");
            $usuarios-> email = $request->input("email");
            $usuarios->save();
            return response()->json(["OKEY"=>"Actualizado con exito"], Response::HTTP_OK);
           
            }
        return response()->json(["error"=>"Usuario no encontrado"], Response::HTTP_NOT_FOUND);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usuarios = Usuario::find($id);
        if(!$usuarios){
            return response()->json(["error"=>"Usuario no encontrado"], Response::HTTP_NOT_FOUND);
        }
        $usuarios->delete();
    }
}
