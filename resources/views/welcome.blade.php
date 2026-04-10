<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados Operaciones</title>
    <style>
        body { font-family: 'Arial'; display: flex; justify-content: center; padding-top: 50px; background: #f4f4f4; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #333; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .res { font-size: 24px; color: #27ae60; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h1>{{ $titulo }}</h1>
        <p>El resultado es: {{ $resultado }}</p>
        <div class="res">{{ $resultado }}</div>
        <br>
        <small>Basado en los parámetros de la URL</small>
    </div>
</body>
</html>

