<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Amortización</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background-color: #fff; }
        .header-info { margin-bottom: 20px; font-size: 1.1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #E6B7C1; color: white; padding: 12px; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; text-align: right; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn-volver { display: inline-block; margin-top: 20px; text-decoration: none; background: #333; color: white; padding: 10px 20px; border-radius: 5px; }
    </style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = $_POST['cedula'];
    $nombre = $_POST['nombre'];
    $monto = $_POST['monto'];
    $tasa_mensual = $_POST['tasa'] / 100; 
    $plazo = $_POST['plazo'];


    $numerador = $tasa_mensual * pow(1 + $tasa_mensual, $plazo);
    $denominador = pow(1 + $tasa_mensual, $plazo) - 1;
    $cuota_fija = $monto * ($numerador / $denominador);

    echo "<h2>Tabla de amortización</h2>";
    echo "<div class='header-info'>";
    echo "<strong>Cédula:</strong> $cedula <br>";
    echo "<strong>Cliente:</strong> $nombre";
    echo "</div>";

    echo "<table>
            <tr>
                <th>No. Cuota</th>
                <th>Saldo Anterior</th>
                <th>Valor Cuota Fija</th>
                <th>Abono Interés</th>
                <th>Abono Capital</th>
                <th>Nuevo Saldo</th>
            </tr>";

    $saldo_anterior = $monto;

    for ($i = 1; $i <= $plazo; $i++) {
        $abono_interes = $saldo_anterior * $tasa_mensual;
        $abono_capital = $cuota_fija - $abono_interes;
        $nuevo_saldo = $saldo_anterior - $abono_capital;

        if ($i == $plazo) $nuevo_saldo = 0;

        echo "<tr>
                <td>$i</td>
                <td>" . number_format($saldo_anterior, 2, ',', '.') . "</td>
                <td>" . number_format($cuota_fija, 2, ',', '.') . "</td>
                <td>" . number_format($abono_interes, 2, ',', '.') . "</td>
                <td>" . number_format($abono_capital, 2, ',', '.') . "</td>
                <td>" . number_format($nuevo_saldo, 2, ',', '.') . "</td>
              </tr>";

        $saldo_anterior = $nuevo_saldo;
    }

    echo "</table>";
}
?>

<a href="formulario4.php" class="btn-volver">Realizar otro cálculo</a>

</body>
</html>