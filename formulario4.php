<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario 4 - Amortización de Crédito</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 450px; }
        h2 { text-align: center; color: #E6B7C1; border-bottom: 2px solid #e8f0fe; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #444; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background-color: #E6B7C1; color: white; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .btn:hover { background-color: #1557b0; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Crédito Método Francés</h2>
        <form action="recibe4.php" method="POST">
            <div class="form-group">
                <label>Cédula del cliente:</label>
                <input type="text" name="cedula" required>
            </div>
            <div class="form-group">
                <label>Nombre del cliente:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Monto del crédito ($):</label>
                <input type="number" name="monto" required>
            </div>
            <div class="form-group">
                <label>Tasa de interés mensual (%):</label>
                <input type="number" name="tasa" step="0.01" placeholder="Ej: 2" required>
            </div>
            <div class="form-group">
                <label>Plazo en meses:</label>
                <input type="number" name="plazo" required>
            </div>
            <button type="submit" class="btn">Generar Tabla</button>
        </form>
    </div>
</body>
</html>