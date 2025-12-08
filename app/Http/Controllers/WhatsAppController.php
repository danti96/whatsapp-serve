<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{

    public function iniciarSesion(Request $request)
    {
        $nombre = $request->session_name;
        try {
            $response = Http::post("http://localhost:3000/session/create", [
                "nombre" => $nombre
            ]);
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                "status" => "error",
                "message" => "No se pudo conectar con el servidor Node"
            ], 500);
        }
    }

    public function statusSession(Request $request)
    {
        $nombre = $request->session_name;
        try {
            $response = Http::get("http://localhost:3000/session/$nombre/status");
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                "status" => "error",
                "message" => "No se pudo conectar con el servidor Node"
            ], 500);
        }
    }

    public function sendMessage(Request $request)
    {
        $session = $request->session;
        $to = $request->to;
        $message = $request->message;
        try {
            $response = Http::post("http://localhost:3000/message/send", [
                "session" => $session,
                "to" => $to,
                "message" => $message,
            ]);
            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                "status" => "error",
                "message" => "No se pudo conectar con el servidor Node"
            ], 500);
        }
    }
}
