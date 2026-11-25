<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:120'],
        ])['q'];

        $results = Cache::remember('geocode:id:'.md5(strtolower($query)), now()->addMinutes(10), function () use ($query) {
            $response = Http::withHeaders([
                'User-Agent' => 'Absenku/1.0 (HR attendance application)',
                'Accept-Language' => 'id',
            ])->timeout(6)->get('https://nominatim.openstreetmap.org/search', [
                'q' => $query,
                'format' => 'jsonv2',
                'limit' => 6,
                'addressdetails' => 1,
                'countrycodes' => 'id',
            ]);

            if ($response->failed()) {
                return [];
            }

            return collect($response->json())->map(fn ($item) => [
                'label' => $item['display_name'] ?? '',
                'lat' => (float) ($item['lat'] ?? 0),
                'lng' => (float) ($item['lon'] ?? 0),
            ])->all();
        });

        return response()->json($results);
    }
}
