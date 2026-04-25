<?php
<!DOCTYPE html>
<html>
	<head>
    <meta charset="UTF-8">
    <title>MotoRepuestos Pro - Costa Rica</title>
    <link rel="stylesheet" href="VENTAREP.css">
</head>
<body>

    <header>
        <h1>MotoRepuestos Cardenas</h1>
        <nav>
            <ul class="menu-principal">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#catalogo">Catálogo</a>
                    <ul class="submenu">
                        <li><a href="#">Motores</a></li>
                        <li><a href="#">Frenos</a></li>
                    </ul>
                </li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#nosotros">Nosotros</a></li>
                <li><a href="#contacto">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <main class="contenedor">
        <section id="inicio" class="seccion">
            <h2>Pasión por las dos ruedas</h2>
            <p>Bienvenidos a la solución integral para el mantenimiento de su motocicleta. Ofrecemos componentes de alta calidad para garantizar su seguridad en carretera.</p>
            <div class="imagen-placeholder">
                <img src="https://images.unsplash.com/photo-1558981285-6f0c94958bb6?q=80&w=500" alt="Taller de motos">
            </div>
        </section>

       <section id="catalogo" class="seccion">
    <h2>Nuestro Catálogo de Repuestos</h2>
    <div class="grid-repuestos">
    
    <article class="tarjeta-producto">
            <h3>Kit de tracción</h3>
            <p>Cadenas y piñones reforzados para larga duración.</p>
            <div class="contenedor-foto">
                <img src="https://i5.walmartimages.com.mx/mg/gm/3pp/asr/ba3eebb8-01ec-4d9e-9107-be502f327bf2.b4a60ca2d6e3d554b6752da666200d5e.jpeg?odnHeight=2000&odnWidth=2000&odnBg=ffffff" style="width: 250px !important; height: auto !important; display: block;" alt="iluminacion">
            </div>
        </article>
        
        <article class="tarjeta-producto">
            <h3>Iluminación LED</h3>
            <p>Focos de alta potencia para rutas nocturnas y mayor seguridad.</p>
            <div class="contenedor-foto">
                <img src="https://m.media-amazon.com/images/I/51N8SldWSNL._AC_.jpg" style="width: 250px !important; height: auto !important; display: block;" alt="iluminacion">
            </div>
        </article>

        <article class="tarjeta-producto">
    <h3>Puños Suaves</h3>
    <p>Comodidad superior y mejor agarre a la hora de manejar.</p>
    <div class="contenedor-foto">
        <img src="https://i5.walmartimages.com/asr/cec83663-0f8d-492e-bdeb-f345503072c3.cd9009c6059e82bb1017de8bec5a1a54.jpeg" alt="Puños para Moto"style="width: 250px !important; height: auto !important; display: block;" alt="Puños para Moto">
    </div>
</article>
<article class="tarjeta-producto">
    <h3>Cascos</h3>
    <p>Variedad en diseños, tallas y más.</p>
    <div class="contenedor-foto">
        <img src="https://tse4.mm.bing.net/th/id/OIP.V7ycHn5BWbW-HcuCg7d_kQHaE8?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Puños para Moto"style="width: 250px !important; height: auto !important; display: block;" alt="Puños para Moto">
    </div>
</article>
    </div>
</section>

        <section id="servicios" class="seccion">
            <h2>Servicios Especializados</h2>
            <ul>
                <li>Instalación de repuestos originales.</li>
                <li>Asesoría técnica para modificaciones.</li>
                <li>Envíos a todo el país.</li>
            </ul>
        </section>

        <section id="nosotros" class="seccion">
            <h2>Sobre Nosotros</h2>
            <p>Somos una empresa costarricense dedicada a la importación de repuestos genuinos desde 2010.</p>
        </section>

        <div class="form-container" id="contacto">
<h2>Contacto</h2>
 
    <form action="guardar_contacto.php" method="post">
 
        <label for="nombre">Nombre:</label>
<input type="text" id="nombre" name="nombre" required>
<label for="celular">Celular:</label>
<input type="tel" id="celular" name="celular" pattern="[0-9]{8}" placeholder="Ej: 88888888" required>
<label for="correo">Correo Electrónico:</label>
<input type="email" id="correo" name="correo" required>
<button type="submit">Enviar</button>
 
    </form>
</div> 
    </main>

    <footer>
        <p>Desarrollado por: Danna Rodríguez | Estudiante de Ingeniería</p>
        <p>&copy; 2026 MotoRepuestos Cardenas. Todos los derechos reservados.</p>
    </footer>
    
    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Contacto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .form-container {
            width: 300px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        label {
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>

</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Contacto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .form-container {
            width: 300px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        label {
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
</html>
</body>
</html>
?>