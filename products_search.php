 <?php
    session_start();
    $title="sklep dla miliarderów";
?>

<!doctype html>
<html lang="en">
  <head>
 <?php
    include("includes/head.php");
 ?>
</head>
  <body>
    <header>
        <?php
            include("includes/nav.php");
        ?>
    </header>
    <main class="container">
        <div class="row my-4">
            <div class="col-2">
                <a href="product_create.php" class="btn btn-primary">dodaj produkt</a>
            </div>
            <div class="col-10 ">
                <form action="products_search.php" method="post">
                    <div class="row">
                        <div class="col-10">
                            <input type="search" class="form-control" placeholder="szukaj produkt" name="search">
                        </div>
                        <div class="col-2">
                            <input type="submit" value="szukaj" class="btn btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <table>
            <tr>
                <th>lp</th>
                <th>nazwa</th>
                <th>cena</th>
                <th>obrazek</th>
                <th>akcje</th>
            </tr>
            <?php
                include("config/config.php");
                $counter=1;
                $search=$_POST["search"];
                $stmt = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%'");
                $result_counter=$stmt->rowCount();

                if($result_counter >0){
                    while ($row = $stmt->fetch()) {
                        $id=$row['id'];
                        $name=$row['name'];
                        echo "<tr>";
                        echo "<td>".$counter."</td>";
                        echo "<td>".$row['name']."</td>";
                        echo "<td>".$row['price']." zł</td>";
                        $image=$row['image'];
                        echo "<td><img src='products/$image'></td>";
                        echo "<td><a href='product_edit.php?id=$id' class='btn btn-success'>edytuj</a></td>";
                            echo "<td><button class='btn btn-danger btn-del' type='button' data-name='$name' data-id='$id' data-bookmark='produkt' data-url='product_delete.php'>usun</button></td>";
                        echo "</tr>";
                        $counter++;
                  }
                }
                else{
                    echo "<tr><td colspan='6'>brak wyniku wyszukiwania</td></tr>";
                }
            ?>
        </table>
    </main>
    <?php
        include("includes/confirmation-container.php");
    ?>
    <script src="js/confirmation.js?v=<?php echo time();?>"></script>
 <script src="js/delete-record.js?v=<?php echo time();?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>