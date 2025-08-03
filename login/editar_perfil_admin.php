<?php
session_start();


$servername = "localhost";
$username = "root";
$password_db = "";
$dbname = "projetophp";

$conn = new mysqli($servername, $username, $password_db, $dbname);


if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $user_id = $_POST['user_id'];
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $user_name = $_POST['user_name'];
    $email = $_POST['email'];

    
    $sql_update = "UPDATE utilizadores SET nome = '$nome', apelido = '$apelido', user_name = '$user_name', email = '$email' WHERE user_id = $user_id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<p style='color: white; font-size: 20px;'>Dados do usuário atualizados com sucesso!</p>";
    } else {
        echo "<p style='color: white; font-size: 20px;'>Erro na atualização: " . $conn->error . "</p>";
    }
}


if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    $sql = "SELECT * FROM utilizadores WHERE user_id = $user_id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $nome = $row['nome'];
        $apelido = $row['apelido'];
        $user_name = $row['user_name'];
        $email = $row['email'];
    } else {
        echo "Usuário não encontrado.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Editar Perfil do Usuário</title>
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
<body >

<div class="caixa1 row">
      
      

    <h2>Editar Perfil do Usuário</h2>
    
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?php echo $nome; ?>" required><br><br>
    
        <label for="apelido">Apelido:</label>
        <input type="text" id="apelido" name="apelido" value="<?php echo $apelido; ?>" required><br><br>
    
        <label for="user_name">Nome de Utilizador:</label>
        <input type="text" id="user_name" name="user_name" value="<?php echo $user_name; ?>" required><br><br>
    
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" required><br><br>
    
        <input type="submit" value="Salvar Alterações">
    </form>
    
    <p style="text-align: right;"><a id="voltar-pagina" href="perfil_admin.php">Voltar a página anterior</a></p>
    
</div>
</body>
</html>
