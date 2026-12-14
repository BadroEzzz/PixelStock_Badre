{-- Plantilla de formulari: amplia-la quan creïs el primer mòdul. --}
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $titol ?? 'Formulari' }}</h1>
    @yield('formulari')
</div>
@endsection
