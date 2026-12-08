@extends('landing.layouts.landing')

@section('title', 'Inicio - Agencia de Viajes')

@section('header')
    <h1>Agencia de Viajes Horizonte</h1>
@endsection

@section('content')
    <div style="text-align: center;">
        <img src="{{ asset('assets/images/portada.jpg') }}" alt="Imagen de portada de destinos turísticos" width="600">
    </div>
@endsection