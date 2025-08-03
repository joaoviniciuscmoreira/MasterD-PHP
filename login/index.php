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
        $login_error = "<p style='color: red; font-size: 18px;'>Oops!!O nome de utilizador ou senha incorretos. Tente novamente ! </p>";
    }

    $conn->close();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title>Sistema de login e registo de utilizadores</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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
  <body class="p-3 m-0 border-0 bd-example m-0 border-0">

  <div class="caixa1 row">


  <div class="col-3">

  
</div>

<div class="col-6 area-welcome">

  <h1 style="margin-top: 20%">WELCOME</h1>

  <h4>Sign in to continue</h4>

      <?php
      if (isset($login_error)) {
          echo '<p class="error-message">' . $login_error . '</p>';
      }
      ?>

      <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
      
      <div class="mb-3">
        <input type="text" class="user-name" id="user-name" name="user_name" required aria-describedby="emailHelp" placeholder="Username">
      </div>
      <div class="mb-3">
        <input type="password" class="password" id="password" name="password" required placeholder="Password">
      </div>

      <button type="submit" class="btn btn-primary meu-botao">Sign in</button>

      <p id="conta">Ainda não tem uma conta? <a id="registo" href="registo.html" style="font-weight:bold">Register</a></p>

      <p id="conta" style="text-align:right;margin-top:20%"><a id="registo" href="home/index.html">Continue without login 
      <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 256 512">
      <path d="M246.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-128-128c-9.2-9.2-22.9-11.9-34.9-6.9s-19.8 16.6-19.8 29.6l0 256c0 12.9 7.8 24.6 19.8 29.6s25.7 2.2 34.9-6.9l128-128z"/>
      </svg></a></p>


    </form>
    </div>

</div>
  </body>
</html>