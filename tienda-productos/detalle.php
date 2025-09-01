<?php
if (!isset($_GET['id'])) {
    die("ID de producto no especificado");
}

$id = (int) $_GET['id'];

// URL de la API con el ID del producto
$url = "https://fakestoreapi.com/products/$id";

// Hacer la petición HTTP usando file_get_contents
$response = file_get_contents($url);

if ($response === FALSE) {
    die("Error al obtener los datos del producto.");
}

// Decodificar JSON
$data = json_decode($response, true);

if (!$data) {
    die("Error al decodificar los datos.");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Detalle producto - <?= htmlspecialchars($data['title']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        img {
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .precio {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
            color: #007bff;
        }
        .descripcion {
            margin-bottom: 20px;
        }
        a.volver {
            display: inline-block;
            text-decoration: none;
            color: white;
            background-color: #007bff;
            padding: 8px 16px;
            border-radius: 6px;
        }
        a.volver:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1><?= htmlspecialchars($data['title']) ?></h1>
    <img src="<?= htmlspecialchars($data['image']) ?>" alt="<?= htmlspecialchars($data['title']) ?>" />
    <div class="precio">Precio: $<?= number_format($data['price'], 2) ?></div>
    <div class="descripcion"><?= htmlspecialchars($data['description']) ?></div>

    <a href="index.php" class="volver">Volver</a>

</body>
</html>
