<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password_db = "";
$dbname = "projetophp"; 

$conn = new mysqli($servername, $username, $password_db, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$sql_users = "SELECT user_id, nome FROM utilizadores";
$result_users = $conn->query($sql_users);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $user_id = $_POST['user_id'];
    $nome_projeto = $_POST['nome_projeto'];
    $data_projeto = $_POST['data_projeto'];
    $tecnologia = $_POST['tecnologia'];
    $status = $_POST['status']; 

   
    $sql_insert_projeto = "INSERT INTO projetos (user_id, nome_projeto, data_projeto, tecnologia, status) VALUES ('$user_id', '$nome_projeto', '$data_projeto', '$tecnologia', '$status')";

    if ($conn->query($sql_insert_projeto) === TRUE) {
        echo "<p style='color: white; font-size: 20px;'>Projeto registrado com sucesso.</p>";
    } else {
        echo "<p style='color: white; font-size: 20px;'>Erro ao registrar projeto: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Adicionar Projeto</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat&family=Oswald&display=swap');

    * {
      box-sizing: border-box;
      }

    [class*="col-"] {
      float: left;
      
    }  
    
    .row::after {
      content: "";
      clear: both;
      display: table;
    } 
    
    .row>* {
    padding-right: 0;
    padding-left: 0;
}

html,body {
    height: 100%;
    
}


body {
    font-family: 'Montserrat', sans-serif;
    background-image: url(imagens/home.jpg);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    position: relative;
    
    
}

.caixa1 {
    background-color: rgba(68, 224, 230, 0.868);
    padding: 20px; 
}

.col-6{width:50%;}

h2 {
    color: #30404A;
    font-family: 'Oswald', sans-serif;  
    font-size: 35px;
}

.error-message {
    color: #ACD7F2;
    font-size: 24px;
    margin-top: 25px;
}

label {
    color: #ffffff;
    font-size:14px;
}

input[type="text"], input[type="password"] {
    width: 100%; 
    padding: 12px; 
    margin: 10px 0; 
    border: 1px solid #ccc; 
    border-radius: 5px; 
    transition: border-color 0.3s, box-shadow 0.3s;
}

input[type="text"]:hover, input[type="password"]:hover {
    border-color: #007bff; 
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

button, input[type="submit"] {
    background-color: #007bff; 
    color: white; 
    border: none;
    padding: 12px 20px; 
    border-radius: 5px; 
    cursor: pointer; 
    transition: background-color 0.3s, transform 0.2s; 
}


button:hover, input[type="submit"]:hover {
    background-color: #0056b3; 
    transform: scale(1.05); 
}

#conta {
  color: #3E4C59;
margin-top: 25px;}

form {
  margin: auto;
}


#voltar-pagina {
    display: inline-block; 
    background-color: #007bff; 
    color: white; 
    padding: 12px 20px; 
    border-radius: 5px; 
    margin-top: 20px;
    text-decoration: none; 
    transition: background-color 0.3s, transform 0.2s; 
    float: right; 
}

#voltar-pagina:hover {
    background-color: #0056b3; 
    transform: scale(1.05); 
}

.caixa1.row {
  width:50%;
  margin:auto;
  margin-top: 5%;
  border-radius:50px;
}


</style>
</head>
<body>
    <div class="caixa1 row">
        <h1>Adicionar Novo Projeto</h1>
        <form method="POST" action="">
            <label for="user_id">ID do Utilizador:</label>
            <select id="user_id" name="user_id" required>
                <option value="">Selecione um utilizador</option>
                <?php
                
                if ($result_users->num_rows > 0) {
                    while ($row = $result_users->fetch_assoc()) {
                        echo "<option value='" . $row['user_id'] . "'>" . $row['nome'] . " (ID: " . $row['user_id'] . ")</option>";
                    }
                } else {
                    echo "<option value=''>Nenhum utilizador encontrado</option>";
                }
                ?>
            </select><br><br>

            <label for="nome_projeto">Nome do Projeto:</label>
            <input type="text" id="nome_projeto" name="nome_projeto" required><br><br>

            <label for="data_projeto">Data do Projeto:</label>
            <input type="date" id="data_projeto" name="data_projeto" required><br><br>

            <label for="tecnologia">Tecnologia:</label>
            <input type="text" id="tecnologia" name="tecnologia" required><br><br>

            <label for="status">Status:</label>
            <select id="status" name="status" required>
                <option value="Marcado">Marcado</option>
                <option value="Em progresso">em progresso</option>
                <option value="Terminado">Terminado</option>
            </select><br><br>

            <input type="submit" value="Adicionar Projeto">
        </form>
        <p><a id="voltar-pagina" href="perfil_admin.php">Voltar para o Perfil</a></p>
    </div>
</body>
</html>