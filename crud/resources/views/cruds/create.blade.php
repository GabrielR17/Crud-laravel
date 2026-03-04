<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Inscripción</title>
    <style>
        /* Estilos básicos para el cuerpo y el formulario */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding-top: 50px;
            margin: 0;
        }

        form {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            margin-top: 20px;
        }

        h1 {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }

        /* Estilo para los campos de texto y correo */
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        /* Estilo para las etiquetas (labels) */
        label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        /* Contenedor para los botones que estén en la misma fila */
        .button-container {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }

        /* Estilos para los botones */
        .form-button {
            padding: 12px 20px;
            gap: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 31%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: background-color 0.3s ease;
        }

        /* Estilo del botón de "Guardar" */
        .save-button {
            background-color: #007bff;
            color: white;
        }

        .save-button:hover {
            background-color: #0056b3;
        }

        /* Estilo para el botón de "Atrás" */
        .back-button {
            background-color: #6c757d;
            color: white;
        }

        .back-button:hover {
            background-color: #5a6268;
        }

        /* Estilo para el nuevo botón "Cancelar" */
        .cancel-button {
            background-color: #dc3545;
            color: white;
        }

        .cancel-button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <h1>Nueva Inscripción</h1>
    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf
        <label for="codigo">Código:</label>
        <input type="text" id="codigo" name="codigo" placeholder="Código" required>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>

        <label for="correo">Correo:</label>
        <input type="email" id="correo" name="correo" placeholder="Correo" required>

        <div class="button-container">
            <a href="{{ route('usuarios.index') }}" class="form-button back-button">Atrás</a>
            <button type="submit" class="form-button save-button">Guardar</button>
        </div>
    </form>
</body>
</html>