<?php
$servername = "localhost";
$username = "root";
$password = "";      

// Criar ligação
$conn = new mysqli($servername, $username, $password);

// Verificar ligação
if ($conn->connect_error) {
    die("Falha na ligação: " . $conn->connect_error);
}

// Criar base de dados
$sql = "CREATE DATABASE bdregistro";
if ($conn->query($sql) === TRUE) {
    echo "Base de dados criada com sucesso!";
} else {
    echo "Erro ao criar base de dados: " . $conn->error;
}

$conn->close();
?>