 <?php
    session_start();
    $title="kategorie";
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
        <h1 class="text-center">kategorie</h1>
        <div class="row my-4">
            <div class="col-2">
                <a href="category_create.php" class="btn btn-primary">dodaj kategorie</a>
            </div>
            <div class="col-10 ">
                <form action="">
                    <div class="row">
                        <div class="col-10">
                            <input type="text" class="form-control" placeholder="szukaj produkt">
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
                <th>ikona</th>
                <th colspan="2">akcje</th>
            </tr>
            <?php
                include("config/config.php");
                $counter=1;
                $stmt = $conn->query("SELECT * FROM categories");
                while ($row = $stmt->fetch()) {
                    $id=$row['id'];
                    $name=$row['name'];
                    echo "<tr>";
                     echo "<td>".$counter."</td>";
                    echo "<td>".$row['name']."</td>";
                    $icon=$row["icon"];
                    echo "<td><i class='$icon icon'></i></td>";
                      echo "<td><a href='category_edit.php?id=$id' class='btn btn-success'>edytuj</a></td>";
                        echo "<td><button class='btn btn-danger btn-del' type='button' data-name='$name' data-id='$id' data-bookmark='kategorie' data-url='category_delete.php'>usun</button></td>";
                    echo "</tr>";
                    $counter++;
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