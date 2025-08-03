<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$servername = "localhost";
$username = "root";
$password_db = "";
$dbname = "projetophp"; 

$conn = new mysqli($servername, $username, $password_db, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$sql = "SELECT nome, apelido, user_name, email FROM utilizadores WHERE user_id = $user_id";
$result = $conn->query($sql);

if (!$result) {
    die("Erro na consulta SQL: " . $conn->error);
}

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $nome = $row['nome'];
    $apelido = $row['apelido'];
    $user_name = $row['user_name'];
    $email = $row['email'];
} else {
    echo "Perfil de usuário não encontrado.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nome_projeto'])) {
    $nome_projeto = $_POST['nome_projeto'];
    $data_projeto = $_POST['data_projeto'];
    $tecnologia = $_POST['tecnologia'];
    $status = $_POST['status'];
    
    $sql_insert = "INSERT INTO projetos (user_id, nome_projeto, data_projeto, tecnologia, status) VALUES ('$user_id', '$nome_projeto', '$data_projeto', '$tecnologia', '$status')";
    
    if ($conn->query($sql_insert) === TRUE) {
        echo "<p class='mensagem-sucesso'>Projeto registrado com sucesso!</p>";
    } else {
        echo "<p class='mensagem-erro'>Erro ao registrar projeto: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Perfil do Utilizador</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat&family=Oswald&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-image: url(imagens/home.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            color: black; 
            margin: 0; 
            padding: 20px; 
        }

        h1 {
            font-family: 'Oswald', sans-serif;  
            font-size: 60px;
            text-align: center;
            color: rgba(68, 224, 230, 0.868);
            margin-bottom: 10px; 
        }

        h3 {
            color: rgb(65, 65, 66);
            font-size: 32px;
            margin-top: 20px;
            margin-bottom: 10px; 
        }

        .caixa1 {
            background-color: rgba(68, 224, 230, 0.868);
            padding: 20px;
            border-radius: 10px;
            margin: 20px auto;
            width: 80%; 
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px; 
            margin-bottom: 20px; 
        }

        th, td {
            border: 1px solid rgb(65, 65, 66);
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: rgb(65, 65, 66);
            color: white;
        }

        a {
        color: black;
        text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
            color: #0056b3; 
        }

        a#registo, .meu-botao-submit {
            background-color: rgb(65, 65, 66); 
            color: white; 
            padding: 10px 20px; 
            border: none;
            border-radius: 5px; 
            cursor: pointer; 
            text-align: center; 
            text-decoration: none; 
            display: inline-block; 
            margin-top: 20px; 
            transition: background-color 0.3s, transform 0.2s;
        }

        .mensagem-sucesso {
            color: green; 
            font-size: 18px; 
            background-color: rgba(0, 255, 0, 0.1); 
            padding: 10px; 
            border-radius: 5px; 
            margin: 20px 0; 
        }

        .mensagem-erro {
            color: red; 
            font-size: 18px; 
            background-color: rgba(255, 0, 0, 0.1); 
            padding: 10px; 
            border-radius: 5px; 
            margin: 20px 0; 
        }

        #botaoSair {
            background-color: rgb(65, 65, 66);
            border: none;
            border-radius: 10px;
            color: white;
            padding: 10px 20px;
            margin-top: 20px;
            display: block;
            text-align: center;
            width: 100px; 
            margin-left: auto;
            margin-right: auto; 
            transition: background-color 0.3s; 
        }

        #botaoSair:hover {
            background-color: #007bff; 
        }

        .botao-adicionar {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            display: inline-block;
            margin: 20px 0; 
        }

        .botao-adicionar:hover {
            background-color: #0056b3; 
        }
    </style>
</head>
<body>

    <h1 id="perfil-h1">Perfil do Utilizador</h1>
    <h4 id="perfil-h4">Olá <?php echo $nome; ?>!</h4>

    <div class="caixa1 row">
        <div class="col-6 area-welcome">
            <h3>Os teus dados:</h3>
            <table class="user-table">
                <tr>
                    <th>Nome</th>
                    <th>Apelido</th>
                    <th>User name</th>
                    <th>Email</th>
                </tr>
                <tr>
                    <td><?php echo $nome; ?></td>
                    <td><?php echo $apelido; ?></td>
                    <td><?php echo $user_name; ?></td>
                    <td><?php echo $email; ?></td>
                </tr>
            </table>

            <p id="conta" style="text-align:right;">
                <a id="registo" href="editar_perfil.php">Editar dados do utilizador</a>
            </p>

            <h3>Marcar Consulta:</h3>
            <form method="POST" action="marcar_consulta.php">
                <label for="data">Data da Consulta:</label>
                <input type="date" id="data" name="data" required><br><br>

                <label for="horario">Hora da Consulta:</label>
                <input type="time" id="horario" name="horario" required><br><br>

                <input type="submit" value="Marcar Consulta" class="meu-botao-submit"> 
            </form>

            <h3>Consultas Agendadas</h3>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Hora</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT id, data, horario FROM consulta WHERE user_id = '$user_id'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $consulta_id = $row['id'];
                            $data = $row['data'];
                            $horario = $row['horario'];
                            
                            echo "<tr>";
                            echo "<td>$data</td>";
                            echo "<td>$horario</td>";
                            echo "<td>";
                            echo "<a href='editar_consulta.php?id=$consulta_id'>Editar</a> | ";
                            echo "<a href='excluir_consulta.php?id=$consulta_id'>Excluir</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>Nenhuma consulta agendada.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h3>Registrar Novo Projeto:</h3>
            <form method="POST" action="registar_projetos.php">
                <label for="nome_projeto">Nome do Projeto:</label>
                <input type="text" id="nome_projeto" name="nome_projeto" required><br><br>
                
                <label for="data_projeto">Data de Criação:</label>
                <input type="date" id="data_projeto" name="data_projeto" required><br><br>

                <label for="tecnologia">Tecnologia Associada:</label>
                <input type="text" id="tecnologia" name="tecnologia" required><br><br>

                <label for="status">Status:</label>
                <select id="status" name="status">
                    <option value="marcado">Marcado</option>
                    <option value="em_progresso">Em Progresso</option>
                    <option value="terminado">Terminado</option>
                </select><br><br>

                <input type="submit" value="Registrar Projeto" class="meu-botao-submit">
            </form>

            <h3>Projetos Registrados:</h3>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Data</th>
                        <th>Tecnologia</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT projetoID, nome_projeto, data_projeto, tecnologia, status FROM projetos WHERE user_id = '$user_id'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $projeto_id = $row['projetoID'];
                            $nome_projeto = $row['nome_projeto'];
                            $data_projeto = $row['data_projeto'];
                            $tecnologia = $row['tecnologia'];
                            $status = $row['status'];

                            echo "<tr>";
                            echo "<td>$nome_projeto</td>";
                            echo "<td>$data_projeto</td>";
                            echo "<td>$tecnologia</td>";
                            echo "<td>$status</td>";
                            echo "<td>";
                            echo "<a href='editar_projeto.php?id=$projeto_id'>Editar</a> | ";
                            echo "<a href='excluir_projeto.php?id=$projeto_id'>Excluir</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Nenhum projeto registrado.</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>

            <a href="index.php" id="botaoSair">Logout</a>
        </div>
    </div>
</body>
</html>