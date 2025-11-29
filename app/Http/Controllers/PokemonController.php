<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function index(Request $request) {
        $page = $request->query('page', 1);
        $limit = $request->query('limit', 20);
        $offset = ($page - 1) * $limit;

        $url = "https://pokeapi.co/api/v2/pokemon?limit={$limit}&offset={$offset}";
        $response = Http::get($url);

        if (!$response->successful()) {
            return response()->json(['error' => 'Failed to get pokemon list'], 500);
        }

        $pokemonList = $response->json()['results'];

        $pokemons = [];

        foreach ($pokemonList as $poke) {
            $responseDetail = Http::get($poke['url']);

            if (!$responseDetail->successful()){
                continue;
            }

            $detail = $responseDetail->json();

            $pokemons[] = [
                'name' => $detail['name'],
                'image' => $detail['sprites']['other']['official-artwork']['front_default'] ?? null,
                'types' => array_map(fn ($t) => $t['type']['name'], $detail['types']),
                'height' => $detail['height'],
                'weight' => $detail['weight'],

            ];

        }    

        return response()->json($pokemons);
    }
}
