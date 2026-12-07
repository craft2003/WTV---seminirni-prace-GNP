@extends('layout')

@section('title', 'Hádej postavu')
@section('home-link', 'class="active" aria-current="page"')

@section('content')
    <div class="game-page">
        <h1>Hádej postavu</h1>
        <p class="subtitle">Porovnávej vlastnosti postav a najdi tu vylosovanou.</p>

        @if ($champions->isEmpty())
            <p class="game-message">Zatím nejsou v katalogu žádné postavy.</p>
        @elseif (!$round || $round->attempts !== null)
            @if ($round)
                <p class="game-message" role="status">
                    Správně! {{ $rows[0]['champion']->name }} byla hledaná postava.
                    Počet pokusů: {{ $round->attempts }}.
                </p>
            @endif
            <form class="round-form" method="post" action="{{ route('game.start') }}">
                @csrf
                @if ($round)
                    <input type="hidden" name="round_id" value="{{ $round->id }}">
                @endif
                <button class="game-button" type="submit">{{ $round ? 'Hrát další kolo' : 'Začít hádat' }}</button>
            </form>
        @else
            <form class="guess-form" method="post" action="{{ route('game.guess') }}">
                @csrf
                <input type="hidden" name="round_id" value="{{ $round->id }}">
                <input type="text" name="champion" list="champion-names" aria-label="Název postavy"
                    value="{{ old('champion') }}" placeholder="Zadej název postavy..." autocomplete="off" required>
                <datalist id="champion-names">
                    @foreach ($champions as $champion)
                        @if (!in_array($champion->name, $usedNames))
                            <option value="{{ $champion->name }}"></option>
                        @endif
                    @endforeach
                </datalist>
                <button type="submit">Tipnout</button>
            </form>
            @error('champion')
                <p class="game-message guess-error" role="alert">{{ $message }}</p>
            @enderror
        @endif

        @if ($round)
            <section class="legend" aria-label="Legenda">
                <div class="legend-items">
                    <div><span class="color-box correct"></span>Shoda</div>
                    <div><span class="color-box partial"></span>Částečná shoda</div>
                    <div><span class="color-box incorrect"></span>Neshoda</div>
                    <div><span class="color-box incorrect arrow">↑</span>Novější rok</div>
                    <div><span class="color-box incorrect arrow">↓</span>Starší rok</div>
                </div>
            </section>
        @endif

        @if (count($rows) > 0)
            <div class="table-scroll">
                <table class="guess-table" aria-label="Pokusy o uhodnutí postavy">
                    <thead>
                        <tr>
                            <th scope="col">Postava</th>
                            <th scope="col">Pohlaví</th>
                            <th scope="col">Pozice</th>
                            <th scope="col">Rasy</th>
                            <th scope="col">Zdroj</th>
                            <th scope="col">Způsob boje</th>
                            <th scope="col">Regiony</th>
                            <th scope="col">Rok vydání</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td>
                                    <img src="{{ asset($row['champion']->image_path) }}" alt="" width="42" height="42">
                                    {{ $row['champion']->name }}
                                </td>
                                @foreach ($row['cells'] as $cell)
                                    <td class="{{ $cell['color'] }}" title="{{ $cell['label'] }}">
                                        {{ $cell['value'] }} {{ $cell['arrow'] }}
                                        <span class="screen-reader-only">({{ $cell['label'] }})</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (count($results) > 0)
            <section class="statistics" aria-labelledby="statistics-title">
                <h2 id="statistics-title">Tvé statistiky</h2>
                <div class="statistics-values">
                    <div><strong>{{ count($results) }}</strong><span>UHODNUTO</span></div>
                    <div>
                        <strong>{{ number_format(array_sum($results) / count($results), 1, ',', ' ') }}</strong>
                        <span>PRŮMĚR POKUSŮ</span>
                    </div>
                </div>
                <h3>ROZLOŽENÍ POKUSŮ</h3>
                <div class="distribution">
                    @foreach ($distribution as $attempts => $count)
                        <div class="distribution-row">
                            <span>{{ $attempts }}</span>
                            <div class="distribution-track">
                                <div class="distribution-fill" style="width: {{ $count / max($distribution) * 100 }}%"></div>
                            </div>
                            <strong>{{ $count }}</strong>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($champions->isNotEmpty())
            <section class="roster" id="postavy" aria-labelledby="roster-title">
                <h2 id="roster-title">Postavy</h2>
                <form class="roster-filters" method="get" action="{{ route('home') }}#postavy">
                    <div class="filter-fields">
                        @foreach ($filterLabels as $field => $label)
                            <label for="filter-{{ $field }}">
                                {{ $label }}
                                <select id="filter-{{ $field }}" name="{{ $field }}">
                                    <option value="">Bez omezení</option>
                                    @foreach ($filterOptions[$field] as $option)
                                        <option value="{{ $option }}" @selected(($selectedFilters[$field] ?? '') === $option)>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        @endforeach
                    </div>
                    <div class="filter-actions">
                        <button class="game-button" type="submit">Filtrovat</button>
                        @if ($selectedFilters)
                            <a class="text-link" href="{{ route('home') }}#postavy">Zrušit filtry</a>
                        @endif
                        <span>Počet postav: {{ $filteredChampions->count() }}</span>
                    </div>
                </form>

                @if ($filteredChampions->isEmpty())
                    <p class="game-message">Zadaným filtrům neodpovídá žádná postava.</p>
                @endif

                <div class="champion-grid">
                    @foreach ($filteredChampions as $champion)
                        <a class="champion-card" href="{{ route('champion.show', $champion->id) }}">
                            <img src="{{ asset($champion->image_path) }}" alt="" width="68" height="68" loading="lazy">
                            <strong>{{ $champion->name }}</strong>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
