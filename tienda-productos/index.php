<?php

$id = rand(1, 20);

$url = "https://fakestoreapi.com/products/$id";

$data = json_decode(file_get_contents($url), true);

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Producto</title>
  <style>
    .container {
      width: 300px;            
      margin: 20px auto 10px;  /* Ajuste margen para separar del botón */
      padding: 20px;           
      border: 2px solid #333;  
      border-radius: 8px;      
      text-align: center;      
      box-shadow: 0 0 10px rgba(0,0,0,0.1); 
      font-family: Arial, sans-serif;
    }

    img {
      max-width: 100%;         
      height: auto;
      margin-bottom: 15px;     
      border-radius: 4px;      
    }

    a {
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    /* Centrar el título principal */
    .titulo-principal {
      text-align: center;
      font-family: 'Courier New', Courier, monospace;
      font-weight: bold;
      font-size: 24px;
      margin-top: 50px;
      margin-bottom: 10px;
      color: #333;
    }

    /* Estilos botón */
    .btn-listado {
      display: block;
      width: 150px;
      margin: 0 auto 50px;
      padding: 10px 0;
      background-color: #007bff;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-family: Arial, sans-serif;
      font-size: 16px;
      text-align: center;
      text-decoration: none;
    }

    .btn-listado:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<h1 class="titulo-principal">Producto recomendado de hoy</h1>

<div class="container">
  <h2><?= $data['title'] ?></h2>

  <img src="<?= $data['image'] ?>" alt="<?= $data['title'] ?>" width="200">

  <p>Precio: $<?= $data['price'] ?></p>

  <a href="detalle.php?id=<?= $data['id'] ?>">Ver Detalles</a>
</div>

<!-- Botón debajo del cuadro -->
<a href="listado.php" class="btn-listado">Ver listado</a>

</body>
</html>


