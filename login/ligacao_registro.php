<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projetophp";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}


$nome = $_POST['nome'];
$apelido = $_POST['apelido'];
$user_name = $_POST['user_name'];
$email = $_POST['email'];
$password = $_POST['password'];


$sql = "INSERT INTO utilizadores (nome, apelido, user_name, email, password, user_type) VALUES ('$nome', '$apelido', '$user_name', '$email', '$password', 'utilizador')";

if ($conn->query($sql) === TRUE) {
   
    header("Location: index.php");
    exit(); 
} else {
    if ($conn->errno === 1062) {
        echo "Erro: O endereço de e-mail já está em uso. Por favor, escolha outro.";
    } else {
        echo "Erro ao registar: " . $conn->error;
    }
}

$conn->close();
?>
