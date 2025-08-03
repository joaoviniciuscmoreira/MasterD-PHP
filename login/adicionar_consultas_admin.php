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


$sql_users = "SELECT user_id, nome FROM utilizadores";
$result_users = $conn->query($sql_users);

$conn->close();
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
<body class="p-3 m-0 border-0 bd-example m-0 border-0">

    <div class="caixa1 row">
        <div class="col-6 area-welcome">
        <h3>Marcar Nova Consulta:</h3>
            <form method="POST" action="marcar_consulta_admin.php">
            <label for="utilizadorID">Escolha um usuário:</label>
                <select id="utilizadorID" name="utilizadorID" required>
                    <option value="">Selecione um usuário</option>
                    <?php
                    if ($result_users->num_rows > 0) {
                        while ($user_row = $result_users->fetch_assoc()) {
                            echo "<option value='" . $user_row['user_id'] . "'>" . $user_row['nome'] . " (ID: " . $user_row['user_id'] . ")</option>";
                        }
                    } else {
                        echo "<option value=''>Nenhum usuário encontrado</option>";
                    }
                    ?>
                </select>
                <br><br>
                <label for="data">Data da nova Consulta:</label>
                <input type="date" id="data" name="data" required><br><br>

                <label for="horario">Hora da nova Consulta:</label>
                <input type="time" id="horario" name="horario" required><br><br>

                <input type="submit" value="Marcar Consulta" class="meu-botao-submit"> 
            </form>

        
        </div>
    </div>
</body>
</html>