<?php
function obtenerGato() {
    $url = "https://cataas.com/cat";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $imageData = curl_exec($ch);
    curl_close($ch);

    return base64_encode($imageData);
}

// Obtener imagen del gato
$gato = obtenerGato();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>API de Gatos con cURL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f5f5f5;
        }
        img {
            max-width: 400px;
            border-radius: 10px;
            margin: 20px 0;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            background-color: #ff9800;
            border: none;
            border-radius: 5px;
            color: white;
        }
        button:hover {
            background-color: #e68900;
        }
    </style>
</head>
<body>

    <h1>🐱 Gato aleatorio</h1>

    <img src="data:image/jpeg;base64,<?= $gato ?>" alt="Gato aleatorio">

    <form method="post">
        <br>
        <button type="submit">🔄 Cambiar gato</button>
    </form>

</body>
</html>
