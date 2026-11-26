<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function index()
    {
        $content = config('landing_content', []);
        $collect = function (string $key) use ($content) {
            return collect($content[$key] ?? [])
                ->filter(fn ($row) => $row['is_active'] ?? true)
                ->sortBy('sort_order')
                ->map(fn ($row) => (object) $row);
        };

        return view('site.home', [
            'highlights' => $collect('highlights'),
            'modules' => $collect('modules'),
            'steps' => $collect('steps'),
            'stats' => $collect('stats'),
            'faqs' => $collect('faqs'),
        ]);
    }
}
