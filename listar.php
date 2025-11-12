<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bdregistro";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

echo "<h2>Lista de Users</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>Nome Completo</th>
            <th>Nome do Utilizador</th>
            <th>Password</th>
            <th>Morada</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Editar</th>
          </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["nomecompleto"]."</td>
                <td>".$row["username"]."</td>
                <td>".$row["password"]."</td>
                <td>".$row["morada"]."</td>
                <td>".$row["email"]."</td>
                <td>".$row["telefone"]."</td>
                <td><a href='altera_db_registros.php?Codigo=".$row["nomecompleto"]."'>Editar</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum cliente encontrado.";
}

$conn->close();
?>
