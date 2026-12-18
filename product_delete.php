<?php
 include("config/config.php");
 $id=$_REQUEST["id"];

$data = [
    'id' => $id,
];

$sql = "DELETE FROM products WHERE id=:id";
$stmt= $conn->prepare($sql);
$stmt->execute($data);

session_start();
$_SESSION["ok"]="sukces";
$_SESSION["success"]="produkt został usunięty pomyślnie";
$_SESSION["class"]="bg-danger-subtle";
//przekierowanie na plik index.php
header("Location:products.php");
?>