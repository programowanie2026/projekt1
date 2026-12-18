<?php
include("config/config.php");
$name=$_POST["name"];
$icon=$_POST["icon"];

$data = [
    'name' => $name,
    'icon' => $icon,
];
$sql = "INSERT INTO categories (name, icon) VALUES (:name, :icon)";
$stmt= $conn->prepare($sql);
$stmt->execute($data);

session_start();
$_SESSION["ok"]="sukces";
$_SESSION["success"]="kategoria została dodana pomyślnie";
$_SESSION["class"]="bg-success";
//przekierowanie na plik index.php
header("Location:categories.php");

?>