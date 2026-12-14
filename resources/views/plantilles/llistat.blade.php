{-- Plantilla de llistat: amplia-la quan creïs el primer mòdul. --}
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $titol ?? 'Llistat' }}</h1>
    @yield('llistat')
</div>
@endsection
