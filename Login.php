<?php
session_start();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1a202c;
            background: linear-gradient(130deg, #4a90e2 0%, #5a3c8e 55%, #2d3143 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        body {
            padding: 20px;
        }

        .form-wrapper {
            width: 100%;
            max-width: 460px;
            padding: 24px;
            background: rgba(255, 255, 255, 0.20);
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 24px 60px rgba(8, 23, 65, 0.35);
            backdrop-filter: blur(16px);
            border-radius: 20px;
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .form-wrapper:hover {
            transform: translateY(-4px);
            box-shadow: 0 28px 72px rgba(8, 23, 65, 0.45);
        }

        h3 {
            margin: 0 0 18px;
            color: #f4f7ff;
            text-align: center;
            font-size: 1.75rem;
            letter-spacing: 0.8px;
            text-shadow: 0 4px 8px rgba(13, 37, 89, 0.45);
        }

        .input {
            width: 100%;
            height: 46px;
            margin-bottom: 14px;
            padding: 0 14px;
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.72);
            font-size: 1rem;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .input:focus {
            outline: none;
            border-color: #6b74ff;
            box-shadow: 0 0 0 4px rgba(107, 116, 255, 0.2);
            background-color: #ffffff;
        }

        form button {
            width: 100%;
            border: none;
            cursor: pointer;
            padding: 12px 18px;
            border-radius: 14px;
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            background: linear-gradient(120deg, #6b74ff, #00d2ff);
            transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 18px rgba(3, 166, 254, 0.45);
            margin-top: 4px;
        }

        form button:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
            box-shadow: 0 12px 26px rgba(3, 166, 254, 0.55);
        }

        form button:active {
            transform: translateY(0);
            box-shadow: 0 5px 10px rgba(3, 166, 254, 0.4);
        }

        .info {
            text-align: center;
            font-size: 0.94rem;
            color: #eff4ff;
            margin-top: 8px;
        }

        .info a {
            color: #f8fbff;
            text-decoration: underline;
            font-weight: 600;
        }

        .wrong {
            color: #ffb0b0;
            font-size: 0.9rem;
            margin-top: 2px;
        }
    </style>
</head>

<body>

    <div class="form-wrapper">

        <?php
        if (isset($_SESSION['error'])) {
            echo "<p class='wrong'>" . $_SESSION['error'] . "</p>";
            unset($_SESSION['error']);
        }

        ?>

        <form class="form" action="handle/handleLogin.php" method="POST">

            <h3>Login Here</h3>
            <input placeholder="Enter Email" class="input" type="email" name="email" id="" value="">
            <input class="input" placeholder="Enter Password" type="password" name="password" id="">
            <button type="submit" name="submit">Login</button>

            <p class="info">New user? <a href="register.php">Register</a></p>

        </form>
    </div>
</body>

</html>