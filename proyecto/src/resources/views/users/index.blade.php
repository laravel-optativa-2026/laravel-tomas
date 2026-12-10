<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
   <h1>Listado de Usuarios</h1>

@if ($usuarios->isEmpty())
    <p>No hay usuarios disponibles.</p>
@else
    <ul>
        @foreach ($usuarios as $usuario)
            <li>{{ $loop->iteration }}. 
                {{ $usuario->name }} ({{ $usuario->age }} años)
            </li>
        @endforeach            
    </ul>
@endif
    
</body>
</html>
