<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_name = $_POST['user_name'];
    $password = $_POST['password'];


    $servername = "localhost";
    $username = "root";
    $password_db = "";
    $dbname = "projetophp";

    $conn = new mysqli($servername, $username, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Conexão falhou: " . $conn->connect_error);
    }

   
    $sql = "SELECT user_id, user_type FROM utilizadores WHERE user_name = '$user_name' AND password = '$password'";
    $result = $conn->query($sql);

    if (!$result) {
        die("Erro na consulta SQL: " . $conn->error);
    }

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['user_id']; 

        if ($row['user_type'] === 'utilizador') {
            header("Location: perfil_utilizador.php"); 
        } elseif ($row['user_type'] === 'administrador' && $user_name === 'joaomoreira' && $password === 'joaomoreira1234') {
            header("Location: perfil_admin.php"); 
        } else {
            $login_error = "Papel desconhecido.";
        }

        exit();
    } else {
        $login_error = "Nome de usuário ou senha incorretos.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Página de Login</title>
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


body {
font-family: 'Montserrat', sans-serif;
background-image: url(imagens/home.jpg);
background-size: cover;
background-repeat: no-repeat;
background-position: center;
position: relative;
}

h1 {
color: #30404A;
font-family: 'Oswald', sans-serif;  
font-size: 96px;
}

h4 {
color: #30404A;
font-family: 'Montserrat', sans-serif;
font-size: 32px;
}

.caixa1 {
background-color:rgba(68, 224, 230, 0.868);
}

.col-6{width:50%;}

h2 {
color: #ffffff;
font-family: 'Oswald', sans-serif;
}

h4 {
color: #30404A;
font-family: 'Montserrat', sans-serif;
font-size: 32px;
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


a#registo{
color: #3E4C59;
font-weight: bold;
}

.caixa1.row {
width:60%;
margin:auto;
margin-top: 5%;
border-radius:50px;
}

.col-6.area-welcome{
padding-left:2%;
padding-right:2%;

}

</style>
</head>
<body>
   
    <h2>Login</h2>
<?php
if (isset($login_error)) {
    echo '<p class="error-message">' . $login_error . '</p>';
}
?>
<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="user_name">Nome de Utilizador:</label>
    <input type="text" id="user_name" name="user_name" required><br><br>

    <label for="password">Senha:</label>
    <input type="password" id="password" name="password" required><br><br>

    <input type="submit" value="Entrar">
</form>


    <p>Não está registado? <a href="registo.html">Registe-se aqui</a></p>
</body>
</html>
