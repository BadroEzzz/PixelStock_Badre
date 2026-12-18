@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>
            Productes
            @if (isset($plataforma))
                de {{ $plataforma->value }}
            @endif
        </h1>

        <p>Total de productes {{ $productes->count() }}</p>

        <table class="table table-striped">
            <thead>
            <tr>
                <th>SKU</th>
                <th>Nom</th>
                <th>Plataforma</th>
                <th>Preu</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($productes as $producte)
                <tr>
                    <td>{{ $producte->sku }}</td>
                    <td>{{ $producte->nom }}</td>
                    <td>{{ $producte->plataforma }}</td>
                    <td>{{ number_format($producte->preu_venda, 2, ',', '.') }} €</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
