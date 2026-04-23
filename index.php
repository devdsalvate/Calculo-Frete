<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">
    <title>Frete</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: 0;
        }

        body {
            font-family: "Open Sans", Arial, Helvetica, sans-serif;
            height: 100vh;
            background: linear-gradient(45deg, darkblue, blue, lightskyblue, lightskyblue, blue, darkblue);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            background-color: #119bf6;
            box-shadow: 22px 22px 15px #003d66;
            width: 450px;
            height: 500px;
            padding: 25px;
            gap: 8px;
            border-radius: 12px;
        }

        label {
            color: white;
            font-weight: bold;
        }

        form select {
            width: 400px;
            height: 60px;
            border-radius: 6px;
        }

        form input[type="text"],
        form input[type="number"] {
            width: 400px;
            padding-left: 8px;
            height: 50px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
        }

        form input[type="text"]::placeholder,
        form input[type="number"]::placeholder {
            font-size: 14px;
            color: #424580;
        }

        .btn {
            height: 100px;
            width: 400px;
            border: none;
            border-radius: 6px;
            background-color: blue;
            cursor: pointer;
            transition: 0.4s;
            font-size: 17px;
            color: white;
            font-weight: bold;
        }



        .btn:hover {
            transform: scale(1.04);
        }
    </style>
</head>

<body>
    <form action="processa.php" method="post">
        <input name="nome" type="text" placeholder="Nome do produto">
        <input name="valor" type="number" placeholder="Valor">
        <input name="peso" type="number" placeholder="Peso (kg)">
        <input name="distancia" type="number" placeholder="Distancia(KM)">
        <input name="tipo" type="text" list="pi" placeholder="Tipo do produto">
        <datalist id="pi">
            <option>Normal</option>
            <option>Frágil</option>
        </datalist>
        <input name="entrega" type="text" list="pa" placeholder="Tipo de entrega">
        <datalist id="pa">
            <option>Economica</option>
            <option>Normal</option>
            <option>Expressa</option>
            <option>Retirada</option>
        </datalist>
       <button class="btn" type="submit">Enviar</button>
    </form>

</body>

</html>