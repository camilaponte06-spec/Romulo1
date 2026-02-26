<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        
        body {
            background-color: #f0f0f0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        .card-resultado {
            background-color: #E6B7C1; 
            color: white;
            padding: 30px;
            border-radius: 20px;
            width: 350px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            border: 1px solid #083a46;
        }

        h2 { margin-top: 0; font-size: 1.4rem; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px; }

        .btn-volver {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #333;
            background: linear-gradient(to bottom, #ffffff 0%, #e1e1e1 100%);
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 0.9rem;
            border: 1px solid #030303;
        }
        .btn-volver:hover {
            background: linear-gradient(to bottom, #f0f0f0 0%, #b8b8b8 100%);
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="card-resultado">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $SALARIO_BASICO = 737000;
        $COMISION_POR_AUTO = 50000;
        $PORCENTAJE_VENTA = 0.05;
        
        $nombre = $_POST['nombre'];
        $cantidad_vehiculos = $_POST['cantidad'];
        $total_venta = $_POST['total'];
        
        $total_comision_fija = $cantidad_vehiculos * $COMISION_POR_AUTO;
        $comision_porcentaje = $total_venta * $PORCENTAJE_VENTA;
        $salario_final = $SALARIO_BASICO + $total_comision_fija + $comision_porcentaje;
    
        echo "<h2>Resumen de Pago</h2>";
        echo "Señor(a) " . $nombre . " su pago sera: " . "<br>";
        echo "Salario Básico: $" . number_format($SALARIO_BASICO, 0, ',', '.') . "<br>";
        echo "Comisión por autos vendidos ($cantidad_vehiculos): $" . number_format($total_comision_fija, 0, ',', '.') . "<br>";
        echo "5% del valor de ventas: $" . number_format($comision_porcentaje, 0, ',', '.') . "<br>";
        echo "<hr>";
        echo "<strong>Total a Pagar: $" . number_format($salario_final, 0, ',', '.') . "</strong>";
        echo "<br><a href='formulario2.php' class='btn-volver'>Realizar otro calculo</a>";
    }
    ?>
    </div>
</body>
</html>