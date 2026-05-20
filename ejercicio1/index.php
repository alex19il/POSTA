<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Herramienta DevSecOps - Generador de Hashes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; color: #333; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input[type="text"] { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        input[type="submit"] { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        input[type="submit"]:hover { background-color: #0056b3; }
        .result { background: #e9ecef; padding: 15px; border-left: 5px solid #28a745; margin-top: 20px; word-break: break-all; }
    </style>
</head>
<body>
<div class="container">
    <h2>Generador de Hashes - DevSecOps</h2>
    <p>Introduce una cadena de texto para generar sus hashes criptográficos seguros:</p>
 
    <form method="POST">
        <input type="text" name="texto" placeholder="Escribe algo aquí..." required>
        <input type="submit" value="Generar Hashes">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texto'])) {
        $texto = htmlspecialchars($_POST['texto']); // Buena práctica DevSecOps (evita XSS)
        echo "<div class='result'>";
        echo "<strong>Texto original:</strong> " . $texto . "<br><br>";
        echo "<strong>MD5 (Inseguro):</strong> " . md5($texto) . "<br>";
        echo "<strong>SHA-1 (Obsoleto):</strong> " . sha1($texto) . "<br>";
        echo "<strong>SHA-256 (Recomendado):</strong> " . hash('sha256', $texto) . "<br>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>
