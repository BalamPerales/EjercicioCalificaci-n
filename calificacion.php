<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Calificación</title>
    <style>
        /* Estilos generales para centrar todo en la pantalla */
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #edf2f7; /* Un gris azulado moderno */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #2d3748; /* Color de texto gris oscuro */
        }

        /* La tarjeta que contendrá tu resultado */
        .card-resultado {
            background-color: #ffffff;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            text-align: center;
            max-width: 500px;
            width: 90%; /* Para que se adapte a móviles */
        }

        /* Estilo para las líneas de texto que imprime tu PHP */
        .resultado-linea {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        /* Estilo para el enlace de "Volver" */
        a {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.75rem 1.5rem;
            background-color: #3182ce; /* Azul atractivo */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        a:hover {
            background-color: #2c5282; /* Un azul más oscuro al pasar el mouse */
        }
    </style>
</head>
<body>

    <div class="card-resultado">
        <div class="resultado-linea">
            <?php
                // --- TU CÓDIGO PHP ORIGINAL ---
                $materia = $_POST['materia'];
                $calificacion = $_POST['calificacion'];

                if ($calificacion < 0 or $calificacion > 100) {
                    echo "Tu calificación no es válida, revisalo";
                } elseif ($calificacion < 60) {
                    echo "Curso: " . $materia . " | Nota: " . $calificacion . " -> F (Reprobado)";
                } elseif ($calificacion < 70) {
                    echo "Curso: " . $materia . " | Nota: " . $calificacion . " -> D (Aprobado minímo)";
                } elseif ($calificacion < 80) {
                    echo "Curso: " . $materia . " | Nota: " . $calificacion . " -> C (Aprobado)";
                } elseif ($calificacion < 90) {
                    echo "Curso: " . $materia . " | Nota: " . $calificacion . " -> B (Notable)";
                } elseif ($calificacion <= 100) {
                    echo "Curso: " . $materia . " | Nota: " . $calificacion . " -> A (Excelente)";
                }
                // --- FIN DE TU CÓDIGO PHP ORIGINAL ---
            ?>
        </div>

        <?php
            // Ponemos los saltos de línea y el enlace fuera del div de texto principal
            // para que el botón quede separado y bonito.
            echo "<br>"; 
            echo '<a href="index.php"> Volver </a>';
        ?>
    </div>
    </body>
</html>