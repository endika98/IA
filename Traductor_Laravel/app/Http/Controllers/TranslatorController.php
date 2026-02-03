<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI; 

class TranslatorController extends Controller
{
    public function index()
    {
        return view('translator', [
            'texto' => '',
            'idioma' => '',
            'resultado' => ''
        ]);
    }

    public function translate(Request $request)
    {
        $request->validate([
            'texto' => 'required|string',
            'idioma' => 'required|string',
        ]);

        $texto = $request->input('texto');
        $idioma = $request->input('idioma');
        // Usamos env() directamente si no has configurado services.php todavía
        $apiKey = env('OPENAI_API_KEY');

        try {
            $client = OpenAI::client($apiKey);

            $response = $client->chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => "Traduce al idioma: $idioma."],
                    ['role' => 'user', 'content' => $texto],
                ],
            ]);

            $resultado = $response->choices[0]->message->content;
        } catch (\Exception $e) {
            $resultado = "Error: " . $e->getMessage();
        }

        return view('translator', compact('texto', 'idioma', 'resultado'));
    }
}