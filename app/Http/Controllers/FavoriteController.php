<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FavoriteController extends Controller
{
    private string $apiUrl = 'https://raw.githubusercontent.com/senseihatakekakashi/ph-tourist-spots/refs/heads/main/data.json';

    public function store(Request $request)
    {
        $validated = $request->validate([
            'spot_id' => 'required|integer',
        ]);

        $exists = Favorite::where('user_id', $request->user()->id)
                          ->where('spot_id', $validated['spot_id'])
                          ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'You have already saved this spot.',
            ], 409);
        }

        $response = Http::get($this->apiUrl);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Unable to reach the external API.',
            ], 503);
        }

        $spots = $response->json();
        $spot  = collect($spots)->firstWhere('id', (int) $validated['spot_id']);

        if (! $spot) {
            return response()->json([
                'message' => 'Spot not found in the external API.',
            ], 404);
        }

        $favorite = Favorite::create([
            'user_id'  => $request->user()->id,
            'spot_id'  => $spot['id'],
            'name'     => $spot['name'],
            'location' => $spot['location'],
            'type'     => $spot['type'],
        ]);

        return response()->json([
            'message' => 'Spot saved to favorites.',
            'data'    => $favorite,
        ], 201);
    }

    public function index(Request $request)
    {
        $favorites = Favorite::where('user_id', $request->user()->id)->get();

        return response()->json([
            'data' => $favorites,
        ]);
    }
}