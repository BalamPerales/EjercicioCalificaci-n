<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificaciones</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5; 
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        width: 400px;
        text-align: center;
    }

    h1 { color: #1a73e8; margin-bottom: 1.5rem; }

    /* Estos estilos (resultado, aprobado, etc.) se usarán cuando
       envíes el formulario, no afectan ahora, pero está bien dejarlos. */
    .resultado {
        font-size: 1.2rem;
        margin: 20px 0;
        padding: 15px;
        border-radius: 8px;
        font-weight: bold;
    }
    .aprobado { background-color: #e6fffa; color: #047857; border: 1px solid #047857; }
    .reprobado { background-color: #fff5f5; color: #c53030; border: 1px solid #c53030; }
    .error { background-color: #fffaf0; color: #c05621; border: 1px solid #c05621; }

    /* Agregué un poco de estilo a los inputs y botón para que combinen */
    input {
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 80%;
    }
    
    button {
        background-color: #1a73e8;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1rem;
    }
    button:hover { background-color: #1557b0; }
</style>
</head>
<body>
    
    <div class="card">
        
        <?php
            $dinamica = "Lugar escolar";
            echo "<h1>" . $dinamica . "</h1>";
        ?>

        <form action="calificacion.php" method="post">
            <p style="margin-bottom: 5px; font-weight: 500;">¿Cuál fue tu materia?</p>
            <input type="text" placeholder="Ej. Matemáticas" name="materia" required>
            
            <p style="margin-bottom: 5px; font-weight: 500;">¿Cuál fue tu calificación?</p>
            <input type="text" placeholder="0 - 100" name="calificacion" required>
            
            <br><br>
            <button>Enviar</button>
        </form>

    </div> 
    </body>
</html>