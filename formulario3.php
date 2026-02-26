<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario 3 - Cálculo de IMC</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; padding-top: 50px; background-color: #f9f9f9; }
        .formulario-imc {
            background-color: #E6B7C1; 
            padding: 25px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .campo { display: flex; justify-content: space-between; margin-bottom: 12px; align-items: center; }
        label { font-weight: bold; color: #333; flex: 1; }
        input[type="text"], input[type="number"] { flex: 1.5; padding: 8px; border: 1px solid #ccc; border-radius: 5px; outline: none; }
        .btn-enviar {
            width: 100%;
            padding: 10px;
            background: linear-gradient(to bottom, #ffffff, #dcdcdc);
            border: 1px solid #999;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-enviar:hover { background: #e2e2e2; }
    </style>
</head>
<body>
    <div class="formulario-imc">
        <form action="recibe3.php" method="POST">
            <div class="campo">
                <label>Nombre del paciente:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="campo">
                <label>Peso en kilogramos:</label>
                <input type="number" name="peso" step="0.1" placeholder="Ej: 75.5" required>
            </div>
            <div class="campo">
                <label>Estatura en metros:</label>
                <input type="number" name="estatura" step="0.01" placeholder="Ej: 1.75" required>
            </div>
            <input type="submit" value="Enviar" class="btn-enviar">
        </form>
    </div>
</body>
</html>