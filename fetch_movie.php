<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "movie_db";

$conn = new mysqli($servername, $username, $password);

//  connection check garna sql ko
if ($conn->connect_error) {
    die(json_encode(["Response" => "False", "Error" => "DB Connection failed"]));
}

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$tableSql = "CREATE TABLE IF NOT EXISTS searches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    year VARCHAR(50),
    poster TEXT,
    search_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($tableSql);

$movieName = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : "";

if (empty($movieName)) {
    echo json_encode(["Response" => "False", "Error" => "No movie name provided"]);
    exit;
}

$apiKey = "cad054ad"; 
$movieEncoded = urlencode($movieName);
$url = "https://www.omdbapi.com/?apikey=$apiKey&t=$movieEncoded";

$response = file_get_contents($url);
$data = json_decode($response, true);

// data valid xa ki xaina and response lai check garna ani sql injection pani xa
if (isset($data['Response']) && $data['Response'] === "True") {
    $title = $conn->real_escape_string($data['Title']);
    $year = $conn->real_escape_string($data['Year']);
    $poster = $conn->real_escape_string($data['Poster']);

    $insertSql = "INSERT INTO searches (title, year, poster) VALUES ('$title', '$year', '$poster')";
    $conn->query($insertSql);
}

echo $response; 
$conn->close();
?>