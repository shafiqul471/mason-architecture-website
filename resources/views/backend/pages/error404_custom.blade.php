<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <style>
        /* --- CSS Reset & Global Styles --- */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');

        :root {
            --bg-color: #121212;
            --text-color: #e0e0e0;
            --primary-color: #03a9f4;
            /* A vibrant blue */
            --glitch-color-1: #ff00c1;
            /* Magenta */
            --glitch-color-2: #00ff95;
            /* Green */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            overflow: hidden;
            /* Hide scrollbars */
        }

        /* --- Main Content Container --- */
        .container {
            max-width: 600px;
            padding: 2rem;
            z-index: 2;
            /* Ensure content is above the glitch effect */
        }

        /* --- The "404" Glitch Text --- */
        .glitch-text {
            font-size: clamp(6rem, 25vw, 12rem);
            /* Responsive font size */
            font-weight: 700;
            position: relative;
            user-select: none;
            /* Prevent text selection */
            text-shadow:
                0 0 5px rgba(3, 169, 244, 0.3),
                0 0 10px rgba(3, 169, 244, 0.3),
                0 0 20px rgba(3, 169, 244, 0.2);
        }

        /* The ::before and ::after pseudo-elements create the glitch layers */
        .glitch-text::before,
        .glitch-text::after {
            content: '404';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--bg-color);
            overflow: hidden;
        }

        .glitch-text::before {
            left: 2px;
            text-shadow: -2px 0 var(--glitch-color-1);
            animation: glitch-anim-1 2.5s infinite linear alternate-reverse;
        }

        .glitch-text::after {
            left: -2px;
            text-shadow: -2px 0 var(--glitch-color-2), 2px 2px var(--primary-color);
            animation: glitch-anim-2 2.5s infinite linear alternate-reverse;
        }

        /* --- Glitch Animations --- */
        @keyframes glitch-anim-1 {
            0% {
                clip-path: inset(15% 0 86% 0);
            }

            10% {
                clip-path: inset(51% 0 38% 0);
            }

            20% {
                clip-path: inset(18% 0 25% 0);
            }

            30% {
                clip-path: inset(45% 0 50% 0);
            }

            40% {
                clip-path: inset(28% 0 15% 0);
            }

            50% {
                clip-path: inset(62% 0 33% 0);
            }

            60% {
                clip-path: inset(80% 0 10% 0);
            }

            70% {
                clip-path: inset(12% 0 75% 0);
            }

            80% {
                clip-path: inset(48% 0 42% 0);
            }

            90% {
                clip-path: inset(90% 0 5% 0);
            }

            100% {
                clip-path: inset(23% 0 68% 0);
            }
        }

        @keyframes glitch-anim-2 {
            0% {
                clip-path: inset(78% 0 12% 0);
            }

            10% {
                clip-path: inset(40% 0 45% 0);
            }

            20% {
                clip-path: inset(85% 0 5% 0);
            }

            30% {
                clip-path: inset(20% 0 70% 0);
            }

            40% {
                clip-path: inset(60% 0 30% 0);
            }

            50% {
                clip-path: inset(33% 0 58% 0);
            }

            60% {
                clip-path: inset(5% 0 90% 0);
            }

            70% {
                clip-path: inset(65% 0 20% 0);
            }

            80% {
                clip-path: inset(42% 0 52% 0);
            }

            90% {
                clip-path: inset(75% 0 15% 0);
            }

            100% {
                clip-path: inset(10% 0 80% 0);
            }
        }

        /* --- Supporting Text & Button --- */
        h2 {
            font-size: clamp(1.5rem, 5vw, 2.5rem);
            margin-top: 1rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
            text-transform: uppercase;
        }

        p {
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            max-width: 450px;
            margin-left: auto;
            margin-right: auto;
        }

        .home-button {
            display: inline-block;
            padding: 12px 28px;
            background-color: var(--primary-color);
            color: var(--bg-color);
            text-decoration: none;
            font-weight: 700;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(3, 169, 244, 0.4);
        }

        .home-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(3, 169, 244, 0.6);
        }
    </style>
</head>

<body>

    <div class="container">
        <h1 class="glitch-text">404</h1>
        <h2>Page Not Found</h2>
        <p>
            Oops! The page you are looking for seems to have been lost in the digital void. It might have been moved,
            deleted, or you may have mistyped the address.
        </p>
        <a href="/" class="home-button">Go to Homepage</a>
    </div>

</body>

</html>

