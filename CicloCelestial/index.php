<!DOCTYPE html>
<html>
<head>
    <title>El Maestro del Ciclo Celestial</title>
    <link rel="stylesheet" type="text/css" href="estilo.css">
</head>
<body>
    <h1>Calculadora de Elemento Celestial</h1>
    <form method="post" action="">
        <label>Ingresa un año:</label>
        <input type="number" name="anio" required>
        <input type="submit" value="Calcular">
    </form>

    <?php
        if(isset($_POST['anio'])){
            $año = $_POST['anio'];
            $elemento = calcularElemento($año);
            echo "<p>El año $año corresponde al elemento: <b>$elemento</b></p>";
        }

        function calcularElemento($año){
            $resta = $año - 4;
            $residuo = $resta % 10;

            if($residuo == 0 || $residuo == 1){
                return "Madera";
            } elseif($residuo == 2 || $residuo == 3){
                return "Fuego";
            } elseif($residuo == 4 || $residuo == 5){
                return "Tierra";
            } elseif($residuo == 6 || $residuo == 7){
                return "Metal";
            } elseif($residuo == 8 || $residuo == 9){
                return "Agua";
            }
        }
    ?>
</body>
</html>