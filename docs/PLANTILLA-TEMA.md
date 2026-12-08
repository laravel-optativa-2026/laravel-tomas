# Tema 03: Vistas con Blade y Componentes

| | |
|---|---|
| **Fecha de inicio** | 05/12/2026 |
| **Fecha de fin** | 08/12/2026 |
| **Tiempo dedicado** | 4 horas |
| **Rama de Git** | `tema03` |

---

## 1. 🎯 Objetivo del tema

Estructurar una aplicación web en Laravel (**"Agencia de Viajes"**) utilizando el motor de plantillas **Blade** con un layout base compartido, fragmentos reutilizables (**partials** para navegación y footer), **componentes anónimos** (`<x-card>`) y recursos estáticos cargados con `asset()`.

---

## 2. 🛠️ Desarrollo paso a paso

### 2.1 Definición de rutas con nombre

Definimos las rutas principales de la aplicación usando `Route::view()` y nombres únicos para evitar escribir URLs fijas en las plantillas.

```php
// routes/web.php
Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');
```

### 2.2 Layout base y Partials (`nav` y `footer`)

Creamos una plantilla maestra en `resources/views/landing/layouts/landing.blade.php` con `@yield` para los huecos dinámicos e `@include` para la barra de navegación y el pie de página situados en `resources/views/_partials/`.

```html
<!-- resources/views/landing/layouts/landing.blade.php -->
<head>
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>
    <main>@yield('content')</main>
    @include('_partials.footer')
</body>
```

```html
<!-- resources/views/_partials/nav.blade.php -->
<nav>
    <ul>
        <li><a href="{{ route('home') }}">Inicio</a></li>
        <li><a href="{{ route('services') }}">Servicios</a></li>
        <li><a href="{{ route('contact') }}">Contacto</a></li>
    </ul>
</nav>
```

### 2.3 Componente anónimo `<x-card>` y vista de Servicios

Encapsulamos el diseño de cada destino en `resources/views/components/card.blade.php` mediante `@props` y `{{ $slot }}` para reutilizarlo en `services.blade.php`.

```html
<!-- resources/views/components/card.blade.php -->
@props(['title', 'image', 'price', 'days', 'url'])

<article class="card">
    <img src="{{ asset('assets/images/' . $image) }}" alt="Destino {{ $title }}" width="100%">
    <h2>{{ $title }}</h2>
    <p><strong>Precio:</strong> {{ $price }} € | <strong>Duración:</strong> {{ $days }} días</p>
    <div>{{ $slot }}</div>
    <a href="{{ $url }}" target="_blank" class="btn">Ver información turística</a>
</article>
```

```html
<!-- resources/views/landing/services.blade.php -->
@extends('landing.layouts.landing')
@section('title', 'Servicios - Destinos')
@section('header') <h1>Nuestros Destinos</h1> @endsection

@section('content')
    <div class="grid-cards">
        <x-card title="París" image="paris.jpg" price="450" days="4" url="[https://parisjetaime.com/spa/](https://parisjetaime.com/spa/)">
            <p>Descubre la Torre Eiffel y el Museo del Louvre con vuelo y hotel incluidos.</p>
        </x-card>
        <!-- Resto de tarjetas (Roma, Tokio) -->
    </div>
@endsection
```

![Vista de servicios con componentes Blade](img/tema03/01-servicios-practica.png)

### 2.4 Vistas de Inicio y Contacto y estilos CSS

Implementamos `index.blade.php` (título e imagen centrada de portada) y `contact.blade.php` (mapa estático y enlaces `tel:` y `mailto:`), aplicando el diseño de rejilla en `public/assets/css/style.css`.

```css
/* public/assets/css/style.css */
nav ul { display: flex; gap: 20px; list-style: none; padding: 0; }
.grid-cards { display: flex; flex-wrap: wrap; gap: 20px; }
.card { border: 1px solid #ccc; background: #fff; padding: 15px; width: 260px; }
```

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `php artisan view:clear` | Limpia la caché de vistas compiladas cuando Blade no reconoce cambios o nuevos componentes. |
| `mkdir -p resources/views/components` | Crea el directorio estándar donde Laravel busca automáticamente los componentes `<x-...>`. |
| `git checkout -b tema03` | Crea y cambia a la rama de trabajo del Tema 3. |

---

## 4. 🐞 Problemas encontrados y soluciones

### Problema 1: Error `Unable to locate a class or view for component [card]`

**Qué estaba haciendo:** Cargando `/services` tras usar `<x-card>` en la vista.

**Error:**

```text
InvalidArgumentException - Internal Server Error
Unable to locate a class or view for component [card].
```

**Causa:** Laravel no crea por defecto la carpeta `resources/views/components/` y busca ahí los componentes anónimos por convención.

**Solución:**

```bash
mkdir -p resources/views/components
php artisan view:clear
```

**Fuente:** [Documentación oficial de Laravel - Blade Components](https://laravel.com/docs/12.x/blade#anonymous-components)

### Problema 2: La página cargaba sin estilos CSS

**Qué estaba haciendo:** Enlazando `style.css` en el layout y recargando en el navegador.

**Error:**

```text
HTML renderizado sin estilos (menú en lista vertical y tipografía por defecto).
```

**Causa:** Los recursos estáticos accesibles por `asset()` deben alojarse en `public/` (`public/assets/css/style.css`), además de existir caché previa en Safari.

**Solución:** Verificar la ruta en `public/assets/css/style.css` y forzar recarga sin caché (`Cmd + Option + R`).

**Fuente:** [Documentación oficial de Laravel - Helpers `asset()`](https://laravel.com/docs/12.x/helpers#method-asset)

---

## 5. ✅ Resultado final

![Vista Inicio de la Agencia de Viajes](img/tema03/97-resultado-inicio.png)

![Vista Servicios con rejilla de componentes](img/tema03/98-resultado-servicios.png)

![Vista Contacto con mapa y datos](img/tema03/99-resultado-contacto.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A modularizar vistas con Blade usando herencia (`@extends`/`@yield`), partials (`@include`), componentes anónimos con `@props` y `$slot`, y los helpers `route()` y `asset()`.
- **Qué me ha costado más:** Diferenciar qué carpetas van en `resources/views/` y cuáles en `public/`, además de la convención exacta de `resources/views/components/`.
- **Qué haría diferente / dudas pendientes:** Crear desde el inicio toda la estructura de directorios antes de picar código y explorar el uso de Tailwind CSS en Blade.