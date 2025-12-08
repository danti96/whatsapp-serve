<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerfilBienestarController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->group(function () {

        Route::get('/bienestar/form', [PerfilBienestarController::class, 'index']);
        Route::post('/bienestar/form', [PerfilBienestarController::class, 'store'])->name('bienestar.store');

        Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
        Route::get('/chat-openia', [HomeController::class, 'chat'])->name('chat');
        Route::post('/chat-openia', [HomeController::class, 'enviar'])->name('chat.enviar');
    });





Route::post('/whatsapp/iniciar', [WhatsAppController::class, 'iniciarSesion'])->name('whatsapp.iniciar');
Route::post('/whatsapp/{name}/status', [WhatsAppController::class, 'statusSession'])->name('whatsapp.status');
Route::post('/whatsapp/message', [WhatsAppController::class, 'sendMessage'])->name('whatsapp.sendmessage');
