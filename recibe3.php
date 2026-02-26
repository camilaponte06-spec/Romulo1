<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado IMC</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; padding-top: 50px; background-color: #f4f4f4; }
        .resultado-card {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            border-top: 8px solid #E6B7C1;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        .imc-valor { font-size: 2.5rem; font-weight: bold; color: #2c3e50; margin: 10px 0; }
        .categoria { font-size: 1.2rem; padding: 10px; border-radius: 8px; font-weight: bold; margin-bottom: 20px; }
        .btn-volver { 
            display: inline-block;
            text-decoration: none; 
            background-color: #333; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 5px;
            transition: 0.3s;
        }
        .btn-volver:hover { background-color: #555; }
    </style>
</head>
<body>
    <div class="resultado-card">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nombre = $_POST['nombre'];
            $peso = $_POST['peso'];
            $estatura = $_POST['estatura'];

            // Cálculo matemático: peso dividido por estatura al cuadrado
            $imc = $peso / ($estatura * $estatura);
            $imc_formateado = number_format($imc, 1);

            // Lógica de categorías según la tabla oficial
            if ($imc < 18.5) {
                $categoria = "Bajo peso";
                $color = "#bee5eb";
            } elseif ($imc >= 18.5 && $imc <= 24.9) {
                $categoria = "Saludable";
                $color = "#d4edda";
            } elseif ($imc >= 25.0 && $imc <= 29.9) {
                $categoria = "Sobrepeso";
                $color = "#fff3cd";
            } else {
                $categoria = "Obesidad";
                $color = "#f8d7da";
            }

            echo "<h2>Reporte del Paciente</h2>";
            echo "<p><strong>$nombre</strong>, tu resultado es:</p>";
            echo "<div class='imc-valor'>$imc_formateado</div>";
            echo "<div class='categoria' style='background-color: $color;'>$categoria</div>";
        }
        ?>
        <a href="formulario3.php" class="btn-volver">Volver a calcular</a>
    </div>
</body>
</html>