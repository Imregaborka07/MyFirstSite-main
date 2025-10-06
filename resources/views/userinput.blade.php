@extends('pastellayout')

@section('tartalom')
    <div>
        <h1>Ezt adta meg a felhasználó: {{$input}}</h1>
    </div>

    <p>Vezetéknév: {{$vnev}}</p>
    <p>Keresztnév: {{$knev}}</p>

@endsection

@section('cim')
Felhasználói bevitel
@endsection
