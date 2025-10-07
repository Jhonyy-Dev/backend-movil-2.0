<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperación de Contraseña</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 480px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #2c3e50;
        }

        p {
            color: #555;
            font-size: 16px;
            line-height: 1.5;
        }

        .code {
            display: inline-block;
            font-size: 24px;
            font-weight: bold;
            background-color: #e3f2fd;
            color: #1565c0;
            padding: 10px 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .note {
            font-size: 14px;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Recuperación de Contraseña</h2>
        <p>Utiliza el siguiente código para recuperar tu contraseña:</p>
        
        <div class="code">{{ $codigo }}</div>

        <p class="note">Este código expira en 30 minutos.</p>
    </div>
</body>
</html>
