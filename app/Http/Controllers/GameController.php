<?php

namespace App\Http\Controllers;

use App\Models\Champion;
use App\Models\GameRound;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function showGame(Request $request)
    {
        $champions = Champion::orderBy('name')->get();
        $round = GameRound::find($request->session()->get('round_id'));
        $rows = [];
        $usedNames = [];

        if ($round) {
            $answer = $champions->find($round->champion_id);
            foreach ($request->session()->get('guesses', []) as $id) {
                $guess = $champions->find($id);
                $rows[] = $this->compareGuess($guess, $answer);
                $usedNames[] = $guess->name;
            }
        }

        $results = $request->session()->get('results', []);
        $distribution = ['1' => 0, '2' => 0, '3' => 0, '4' => 0, '5' => 0, '6+' => 0];
        foreach ($results as $attempts) {
            $label = $attempts < 6 ? $attempts : '6+';
            $distribution[$label]++;
        }

        $filterLabels = [
            'gender' => 'Pohlaví',
            'positions' => 'Pozice',
            'species' => 'Rasa',
            'resource' => 'Zdroj',
            'range_type' => 'Způsob boje',
            'regions' => 'Region',
            'release_year' => 'Rok vydání',
        ];
        $filterOptions = [];
        $selectedFilters = [];
        $filteredChampions = $champions;

        foreach (array_keys($filterLabels) as $field) {
            $options = [];
            foreach ($champions->pluck($field)->unique() as $value) {
                foreach (explode(',', (string) $value) as $option) {
                    $options[] = trim($option);
                }
            }
            $options = array_unique($options);
            natcasesort($options);
            $filterOptions[$field] = $options;

            $selected = $request->query($field);
            if (is_string($selected) && in_array($selected, $options, true)) {
                $selectedFilters[$field] = $selected;
                $filteredChampions = $filteredChampions->filter(function ($champion) use ($field, $selected) {
                    $values = array_map('trim', explode(',', (string) $champion->$field));

                    return in_array($selected, $values, true);
                });
            }
        }

        return view('welcome', [
            'champions' => $champions,
            'round' => $round,
            'rows' => array_reverse($rows),
            'usedNames' => $usedNames,
            'results' => $results,
            'distribution' => $distribution,
            'filterLabels' => $filterLabels,
            'filterOptions' => $filterOptions,
            'selectedFilters' => $selectedFilters,
            'filteredChampions' => $filteredChampions,
        ]);
    }

    public function startGame(Request $request)
    {
        $round = GameRound::find($request->session()->get('round_id'));

        if ($round && ($round->attempts === null || $round->id !== $request->integer('round_id'))) {
            return redirect()->route('home');
        }

        $choices = Champion::query();
        if ($round && Champion::count() > 1) {
            $choices->where('id', '!=', $round->champion_id);
        }
        $champion = $choices->inRandomOrder()->first();

        if ($champion) {
            $newRound = GameRound::create(['champion_id' => $champion->id]);
            $request->session()->put('round_id', $newRound->id);
            $request->session()->put('guesses', []);
        }

        return redirect()->route('home');
    }

    public function submitGuess(Request $request)
    {
        $round = GameRound::find($request->session()->get('round_id'));
        if (!$round || $round->attempts !== null || $round->id !== $request->integer('round_id')) {
            return redirect()->route('home');
        }

        $request->validate([
            'champion' => ['required', 'string', 'max:255'],
        ], [
            'champion.required' => 'Zadej jméno postavy.',
            'champion.string' => 'Zadej jméno postavy.',
            'champion.max' => 'Zadej jméno postavy ze seznamu.',
        ]);

        $name = mb_strtolower($request->input('champion'));
        $guess = Champion::all()->first(function ($champion) use ($name) {
            return mb_strtolower($champion->name) === $name;
        });
        if (!$guess) {
            return redirect()->route('home')->withErrors(['champion' => 'Vyber postavu ze seznamu.'])->withInput();
        }

        $guesses = $request->session()->get('guesses', []);
        if (in_array($guess->id, $guesses)) {
            return redirect()->route('home')->withErrors(['champion' => 'Tuto postavu už jsi zkusil.']);
        }

        $guesses[] = $guess->id;
        $request->session()->put('guesses', $guesses);

        if ($guess->id === $round->champion_id) {
            $round->update(['attempts' => count($guesses)]);
            $request->session()->push('results', count($guesses));
        }

        return redirect()->route('home');
    }

    private function compareGuess(Champion $guess, Champion $answer): array
    {
        $columns = ['gender', 'positions', 'species', 'resource', 'range_type', 'regions', 'release_year'];
        $cells = [];

        foreach ($columns as $column) {
            // U více hodnot záleží na shodě položek, ne na jejich pořadí.
            $guessedValues = array_map('trim', explode(',', (string) $guess->$column));
            $answerValues = array_map('trim', explode(',', (string) $answer->$column));
            sort($guessedValues);
            sort($answerValues);

            $color = 'incorrect';
            $label = 'Neshoda';
            if ($guessedValues === $answerValues) {
                $color = 'correct';
                $label = 'Shoda';
            } elseif (array_intersect($guessedValues, $answerValues)) {
                $color = 'partial';
                $label = 'Částečná shoda';
            }

            $arrow = '';
            if ($column === 'release_year' && $color === 'incorrect') {
                if ($answer->release_year > $guess->release_year) {
                    $arrow = '↑';
                    $label = 'Hledaná postava vyšla později';
                } else {
                    $arrow = '↓';
                    $label = 'Hledaná postava vyšla dříve';
                }
            }

            $cells[] = ['value' => $guess->$column, 'color' => $color, 'label' => $label, 'arrow' => $arrow];
        }

        return ['champion' => $guess, 'cells' => $cells];
    }
}
