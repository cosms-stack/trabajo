<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego del Impostor 🕵️‍♂️</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #0b132b;
            color: #ffffff;
            text-align: center;
            padding: 30px;
        }
        h1 {
            color: #f9d71c;
        }
        form {
            background-color: #1c2541;
            padding: 20px;
            border-radius: 15px;
            display: inline-block;
        }
        input[type="number"] {
            width: 60px;
            padding: 5px;
            border-radius: 5px;
            border: none;
            text-align: center;
        }
        button {
            background-color: #5bc0be;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 8px 15px;
            margin-top: 10px;
            cursor: pointer;
        }
        button:hover {
            background-color: #3aafa9;
        }
        .resultado {
            background-color: #1c2541;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            display: inline-block;
            text-align: left;
        }
        .jugador {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h1>🎭 Juego del Impostor</h1>
    <p>Escribe cuántos jugadores participarán y descubre quién es el impostor.</p>

    <form method="post">
        <label for="jugadores">Número de jugadores:</label>
        <input type="number" name="jugadores" id="jugadores" min="3" max="10" required>
        <br>
        <button type="submit">Comenzar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $jugadores = (int) $_POST["jugadores"];

    
        $palabras = [
            ["Perro", "Gato"],
            ["Playa", "Piscina"],
            ["Pizza", "Hamburguesa"],
            ["Sol", "Luna"],
            ["Fútbol", "Baloncesto"],
            ["Montaña", "Río"],
            ["Cine", "Teatro"],
            ["Chocolate", "Vainilla"],
            ["Avión", "Barco"],
            ["Computador", "Celular"]
        ];

        $par = $palabras[array_rand($palabras)];
        $palabra_normal = $par[0];
        $palabra_impostor = $par[1];

        $impostor = rand(1, $jugadores);

        echo "<div class='resultado'>";
        echo "<h2>🔹 Palabras asignadas</h2>";

        for ($i = 1; $i <= $jugadores; $i++) {
            if ($i == $impostor) {
                echo "<p class='jugador'>Jugador $i: <strong>$palabra_impostor</strong></p>";
            } else {
                echo "<p class='jugador'>Jugador $i: <strong>$palabra_normal</strong></p>";
            }
        }

        echo "<hr><p>🤫 El impostor es el <strong>jugador $impostor</strong> (¡guárdalo en secreto!).</p>";
        echo "</div>";
    }
    ?>
</body>
</html>