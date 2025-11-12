<?php
$servername = "localhost";
$username = "root";  
$password = "";       
$dbname = "bdregistro";

// Criar ligação
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar ligação
if ($conn->connect_error) {
    die("Falha na ligação: " . $conn->connect_error);
}

// Receber dados do formulário
$nomecompleto = $_POST['nomecompleto'];
$username = $_POST['username'];
$email = $_POST['email'];
$morada = $_POST['morada'];

$telefone = $_POST['telefone'];
$password = $_POST['password'];

// Inserir dados na tabela
$sql = "INSERT INTO users (nomecompleto, username, email, morada, telefone, password) VALUES ('$nomecompleto', '$username', '$email', '$morada', '$telefone', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Registos inseridos com sucesso!";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>