@extends('layout')

@section('title', $champion->name)

@section('content')
    <article class="champion-detail">
        <a class="text-link" href="{{ route('home') }}#postavy">← Všechny postavy</a>
        <h1>{{ $champion->name }}</h1>

        <div class="detail-body">
            <img class="detail-portrait" src="{{ asset($champion->image_path) }}" alt="{{ $champion->name }}">
            <dl class="champion-facts">
                <div><dt>Pohlaví</dt><dd>{{ $champion->gender }}</dd></div>
                <div><dt>Pozice</dt><dd>{{ $champion->positions }}</dd></div>
                <div><dt>Rasy</dt><dd>{{ $champion->species }}</dd></div>
                <div><dt>Zdroj</dt><dd>{{ $champion->resource }}</dd></div>
                <div><dt>Způsob boje</dt><dd>{{ $champion->range_type }}</dd></div>
                <div><dt>Regiony</dt><dd>{{ $champion->regions }}</dd></div>
                <div><dt>Rok vydání</dt><dd>{{ $champion->release_year }}</dd></div>
            </dl>
        </div>

        <section class="statistics" aria-labelledby="champion-stats">
            <h2 id="champion-stats">Statistiky postavy</h2>
            <div class="statistics-values">
                <div><strong>{{ $drawCount }}</strong><span>VYLOSOVÁNA</span></div>
                <div><strong>{{ $winCount }}</strong><span>UHODNUTA</span></div>
                <div>
                    <strong>
                        @if ($winCount > 0)
                            {{ number_format($average, 1, ',', ' ') }}
                        @else
                            —
                        @endif
                    </strong>
                    <span>PRŮMĚR POKUSŮ</span>
                </div>
            </div>
        </section>
    </article>
@endsection
