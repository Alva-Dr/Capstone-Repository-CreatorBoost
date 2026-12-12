<?php

namespace App\Http\Controllers;

use App\Models\Keyword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeywordController extends Controller
{
    /**
     * Save AI-generated keywords under the authenticated account.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phrases' => 'required|array|min:1',
            'phrases.*' => 'required|string|max:500',
        ]);

        $created = 0;
        $reused = 0;

        foreach ($validated['phrases'] as $phrase) {
            $phrase = trim($phrase);
            if ($phrase === '') {
                continue;
            }

            $keyword = Keyword::firstOrCreate(
                ['phrase' => $phrase, 'user_id' => Auth::id()],
                ['last_updated' => now()],
            );

            if ($keyword->wasRecentlyCreated) {
                $created++;
            } else {
                $reused++;
            }

            $keyword->increment('times_used');
        }

        return response()->json([
            'success' => true,
            'created' => $created,
            'reused' => $reused,
        ]);
    }

    /**
     * Recommend the account's previously used keywords (most used first).
     */
    public function recommended()
    {
        $keywords = Keyword::where('user_id', Auth::id())
            ->where('times_used', '>', 0)
            ->orderByDesc('times_used')
            ->limit(20)
            ->pluck('phrase');

        return response()->json($keywords);
    }
}