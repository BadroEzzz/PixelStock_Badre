{-- Plantilla de fitxa: amplia-la quan creïs el primer mòdul. --}
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $titol ?? 'Fitxa' }}</h1>
    @yield('fitxa')
</div>
@endsection
