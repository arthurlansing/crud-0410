<?php
$host = "localhost";
$porta = "5432";
$database = "0410_crud";
$usuario = "postgres";
$senha = "postgres";

$dsn = "pgsql:host=$host;port=$porta;dbname=$database";
$conexao = new PDO($dsn, $usuario, $senha);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $tela = $_POST['tela'];
    $preco = $_POST['preco'];

    $sql = "INSERT INTO celulares(marca, modelo, tela, preco) VALUES(?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$marca, $modelo, $tela, $preco]);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de celulares</title>
    <style>
        h1 {
            margin: 0px;
            padding: 0px;
        }

        header {
            display: flex;
            margin: 0px;
            padding: 0px;
        }

        body {
            background-image: url(https://blog.trocafone.com/wp-content/uploads/2024/07/Capa_Blog-Post_Op3-1200x640.jpg);
            align-items: center;
            justify-content: center;
            margin: 0px;
            padding: 0px;
        }

        .bloco {
            background-color: white;
            width: 30vw;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin-left: 8%;
            text-align: center;
        }

        .voltar {
            font-size: 16px;
            color: gray;
            text-decoration: none;
        }

        input {
            border-radius: 20px;
            height: 20px;
            border: 3px black solid;
        }
    </style>
</head>
<header>


</header>

<body>

    <div class="bloco">
        <a href="index.html" class="voltar">ᐊ Voltar</a>
        <h1>Cadastro de celulares</h1>
        <form method="POST">

            <label>Marca</label><br>
            <input type="text" name="marca"></input><br>
            <label>Modelo</label><br>
            <input type="text" name="modelo"></input><br>
            <label>Tela (in)</label><br>
            <input type="number" name="tela"></input><br>
            <label>Preço</label><br>
            <input type="number" name="preco"></input><br><br>
            <input type="submit"></input><br><br>
        </form>
    </div>
</body>

</html>