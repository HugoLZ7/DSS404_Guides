<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversión de Bytes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .contenedor {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 320px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        input, select, button {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
        }

        .resultado {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h3>Conversión de Bytes</h3>

    <form method="POST">
        <label>Ingrese Bytes:</label>
        <input type="number" name="bytes" required>

        <label>Tipo de conversión:</label>
        <select name="tipo" required>
            <option value="BINARIO">BINARIO</option>
            <option value="MB">MB</option>
            <option value="GB">GB</option>
            <option value="HEXA">HEXA</option>
        </select>

        <button type="submit">Convertir</button>
    </form>

    <div class="resultado">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $bytes = $_POST["bytes"];
            $tipo = $_POST["tipo"];

            switch ($tipo) {

                case "BINARIO":
                    echo "Resultado: " . decbin($bytes);
                    break;

                case "MB":
                    echo "Resultado: " . round($bytes / pow(1024, 2), 4) . " MB";
                    break;

                case "GB":
                    echo "Resultado: " . round($bytes / pow(1024, 3), 6) . " GB";
                    break;

                case "HEXA":
                    echo "Resultado: " . dechex($bytes);
                    break;

                default:
                    echo "Conversión no válida";
            }
        }
        ?>
    </div>
</div>

</body>
</html>
