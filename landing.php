<?php

$greetingMessage = "Welcome to the Fun Zone!";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e0f7fa;
        }
        header {
            background-color: #00838f;
            color: #fff;
            padding: 30px 0;
            text-align: center;
            border-bottom: 5px solid #004d40;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 36px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        section {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 60vh;
            background-color: #ffffff;
            margin: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .content {
            text-align: center;
            padding: 30px;
        }
        h2 {
            font-size: 28px;
            color: #00796b;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            color: #004d40;
            margin-bottom: 15px;
            font-style: italic;
        }
        .cta-button {
            padding: 12px 30px;
            background-color: #ff7043;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 18px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .cta-button:hover {
            background-color: #ff5722;
            transform: scale(1.05);
        }
        footer {
            background-color: #00838f;
            color: white;
            text-align: center;
            padding: 15px;
            position: absolute;
            bottom: 0;
            width: 100%;
            font-size: 16px;
            border-top: 5px solid #004d40;
        }
    </style>
</head>
<body>

<header>
    <h1><?php echo $greetingMessage; ?></h1>
</header>

<section>
    <div class="content">
        <h2>"Inspiring Quotes"</h2>
        <p>"Every day is a chance to grow, explore, and create!"</p>
        <p>"Challenges are opportunities to get better, learn more, and shine brighter!"</p>
        
        <a href="#" class="cta-button">Let's Explore!</a>
    </div>
</section>

<footer>
    <p>&copy; Kurt Russel Bacon - All Rights Reserved</p>
</footer>

</body>
</html>
