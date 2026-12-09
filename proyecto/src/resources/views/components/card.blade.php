@props(['title', 'image', 'price', 'days', 'url'])

<article class="card">
    <img src="{{ asset('assets/images/' . $image) }}" alt="Destino {{ $title }}" width="100%">
    
    <h2>{{ $title }}</h2>
    <p><strong>Precio:</strong> {{ $price }} €</p>
    <p><strong>Duración:</strong> {{ $days }} días</p>
    
    <div>
        {{ $slot }}
    </div>

    <p>
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="btn">Ver información turística</a>
    </p>
</article>