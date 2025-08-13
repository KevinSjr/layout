<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .links-container {
            margin: 20px 0;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
        .links-container div {
            margin: 10px 0;
            padding: 5px;
            border-bottom: 1px solid #ddd;
        }
        .icons-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        .icon {
            padding: 10px;
            background-color: #e0e0e0;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .icon:hover {
            background-color: #ccc;
            transform: scale(1.1);
        }
        .icon svg {
            width: 32px;
            height: 32px;
        }
        .icon:nth-child(1) svg path:last-child {
            fill: #1877F2; /* Facebook blue */
        }
        .icon:nth-child(2) svg path:last-child {
            fill: #E4405F; /* Instagram pink/purple */
        }
        .icon:nth-child(3) svg path:last-child {
            fill: #1DA1F2; /* Twitter blue */
        }
        .icon:nth-child(4) svg path:last-child {
            fill: #FF0000; /* YouTube red */
        }
        .icon:nth-child(5) svg path:last-child {
            fill: #0A66C2; /* LinkedIn blue */
        }
    </style>
</head>
<body>
<h1>Nome de usuario</h1>
<p>Uma descrição onde o usuario pode falar sobre seu trabalho ou deixar informações que ache importante</p>
    <x-links/>
    <x-icons/>
</body>
</html>