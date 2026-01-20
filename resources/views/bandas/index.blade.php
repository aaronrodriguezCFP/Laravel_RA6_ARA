<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Bandas - RA6 ARA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-danger">🤘 Listado de Bandas Metal (RA6) 🤘</h1>
        
        <div class="table-responsive">
            <table class="table table-dark table-striped table-hover border border-secondary">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Género</th>
                        <th>Año Formación</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bandas as $banda)
                    <tr>
                        <td>{{ $banda->id }}</td>
                        <td class="fw-bold text-danger">{{ $banda->nombre }}</td>
                        <td>{{ $banda->genero }}</td>
                        <td>{{ $banda->anio_formacion }}</td>
                        <td>{{ $banda->descripcion }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
