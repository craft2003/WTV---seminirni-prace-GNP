@extends('layout')

@section('title', 'Katalog postav')
@section('catalog-link', 'class="active" aria-current="page"')

@section('content')
    <div class="catalog-page">
        <h1>Katalog postav</h1>
        <p class="subtitle">Seznam všech dostupných hrdinů a jejich atributů.</p>

        <div class="catalog-frame table-scroll">
            <table class="catalog-table" aria-label="Katalog postav">
                <thead>
                    <tr>
                        <th scope="col">POSTAVA</th>
                        <th scope="col">POHLAVÍ</th>
                        <th scope="col">POZICE</th>
                        <th scope="col">RASY</th>
                        <th scope="col">ZDROJ</th>
                        <th scope="col">ZPŮSOB BOJE</th>
                        <th scope="col">REGIONY</th>
                        <th scope="col">ROK VYDÁNÍ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($champions as $champion)
                        <tr>
                            <td><a class="text-link" href="{{ route('champion.show', $champion->id) }}">{{ $champion->name }}</a></td>
                            <td>{{ $champion->gender }}</td>
                            <td>{{ $champion->positions }}</td>
                            <td>{{ $champion->species }}</td>
                            <td>{{ $champion->resource }}</td>
                            <td>{{ $champion->range_type }}</td>
                            <td>{{ $champion->regions }}</td>
                            <td>{{ $champion->release_year }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
