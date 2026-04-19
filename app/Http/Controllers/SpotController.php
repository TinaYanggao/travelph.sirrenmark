<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SpotController extends Controller
{
    private string $apiUrl = 'https://raw.githubusercontent.com/senseihatakekakashi/ph-tourist-spots/refs/heads/main/data.json';

    public function index()
    {
        $response = Http::get($this->apiUrl);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Unable to reach the external API. Please try again later.',
            ], 503);
        }

        return response()->json([
            'data' => $response->json(),
        ]);
    }

    public function show(string $id)
    {
        $response = Http::get($this->apiUrl);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Unable to reach the external API. Please try again later.',
            ], 503);
        }

        $spots = $response->json();

        $spot = collect($spots)->firstWhere('id', (int) $id);

        if (! $spot) {
            return response()->json([
                'message' => 'Spot not found.',
            ], 404);
        }

        return response()->json([
            'data' => $spot,
        ]);
    }
}