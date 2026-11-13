@extends('layout')

@section('title', 'Katalog postav')
@section('catalog-link', 'class="active" aria-current="page"')

@section('content')
    <div class="catalog-page">
        <h1>Katalog postav</h1>
        <p class="subtitle">Seznam všech dostupných hrdinů a jejich atributů.</p>

        <div class="catalog-frame table-scroll">
            <table class="catalog-table" aria-label="Katalog postav – zatím prázdný">
                <thead>
                    <tr>
                        <th scope="col">CHAMPION</th>
                        <th scope="col">GENDER</th>
                        <th scope="col">POSITION(S)</th>
                        <th scope="col">SPECIES</th>
                        <th scope="col">RESOURCE</th>
                        <th scope="col">RANGE TYPE</th>
                        <th scope="col">REGION(S)</th>
                        <th scope="col">RELEASE YEAR</th>
                    </tr>
                </thead>
                <!-- Tyto prázdné řádky později nahradíme postavami z databáze. -->
                <tbody>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
