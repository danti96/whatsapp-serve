<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerfilBienestarRequest;
use App\Models\PerfilBienestarEstudiantil;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perfil =  PerfilBienestarEstudiantil::where('user_id', Auth::user()->id)->first();
        return view('home.index', compact('perfil'));
    }

    /**
     * Guardar desde WEB.
     */
    public function store(PerfilBienestarRequest $request)
    {
        try {
            PerfilBienestarEstudiantil::updateOrInsert(
                [
                    'user_id' => Auth::user()->id
                ],
                ['user_id' => Auth::user()->id, $request->validated()]
            );
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
        }

        return back()->with('success', 'Perfil registrado correctamente.');
    }

    /**
     * Guardar desde API.
     */
    public function apiStore(PerfilBienestarRequest $request)
    {
        $perfil = PerfilBienestarEstudiantil::updateOrInsert(
            [
                'user_id' => Auth::user()->id
            ],
            ['user_id' => Auth::user()->id, $request->validated()]
        );
        return response()->json([
            'message' => 'Perfil registrado exitosamente',
            'data' => $perfil
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function chat()
    {
        return view('home.chat_openia');
    }

    public function enviar(Request $request, OpenAIService $openai)
    {
        $respuesta = $openai->chat($request->mensaje);

        return view('home.chat_openia', [
            'respuesta' => $respuesta,
            'pregunta'  => $request->mensaje
        ]);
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
