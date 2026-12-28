<?php
// Ajusta la hora y el destinatario según lo necesites
$destinatario = "tu-novia@ejemplo.com";
$asunto = "💌 Un mensaje para ti";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Para ti 💕</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ffd6e8 0%, #ffb3d9 40%, #ff8ac2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        .tarjeta {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 48px 40px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(255, 105, 180, 0.35);
            max-width: 420px;
            width: 90%;
            position: relative;
            animation: aparecer 1.2s ease-out;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .corazon {
            font-size: 56px;
            display: inline-block;
            animation: latir 1.4s ease-in-out infinite;
        }

        @keyframes latir {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }
        }

        h1 {
            color: #d63384;
            font-size: 2rem;
            margin: 18px 0 10px;
            font-weight: 700;
        }

        p {
            color: #a02868;
            font-size: 1.15rem;
            line-height: 1.6;
        }

        .firma {
            margin-top: 24px;
            font-size: 0.95rem;
            color: #c471a5;
            font-style: italic;
        }

        /* Corazones flotantes de fondo */
        .flotante {
            position: fixed;
            font-size: 22px;
            opacity: 0.5;
            animation: flotar linear infinite;
            pointer-events: none;
        }

        @keyframes flotar {
            from {
                transform: translateY(105vh) rotate(0deg);
            }

            to {
                transform: translateY(-10vh) rotate(360deg);
            }
        }
    </style>
</head>

<body>

    <?php
    // Genera corazones flotantes aleatorios
    for ($i = 0; $i < 14; $i++):
        $left = rand(0, 100);
        $dur = rand(6, 14);
        $delay = rand(0, 8);
        $emoji = ['💕', '💖', '💗', '🌸', '💘', '🩷'][rand(0, 5)];
        ?>
        <span class="flotante"
            style="left:<?= $left ?>%; animation-duration:<?= $dur ?>s; animation-delay:-<?= $delay ?>s;"><?= $emoji ?></span>
    <?php endfor; ?>

    <div class="tarjeta">
        <span class="corazon">💗</span>
        <h1>Te amo mucho</h1>
        <p>
            Solo quería que supieras que,
            a esta hora, estás en mis
            pensamientos. Eres mi
            alegría favorita.
        </p>
        <div class="firma">
            — Con todo mi corazón, para ti 💕
        </div>
    </div>

</body>

</html>