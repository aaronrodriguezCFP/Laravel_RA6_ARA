<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Blog RA6 - Usuarios y Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 bg-light">
    <h1 class="mb-4 text-primary text-center">Publicaciones y Autores (RA6)</h1>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor (User)</th>
                        <th>Email</th>
                        <th>Categoría</th>
                        <th>Vistas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td class="fw-bold">{{ $post->user->name }}</td>
                        <td class="text-muted">{{ $post->user->email }}</td>
                        <td><span class="badge bg-info">{{ $post->category }}</span></td>
                        <td>{{ $post->views }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
