<?php include("sesion.php"); ?>
<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home | Manuel Ortiz</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #1a1d20;
            color: #ffffff; /* Letras blancas en todo el cuerpo */
            min-height: 100vh;
            margin: 0;
        }

        /* Divisor visual de fondo */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 300px;
            background: #212529;
            z-index: -1;
        }

        .zona-central {
            padding-top: 80px;
            display: flex;
            justify-content: center;
        }

        .tarjeta-inicio {
            background: #2b3035;
            border-left: 5px solid #0dcaf0;
            padding: 50px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .mensaje-superior {
            font-family: 'Courier New', Courier, monospace;
            color: #0dcaf0; /* Mantenemos el cian para que resalte el estilo 'code' */
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .bienvenida-titulo {
            color: #ffffff !important;
            font-weight: 700;
        }

        /* Color blanco para el subtítulo que antes era gris */
        .text-muted-custom {
            color: rgba(255, 255, 255, 0.7); 
        }

        .small.text-info {
            color: #0dcaf0 !important; /* El aviso inferior lo dejamos en cian para que destaque */
        }
        
        hr {
            border-color: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body>
    
    <?php include("hd.html"); ?>

    <div class="zona-central">
        <div class="tarjeta-inicio">
            <div class="mensaje-superior">
                > Unit 6 Final Project
            </div>

            <h1 class="display-6 bienvenida-titulo">Welcome</h1>
            <p class="text-muted-custom mb-4">Manuel Ortiz Moreno</p>
            
            <hr>
            
            <p class="small text-info mt-3">
                <i class="bi bi-info-circle"></i> 
                Please select an option from the menu above to manage the database.
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>