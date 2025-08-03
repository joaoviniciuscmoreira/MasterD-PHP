<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); 
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password_db = "";
    $dbname = "projetophp";

    $conn = new mysqli($servername, $username, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

    $user_id = $_POST['user_id'];  
    $data_projeto = $_POST['data_projeto'];
    $tecnologia = $_POST['tecnologia'];
    $status = $_POST['status']; 

    $sql_insert_projeto = "INSERT INTO projetos (user_id, data_projeto, tecnologia, status) VALUES ('$user_id', '$data_projeto', '$tecnologia', '$status')";

    if ($conn->query($sql_insert_projeto) === TRUE) {
        echo "<p>Projeto registrado com sucesso.</p>";
    } else {
        echo "Erro ao registrar projeto: " . $conn->error;
    }
}

$servername = "localhost";
$username = "root";
$password_db = "";
$dbname = "projetophp";

$conn = new mysqli($servername, $username, $password_db, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$sql_projetos = "SELECT * FROM projetos";
$result_projetos = $conn->query($sql_projetos);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Página do Administrador</title>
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
            position: relative;
            color: black; 
        }

        h1 {
            font-family: 'Oswald', sans-serif;  
            font-size: 60px;
            text-align: center;
            color: rgba(68, 224, 230, 0.868);
        }

        h3 {
            color: rgb(65, 65, 66);
            font-size: 32px;
            margin-top: 20px;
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

<h1 id="perfil-h1">Perfil do Administrador</h1>

<div class="caixa1 row">
    <?php
    
    $sql_users = "SELECT * FROM utilizadores";
    $result_users = $conn->query($sql_users);

    if ($result_users->num_rows > 0) {
        echo "<h3>Informações de Todos os Utilizadores:</h3>";
        echo "<table>";
        echo "<tr><th>ID</th><th>Nome</th><th>Apelido</th><th>Nome de Utilizador</th><th>E-mail</th><th>Ações</th></tr>";

        while ($row = $result_users->fetch_assoc()) {
            $user_id = $row['user_id'];
            $nome = $row['nome'];
            $apelido = $row['apelido'];
            $user_name = $row['user_name'];
            $email = $row['email'];

            echo "<tr><td>$user_id</td><td>$nome</td><td>$apelido</td><td>$user_name</td><td>$email</td>";
            echo "<td><a href='editar_perfil_admin.php?user_id=$user_id'>Editar</a> | <a href='excluir_perfil_admin.php?user_id=$user_id'>Excluir</a></td></tr>";
        }

        echo "</table>";
        echo "<a href='adicionar_perfil_admin.php' class='botao-adicionar'>Adicionar Utilizador</a>"; 
    } else {
        echo "<p>Nenhum usuário encontrado.</p>";
    }

    
    echo "<h3>Consultas Marcadas:</h3>";
    $sql_consulta = "SELECT * FROM consulta";
    $result_consulta = $conn->query($sql_consulta);

    echo "<table>";
    echo "<tr><th>ID</th><th>ID do Utilizador</th><th>Data</th><th>Horário</th><th>Ações</th></tr>";

    if ($result_consulta->num_rows > 0) {
        while ($row = $result_consulta->fetch_assoc()) {
            $consulta_id = $row['id'];
            $user_id = $row['user_id'];
            $data = $row['data'];
            $horario = $row['horario'];

            echo "<tr><td>$consulta_id</td><td>$user_id</td><td>$data</td><td>$horario</td>";
            echo "<td><a href='editar_consulta_admin.php?consulta_id=$consulta_id'>Editar</a> | <a href='excluir_consulta_admin.php?consulta_id=$consulta_id'>Excluir</a></td></tr>";
        }
    } else {
        echo "<tr><td colspan='5'>Nenhuma consulta encontrada.</td></tr>";
    }
    echo "</table>";
    echo "<a href='adicionar_consultas_admin.php' class='botao-adicionar'>Adicionar Consulta</a>"; 

  
    echo "<h3>Projetos Registrados:</h3>";
    echo "<table>";
    echo "<thead><tr><th>ID do Utilizador</th><th>Nome do Projeto</th><th>Data de Registro</th><th>Tecnologia</th><th>Status</th><th>Ações</th></tr></thead>";
    echo "<tbody>";

    if ($result_projetos->num_rows > 0) {
        while($row = $result_projetos->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['user_id'] . "</td>";
            echo "<td>" . $row['nome_projeto'] . "</td>";
            echo "<td>" . $row['data_projeto'] . "</td>";
            echo "<td>" . $row['tecnologia'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td><a href='editar_projeto_admin.php?id=" . $row['projetoID'] . "'>Editar</a> | ";
            echo "<a href='excluir_projeto_admin.php?id=" . $row['projetoID'] . "'>Excluir</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>Nenhum projeto registrado.</td></tr>";
    }
    echo "</tbody></table>";
    echo "<a href='adicionar_projeto_admin.php' class='botao-adicionar'>Adicionar Projeto</a>"; 

    echo "<a href='index.php' id='botaoSair'>Logout</a>";
    ?>
</div>

<?php
$conn->close();
?>

</body>
</html>