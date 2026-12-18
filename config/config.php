<?php
$server="localhost";
$user="root";
$password="";
$dbname="stanislaw";
try {
    $conn = new PDO("mysql:host=$server;dbname=$dbname", $user, $password);
} catch (PDOException $e) {
    // attempt to retry the connection after some timeout for example
}