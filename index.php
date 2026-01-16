<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto PHP Jordy - Institución Educativa</title>
    <style>
        
        body { font-family: 'Arial', sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; line-height: 1.6; color: #333; }
        header { background: #0056b3; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        h1 { margin: 0; }
        
        /* Menú de Navegación */
        nav { background: #f4f4f4; padding: 10px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ddd; }
        nav a { text-decoration: none; color: #333; font-weight: bold; margin-right: 20px; padding: 5px 10px; border-radius: 4px; transition: 0.3s; }
        nav a:hover { background: #0056b3; color: white; }

        .contenido { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .mensaje-get { background: #e3f2fd; color: #0d47a1; padding: 10px; border-left: 4px solid #0d47a1; margin-bottom: 20px; }
        
        /* Formulario */
        form { display: flex; flex-direction: column; gap: 15px; max-width: 400px; }
        input[type="text"], input[type="email"] { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #28a745; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }

        /* Resultado POST */
        .resultado-post { background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>

    <header>
        <h1>Institución Educativa JTR - Portal Web</h1>
        <p>Ejemplo de uso de métodos GET y POST en PHP</p>
    </header>

    <!-- MENÚ DE NAVEGACIÓN (MÉTODO GET) -->
    <!-- Al hacer clic, enviamos la variable 'seccion' por la URL -->
    <nav>
        <a href="index.php?seccion=inicio">Inicio</a>
        <a href="index.php?seccion=unidades">Unidades</a>
        <a href="index.php?seccion=contacto">Contacto</a>
    </nav>

    <div class="contenido">
        
        <?php
        // --- LÓGICA PHP (Lado del Servidor) ---

        // 1. MANEJO DE GET (Navegación)
        // Verificamos si existe la variable 'seccion' en la URL
        $seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'inicio'; // Por defecto 'inicio'

        // Mostramos un mensaje indicando qué sección se seleccionó 
        echo "<div class='mensaje-get'>";
        echo "<strong>Estado GET:</strong> Has navegado a la sección: <u>" . ucfirst($seccion) . "</u>";
        echo "</div>";

        // Mostramos el contenido dinámico según la sección
        switch ($seccion) {
            case 'inicio':
                echo "<h2>Bienvenido al Portal Educativo</h2>";
                echo "<p>Selecciona una opción del menú para navegar.</p>";
                break;

            case 'unidades':
                echo "<h2>Unidades Académicas</h2>";
                echo "<ul>";
                echo "<li>Unidad 1: Introducción a la Programación</li>";
                echo "<li>Unidad 2: Desarrollo Web Frontend</li>";
                echo "<li>Unidad 3: Backend con PHP</li>";
                echo "</ul>";
                break;

            case 'contacto':
                echo "<h2>Formulario de Contacto</h2>";
                echo "<p>Envíanos tus datos para más información.</p>";
                
                // El action="" envía los datos a esta misma página
                ?>
                <form action="index.php?seccion=contacto" method="POST">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre completo" required>

                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>

                    <button type="submit">Enviar Datos (POST)</button>
                </form>
                <?php
                break;

            default:
                echo "<h2>Sección no encontrada</h2>";
                break;
        }

        // Verificamos si el servidor recibió una petición POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $nombre = isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '';
            $correo = isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '';

            if ($nombre && $correo) {
                echo "<div class='resultado-post'>";
                echo "<h3>✅ ¡Datos Recibidos por el Servidor!</h3>";
                echo "<p>El servidor ha procesado la siguiente información:</p>";
                echo "<ul>";
                echo "<li><strong>Nombre:</strong> $nombre</li>";
                echo "<li><strong>Correo:</strong> $correo</li>";
                echo "</ul>";
                echo "</div>";
            }
        }
        ?>

    </div>

</body>
</html>