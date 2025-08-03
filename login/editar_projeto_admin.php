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


if (!isset($_GET['id'])) {
    die("ID do projeto não especificado.");
}

$projeto_id = $_GET['id'];


$sql = "SELECT * FROM projetos WHERE projetoID = $projeto_id";
$result = $conn->query($sql);

if ($result && $result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $user_id = $row['user_id'];
    $data_projeto = $row['data_projeto'];
    $tecnologia = $row['tecnologia'];
    $status = $row['status'];
    $nome_projeto = $row['nome_projeto']; 
} else {
    die("Projeto não encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_projeto = $_POST['nome_projeto']; 
    $data_projeto = $_POST['data_projeto'];
    $tecnologia = $_POST['tecnologia'];
    $status = $_POST['status']; 

    $sql_update = "UPDATE projetos SET nome_projeto = '$nome_projeto', data_projeto = '$data_projeto', tecnologia = '$tecnologia', status = '$status' WHERE projetoID = $projeto_id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<p style='color: white; font-size: 20px;'>Projeto atualizado com sucesso.</p>";
    } else {
        echo "<p style='color: white; font-size: 20px;'>Erro ao atualizar projeto: " . $conn->error . "</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Editar Projeto</title>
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
        <h1>Editar Projeto</h1>
        <form method="POST" action="">
            <label for="user_id">ID do Utilizador:</label>
            <input type="text" id="user_id" name="user_id" value="<?php echo $user_id; ?>" readonly><br><br>

            <label for="nome_projeto">Nome do Projeto:</label>
            <input type="text" id="nome_projeto" name="nome_projeto" value="<?php echo $nome_projeto; ?>" required><br><br>

            <label for="data_projeto">Data do Projeto:</label>
            <input type="date" id="data_projeto" name="data_projeto" value="<?php echo $data_projeto; ?>" required><br><br>

            <label for="tecnologia">Tecnologia:</label>
            <input type="text" id="tecnologia" name="tecnologia" value="<?php echo $tecnologia; ?>" required><br><br>

            <label for="status">Status:</label>
                    <select id="status" name="status">
                        <option value="marcado">Marcado</option>
                        <option value="em_progresso">Em Progresso</option>
                        <option value="terminado">Terminado</option>
                    </select> required><br><br>

            <input type="submit" value="Atualizar Projeto">
        </form>
        <p><a id="voltar-pagina" href="perfil_admin.php">Voltar para o Perfil</a></p>
    </div>
</body>
</html>