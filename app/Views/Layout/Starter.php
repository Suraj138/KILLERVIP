<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title><?= BASE_NAME ?> - <?= isset($title) ? $title : 'Panel' ?></title>
    <?= $this->renderSection('css') ?>

    <?= link_tag('assets/css/natacode.css') ?>

    <script src="https://code.jquery.com/jquery-3.6.0.js"
        integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            margin: 0;
            padding: 0;
            background-color: #0b0b0b;
            overflow-x: hidden;
            position: relative;
            color: #00ff00;
        }

        /* Animated Background */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            z-index: -2;
            filter: brightness(0.2) hue-rotate(90deg);
            animation: backgroundPulse 20s infinite alternate;
        }

        /* Animated Overlay */
        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(0, 255, 0, 0.05) 0%, rgba(0, 0, 0, 0.7) 100%);
            z-index: -1;
            animation: gradientShift 15s infinite alternate;
        }

        /* Floating Matrix Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background-color: rgba(0, 255, 0, 0.6);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        @keyframes backgroundPulse {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(1.05);
            }
        }

        @keyframes gradientShift {
            0% {
                opacity: 0.7;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                opacity: 0.7;
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }

        /* Neon Text Glow */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        a,
        .btn {
            color: #00ff00;
            text-shadow: 0 0 5px #00ff00, 0 0 10px #00ff00, 0 0 20px #00ff00;
        }

        /* Buttons */
        .btn {
            background-color: rgba(0, 0, 0, 0.3);
            border: 1px solid #00ff00;
            color: #00ff00;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #00ff00;
            color: #000;
            box-shadow: 0 0 15px #00ff00;
        }

        /* Containers & Cards */
        .container,
        .card {
            background-color: rgba(0, 0, 0, 0.4);
            border: 1px solid #00ff00;
            box-shadow: 0 0 10px #00ff00;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        /* Footer */
        footer {
            background-color: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(5px);
            border-top: 1px solid rgba(0, 255, 0, 0.2);
            color: #00ff00 !important;
            font-family: monospace;
        }

        footer small::after {
            content: "_";
            animation: blink 1s step-start infinite;
        }

        @keyframes blink {
            0%,
            50% {
                opacity: 1;
            }

            51%,
            100% {
                opacity: 0;
            }
        }

        /* Switches and other UI */
        .switch input:checked+.slider {
            background-color: #00ff00;
        }

        .switch input:checked+.slider:before {
            transform: translateX(20px);
        }

        .slider {
            background-color: rgba(204, 204, 204, 0.1);
        }
    </style>
</head>

<body>
    <!-- Start menu -->
    <?= $this->include('Layout/Header') ?>
    <!-- End of menu -->

    <!-- Particles container -->
    <div class="particles" id="particles"></div>

    <main>
        <div class="container p-6 py-4 mb-2">
            <!-- Start content -->
            <?= $this->renderSection('content') ?>
            <!-- End of content -->
        </div>
    </main>

    <footer class="py-3 text-white">
        <div class="container">
            <small class="text-warning">&copy; <?= date('Y') ?> - <?= BASE_NAME ?></small>
        </div>
    </footer>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.1.0/sweetalert2.all.min.js"
        integrity="sha512-0UUEaq/z58JSHpPgPv8bvdhHFRswZzxJUT9y+Kld5janc9EWgGEVGfWV1hXvIvAJ8MmsR5d4XV9lsuA90xXqUQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <?= script_tag('assets/js/natacode.js') ?>
    <?= $this->renderSection('js') ?>

    <!-- Particle JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const size = Math.random() * 4 + 1;
                const duration = Math.random() * 20 + 10;
                const delay = Math.random() * 10;

                particle.style.left = `${posX}%`;
                particle.style.top = `${posY}%`;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${delay}s`;

                particlesContainer.appendChild(particle);
            }

            // Matrix effect
            const canvas = document.createElement('canvas');
            document.body.appendChild(canvas);
            canvas.style.position = 'fixed';
            canvas.style.top = 0;
            canvas.style.left = 0;
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            canvas.style.zIndex = '-2';
            const ctx = canvas.getContext('2d');

            const letters = '01';
            const fontSize = 14;
            const columns = canvas.width / fontSize;
            const drops = Array.from({ length: columns }, () => 1);

            function draw() {
                ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.fillStyle = '#0f0';
                ctx.font = fontSize + 'px monospace';

                drops.forEach((y, x) => {
                    const text = letters[Math.floor(Math.random() * letters.length)];
                    ctx.fillText(text, x * fontSize, y * fontSize);

                    if (y * fontSize > canvas.height && Math.random() > 0.975) {
                        drops[x] = 0;
                    }
                    drops[x]++;
                });
            }

            setInterval(draw, 50);
        });
    </script>
</body>

</html>
