@extends('landing.layouts.landing')

@section('title', 'Servicios - Destinos')

@section('header')
    <h1>Nuestros Destinos</h1>
@endsection

@section('content')
    <div class="grid-cards">
        <x-card 
            title="París" 
            image="paris.jpg" 
            price="450" 
            days="4" 
            url="https://parisjetaime.com/spa/">
            <p>Descubre la Torre Eiffel, el Museo del Louvre y pasea junto al río Sena con vuelo y hotel incluidos.</p>
        </x-card>

        <x-card 
            title="Roma" 
            image="romas.jpg" 
            price="390" 
            days="5" 
            url="https://www.turismoroma.it/es">
            <p>Recorre el Coliseo, el Foro Romano y disfruta de la mejor gastronomía italiana en el barrio del Trastevere.</p>
        </x-card>

        <x-card 
            title="Tokio" 
            image="tokyo.jpg" 
            price="1250" 
            days="10" 
            url="https://www.gotokyo.org/es/">
            <p>Sumérgete en el contraste entre los templos tradicionales de Asakusa y los neones de Shibuya y Akihabara.</p>
        </x-card>
    </div>
@endsection