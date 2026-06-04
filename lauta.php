<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi primer PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            text-align: center;
            margin-top: 50px;
        }
        .contenedor {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: inline-block;
        }
        .hora {
            font-size: 2em;
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>

    <div class="contenedor">
        <h1>¡Hola!</h1>
        
        <?php
        // Configurar la zona horaria para Uruguay
        date_default_timezone_set('America/Montevideo');

        // Obtener la hora actual
        $hora_actual = date('H:i:s');
        $dia_semana = date('l'); // Día de la semana en inglés

        // Traducir el día al español
        $dias_es = [
            'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles',
            'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'
        ];
        $dia_es = $dias_es[$dia_semana];

        // Mostrar mensaje dependiendo de la hora
        $hora = (int)date('H');
        if ($hora < 12) {
            echo "<p>Muy buenos días. Hoy es $dia_es.</p>";
        } elseif ($hora < 18) {
            echo "<p>Muy buenas tardes. Hoy es $dia_es.</p>";
        } else {
            echo "<p>Muy buenas noches. Hoy es $dia_es.</p>";
        }

        // Mostrar la hora exacta
        echo "<p>La hora actual en Montevideo es:</p>";
        echo "<div class='hora'>$hora_actual</div>";
        ?>

    </div>

</body>
</html>