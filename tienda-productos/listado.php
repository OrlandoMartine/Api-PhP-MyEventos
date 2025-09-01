<?php
// (el código PHP para obtener productos permanece igual)
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://fakestoreapi.com/products",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
]);

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("Error al consumir la API: $err");
}

$productos = json_decode($response);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Listado de Productos</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fa;
            padding: 30px 15px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 30px;
            font-weight: 700;
            color: #343a40;
            text-align: center;
        }
        table img {
            max-height: 50px;
            object-fit: contain;
            border-radius: 5px;
        }
        .btn-info {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Listado de Productos</h1>

    <!-- Botón Home -->
    <div class="mb-4 text-end">
        <a href="index.php" class="btn btn-primary">
            Home
        </a>
    </div>

    <!-- Tabla de productos -->
    <table class="table table-striped table-hover" id="tblproductos" style="width:100%">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p->id) ?></td>
                    <td><?= htmlspecialchars($p->title) ?></td>
                    <td>$<?= number_format($p->price, 2) ?></td>
                    <td><?= htmlspecialchars($p->category) ?></td>
                    <td><img src="<?= htmlspecialchars($p->image) ?>" alt="<?= htmlspecialchars($p->title) ?>"></td>
                    <td>
                        <a href="detalle.php?id=<?= urlencode($p->id) ?>" class="btn btn-info btn-sm">
                            Ver Detalles
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Bootstrap JS Bundle (Popper incluido) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tblproductos').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.5/i18n/es-ES.json'
            },
            pageLength: 10,
            lengthMenu: [5, 10, 20, 50]
        });
    });
</script>

</body>
</html>
