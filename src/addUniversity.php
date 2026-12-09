<?php
session_start();
include("connection.php");

// https://www.geeksforgeeks.org/php/how-to-parse-a-json-file-in-php/
$json = file_get_contents('UK0002.json');

if ($json === false) {
    die('Error reading the JSON file');
}

$json_data = json_decode($json);

// https://dev.to/webdeasy/json-in-javascript-and-php-read-get-send-convert-basics-1cf6
$name = $json_data->pages->About->name;
$description = $json_data->pages->About->about;

$sql = "INSERT INTO University (UniName, UniDescription, UkRank)
VALUES ('$name', '$description', 200)";

$conn->query($sql);

$conn->close();
?>
