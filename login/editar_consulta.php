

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

    <?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); 
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    if (!isset($_GET['id'])) {
        die("ID de consulta não especificado.");
    }
    $id_consulta = $_GET['id'];
} else {
    $id_consulta = $_POST['id'];
}

$servername = "localhost";
$username = "root";
$password_db = "";
$dbname = "projetophp";

$conn = new mysqli($servername, $username, $password_db, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM consulta WHERE id = $id_consulta AND user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $data = $row['data'];
    $horario = $row['horario'];

    
    $data_hora_consulta = new DateTime($data . ' ' . $horario);
    $data_hora_atual = new DateTime();
    $intervalo = $data_hora_atual->diff($data_hora_consulta);

   
    if ($intervalo->days > 3 || ($intervalo->days == 3 && $intervalo->h >= 0)) {
       
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nova_data = $_POST['data'];
            $novo_horario = $_POST['horario'];

            $sql = "UPDATE consulta SET data = '$nova_data', horario = '$novo_horario' WHERE id = $id_consulta AND user_id = '$user_id'";

            if ($conn->query($sql) === TRUE) {
                echo "Consulta atualizada com sucesso.";
            } else {
                echo "Erro ao atualizar a consulta: " . $conn->error;
            }
        }
    } else {
       
        echo "<p>ID da Consulta: $id_consulta</p>";
        echo "<p style='color: red;'>Não é possível editar esta consulta, pois faltam menos de 72 horas.</p>";
        echo "<p><a href='perfil_utilizador.php' id='voltar-pagina'>Voltar para o Perfil</a></p>";
        exit(); 
    }
} else {
    echo "Consulta não encontrada ou não pertence a este usuário.";
    exit();
}

$conn->close();
?>

    <?php if ($intervalo->days > 3 || ($intervalo->days == 3 && $intervalo->h >= 0)): ?>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="data">Nova Data da Consulta:</label>
            <input type="date" id="data" name="data" value="<?php echo $data; ?>" required><br><br>

            <label for="horario">Novo Horário da Consulta:</label>
            <input type="time" id="horario" name="horario" value="<?php echo $horario; ?>" required><br><br>
            <input type="hidden" name="id" value="<?php echo $id_consulta; ?>">
            <input type="submit" value="Salvar Alterações">
        </form>
    <?php endif; ?>

    <p><a id="voltar-pagina" href="perfil_utilizador.php">Voltar para o Perfil</a></p>
</div>
</body>
</html>