@extends('layout')

@section('title', 'Hádej postavu')
@section('home-link', 'class="active" aria-current="page"')

@section('content')
    <div class="game-page">
        <h1>Hádej postavu</h1>

        <!-- Odesílání doplníme, až bude připravená herní logika a databáze. -->
        <div class="guess-form">
            <input type="text" id="champion-name" aria-label="Název postavy" placeholder="Zadej název postavy..." autocomplete="off">
            <button type="button" disabled aria-label="Odeslat tip" title="Hádání zatím není dostupné">
                <svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true">
                    <path d="M3 11 21 3 17 21 11 15 7 18 7 13 17 7 9 12Z" fill="currentColor" />
                </svg>
            </button>
        </div>

        <section class="legend" id="color-legend" aria-labelledby="legend-title">
            <button class="close-legend" type="button" aria-label="Zavřít legendu" onclick="document.getElementById('color-legend').hidden = true">×</button>
            <h2 id="legend-title">Color Indicators</h2>
            <div class="legend-items">
                <div><span class="color-box correct"></span><span>Correct</span></div>
                <div><span class="color-box partial"></span><span>Partial</span></div>
                <div><span class="color-box incorrect"></span><span>Incorrect</span></div>
                <div><span class="color-box incorrect arrow">↑</span><span>Higher</span></div>
                <div><span class="color-box incorrect arrow">↓</span><span>Lower</span></div>
            </div>
        </section>

        <div class="table-scroll">
            <table class="guess-table" aria-label="Pokusy o uhodnutí postavy – zatím prázdné">
                <thead>
                    <tr>
                        <th scope="col">Champion</th>
                        <th scope="col">Gender</th>
                        <th scope="col">Position(s)</th>
                        <th scope="col">Species</th>
                        <th scope="col">Resource</th>
                        <th scope="col">Range type</th>
                        <th scope="col">Region(s)</th>
                        <th scope="col">Release year</th>
                    </tr>
                </thead>
                <!-- Prázdná políčka pro budoucí pokusy. Barvy doplní herní logika. -->
                <tbody>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                </tbody>
            </table>
        </div>

        <section class="statistics" aria-labelledby="statistics-title">
            <h2 id="statistics-title">Tvé Statistiky</h2>
            <!-- Pomlčky se později nahradí skutečnými výsledky hráče. -->
            <div class="statistics-values">
                <div><strong>—</strong><span>ODEHRÁNO</span></div>
                <div><strong>—</strong><span>WIN RATE</span></div>
                <div><strong>—</strong><span>AKTUÁLNÍ STREAK</span></div>
                <div><strong>—</strong><span>MAX STREAK</span></div>
            </div>
            <h3>ROZLOŽENÍ POKUSŮ (GUESS DISTRIBUTION)</h3>
            <div class="distribution" aria-label="Rozložení pokusů – zatím bez dat">
                <div class="distribution-row"><span>1</span><div class="distribution-track"></div></div>
                <div class="distribution-row"><span>2</span><div class="distribution-track"></div></div>
                <div class="distribution-row"><span>3</span><div class="distribution-track"></div></div>
                <div class="distribution-row"><span>4</span><div class="distribution-track"></div></div>
                <div class="distribution-row"><span>5</span><div class="distribution-track"></div></div>
                <div class="distribution-row"><span>6+</span><div class="distribution-track"></div></div>
            </div>
        </section>
    </div>
@endsection
