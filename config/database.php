<?php
// config/database.php

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'portfolio_db';

//  établir la connexion à la base de données
$conn = new mysqli($host, $user, $password, $dbname);

// vérifier la connexion
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}
?>