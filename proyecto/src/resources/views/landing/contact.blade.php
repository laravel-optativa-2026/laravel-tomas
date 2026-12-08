@extends('landing.layouts.landing')

@section('title', 'Contacto - Agencia de Viajes')

@section('header')
    <h1>Contacto</h1>
@endsection

@section('content')
    <h2>Dónde estamos</h2>
    <img src="{{ asset('assets/images/mapa.jpg') }}" alt="Mapa de ubicación de nuestra agencia" width="500">

    <h2>Datos de contacto</h2>
    <ul>
        <li><strong>Teléfono:</strong> <a href="tel:+34965001122">+34 965 00 11 22</a></li>
        <li><strong>Email:</strong> <a href="mailto:info@viajeshorizonte.es">info@viajeshorizonte.es</a></li>
        <li><strong>Dirección:</strong> Calle Mayor 15, 03330 Crevillent, Alicante</li>
    </ul>
@endsection