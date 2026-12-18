<?php
include("config/config.php");
$name=$_POST["name"];
$icon=$_POST["icon"];
$id=$_POST["id"];

$data = [
    'name' => $name,
    'icon' => $icon,
    'id' => $id,
];
$sql = "UPDATE categories SET name=:name, icon=:icon WHERE id=:id";
$stmt= $conn->prepare($sql);
$stmt->execute($data);

session_start();
$_SESSION["ok"]="sukces";
$_SESSION["success"]="kategoria została zaktualizowana pomyślnie";
$_SESSION["class"]="bg-success";
//przekierowanie na plik index.php
header("Location:category_edit.php?id=$id");

?>