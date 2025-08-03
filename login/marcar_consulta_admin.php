<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Marcar Consulta</title>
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
        <?php
        session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php"); 
            exit();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $utilizadorID = $_POST['utilizadorID'];
            $data = $_POST['data'];
            $horario = $_POST['horario'];

        
            $servername = "localhost";
            $username = "root";
            $password_db = "";
            $dbname = "projetophp";

            $conn = new mysqli($servername, $username, $password_db, $dbname);

            if ($conn->connect_error) {
                die("Conexão falhou: " . $conn->connect_error);
            }

        
            $user_id = $_SESSION['user_id'];
            $sql = "INSERT INTO consulta (user_id, data, horario) VALUES ('$utilizadorID', '$data', '$horario')";

            if ($conn->query($sql) === TRUE) {
                echo "Consulta marcada com sucesso.";
            } else {
                echo "Erro ao marcar a consulta: " . $conn->error;
            }

            $conn->close();
        }
        ?>

        <p><a id="voltar-pagina" href="perfil_admin.php">Voltar para o Perfil</a></p>
    </div>
</body>
</html>
