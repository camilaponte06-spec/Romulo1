<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
    <style>
h1{
    text-align: center;
    color:white;

}
body{
    background-color: #ffffff;
    font-family: Arial, sans-serif;
    padding-top: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
}
.boton{
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #000000;
    padding: 8px 20px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 0.9rem;
    border: 1px solid #000000;
}
.boton:hover {
    background: linear-gradient(to bottom, #f0f0f0 0%, #b8b8b8 100%);
    transform: scale(1.05);
}
.container {
    background-color: #E6B7C1;
    padding: 30px;
    border-radius: 20px;
    width: 600px;
    color: rgb(243, 243, 243);
    border: 2px solid #0e0202;
    text-align: center;
    align-items: center;
}
.form-group {
    display: flex;       
    align-items: center; 
    margin-bottom: 15px; 
    width: 100%;         
}

label {
    color: white;        
    width: 300px;        
    font-weight: bold;
    text-align: left;    
}

input {
    flex: 1;             
    padding: 8px;
    border-radius: 5px;
    border: none;
    outline: none;
}
    </style>
</head>
<body>
    <div class="container">
        <div><h1>Calculo de Pago de Nomina</h1></div>
    <form action="calcular.php" method="post">
        <div class="form-group"><label>Nombre del Vendedor: </label><input type="text" name="nombre" required></div>
        <div class="form-group"><label>Cantidad de Automoviles Vendidos:  </label><input type="number" name="cantidad" required></div>
        <div class="form-group"><label>Precio Total de Automoviles Vendidos: </label><input type="text" name="total" step="0.01" placeholder="$ 0" required></div>
        <input type="submit" name="btn-enviar" value="Calcular" class="boton">
    </form>
    </div>
</body>
</html>