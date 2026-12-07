<?php

namespace App\Http\Controllers;

use App\Models\Champion;
use App\Models\GameRound;

class PageController extends Controller
{
    public function showCatalog()
    {
        $champions = Champion::orderBy('name')->get();

        return view('catalog', ['champions' => $champions]);
    }

    public function showChampion(int $id)
    {
        $champion = Champion::findOrFail($id);
        $rounds = GameRound::where('champion_id', $id);
        $drawCount = $rounds->count();
        $winCount = $rounds->whereNotNull('attempts')->count();
        $average = $rounds->avg('attempts');

        return view('champion', [
            'champion' => $champion,
            'drawCount' => $drawCount,
            'winCount' => $winCount,
            'average' => $average,
        ]);
    }
}
