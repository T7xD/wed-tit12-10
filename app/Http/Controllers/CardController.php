<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('to')) {
            $validated = $request->validate([
                'to' => ['required', 'string', 'max:80'],
                'from' => ['required', 'string', 'max:80'],
                'wish' => ['required', 'string', 'max:500'],
            ]);

            return redirect()->route('card.show', $validated);
        }

        return view('card.index');
    }

    public function show(Request $request, string $to, string $from)
    {
        return view('card.show', [
            'to' => $to,
            'from' => $from,
            'wish' => $request->query('wish', 'ขอให้คริสต์มาสนี้เต็มไปด้วยรอยยิ้มและความสุข'),
        ]);
    }
}
