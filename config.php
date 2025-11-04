<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "odchudzanie";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Błąd połączenia: " . $conn->connect_error);
}
echo "✅ Połączono z bazą danych '$dbname'!<br>";

$sql = "SHOW TABLES";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "📋 Tabele w bazie danych:<br>";
    while($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "Brak tabel w bazie.";
}

$conn->close();
?>
