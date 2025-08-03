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
    
    $consulta_id = $_POST['consulta_id'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];

    
    $sql_update = "UPDATE consulta SET data = '$data', horario = '$horario' WHERE id = $consulta_id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<p style='color: white; font-size: 20px;'>Consulta atualizada com sucesso.</p>";
    } else {
        echo "<p style='color: white; font-size: 20px;'>Erro na atualização: " . $conn->error;
    }
}


if (isset($_GET['consulta_id'])) {
    $consulta_id = $_GET['consulta_id'];

    $sql = "SELECT * FROM consulta WHERE id = $consulta_id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $data = $row['data'];
        $horario = $row['horario'];
    } else {
        echo "Consulta não encontrada.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Editar Consulta</title>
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
        <h2>Editar Consulta</h2>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="hidden" name="consulta_id" value="<?php echo $consulta_id; ?>">

            <label for="data">Data:</label>
            <input type="date" id="data" name="data" value="<?php echo $data; ?>" required><br><br>

            <label for="horario">Horário:</label>
            <input type="time" id="horario" name="horario" value="<?php echo $horario; ?>" required><br><br>

            <input type="submit" value="Salvar Alterações">
        </form>

        <p><a id="voltar-pagina" href="perfil_admin.php">Voltar para a Página do Administrador</a></p>
    </div>
</body>
</html>
