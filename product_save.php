<?php
$name=$_POST["name"];
 $price=$_POST["price"];
 $category=$_POST["category"];
 $description=$_POST["description"];
//  $image=$_POST["image"];


$file_name = $_FILES['image']['name'];
$file_tmp =$_FILES['image']['tmp_name'];

move_uploaded_file($file_tmp,"products/".$file_name);


$data = [
    'name' => $name,
    'price' => $price,
    'category' => $category,
    'description' => $description,
    'image' => $file_name,
];
 include("config/config.php");
$sql = "INSERT INTO products (name, price, category, description, image) VALUES (:name, :price, :category, :description, :image)";
$stmt= $conn->prepare($sql);
$stmt->execute($data);

session_start();
$_SESSION["ok"]="sukces";
$_SESSION["success"]="produkt został dodany pomyślnie";
//przekierowanie na plik index.php
header("Location:products.php");
?>