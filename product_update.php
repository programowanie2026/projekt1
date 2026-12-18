<?php
$id=$_POST["id"];
$name=$_POST["name"];
 $price=$_POST["price"];
 $category=$_POST["category"];
 $description=$_POST["description"];
//  $image=$_POST["image"];

if($_FILES['image']['name']!=""){
$file_name = $_FILES['image']['name'];
$file_tmp =$_FILES['image']['tmp_name'];

move_uploaded_file($file_tmp,"products/".$file_name);


$data = [
    'id'=> $id,
    'name' => $name,
    'price' => $price,
    'category' => $category,
    'description' => $description,
    'image' => $file_name,
];
 include("config/config.php");
$sql = "UPDATE products SET name=:name, price=:price, category=:category, description=:description, image=:image WHERE id=:id";
$stmt= $conn->prepare($sql);
$stmt->execute($data);

session_start();
$_SESSION["ok"]="sukces";
$_SESSION["success"]="produkt został zaktualizowany pomyślnie";
//przekierowanie na plik index.php
header("Location:products.php");
}else{
    $data = [
    'id'=> $id,
    'name' => $name,
    'price' => $price,
    'category' => $category,
    'description' => $description,
];
 include("config/config.php");
$sql = "UPDATE products SET name=:name, price=:price, category=:category, description=:description WHERE id=:id";
$stmt= $conn->prepare($sql);
$stmt->execute($data);

session_start();
$_SESSION["ok"]="sukces";
$_SESSION["success"]="produkt został  zaktualizowany pomyślnie";
//przekierowanie na plik index.php
header("Location:products.php");
}
?>