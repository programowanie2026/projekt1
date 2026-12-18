<?php
    $title="edycja produktu";

    $id=$_REQUEST["id"];
     include("config/config.php");
     $stmt = $conn->query("SELECT * FROM products WHERE id='$id'");
     while ($row = $stmt->fetch()) {
        $name=$row["name"];
        $price=$row["price"];
        $category=$row["category"];
        $description=$row["description"];
        $image=$row["image"];
        }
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
     <h1 class="text-center"><?php echo $title; ?></h1>
     <div class="col-12">
        <form method="post" action="product_update.php" enctype="multipart/form-data">
            <input type="hidden" value="<?php echo $id; ?>" name="id">
            <div class="form-group">
                <label for="name">nazwa produktu</label>
                <input type="text" class="form-control" id="name" placeholder="Podaj nazwe produktu" name="name" value="<?php echo $name; ?>" required>
            </div>
             <div class="form-group">
                <label for="price">cena produktu</label>
                <input type="number" class="form-control" id="price" placeholder="Podaj cene produktu" name="price" min="0" value="<?php echo $price; ?>" required>
            </div>
             <div class="form-group">
                <label for="category">kategoria produktu</label>
                <select class="select form-control" name="category" id="category" required>
                   <?php
                        $stmt = $conn->query("SELECT * FROM categories");
                        while ($row = $stmt->fetch()) {
                            $db_category_id=$row['id'];
                            if($db_category_id==$category)
                                {
                            echo "<option value='$id' selected>".$row['name']."</option>";
                                }else{
                                    echo "<option value='$id' >".$row['name']."</option>";
                                }
                                
                        }
                   ?>
                </select>
            </div>
             <div class="form-group">
                <label for="description">opis produktu</label>
                <textarea name="description" id="description" class="form-control" rows="6" placeholder="opis produktu" required><?php echo $description; ?></textarea>
            </div>
             <div class="form-group">
                <label for="image">zdjecie produktu</label>
                <div>
                    <img src='products/<?php echo $image; ?>'>";
                </div>
    <input type="file" id="image" name="image" class="form-control" >
            </div>
            <div class="form-group  my-4 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
     </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
    $('.select').select2();
});
    </script>
    <script src="js/ckeditor/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'description' );
    </script>
  </body>
</html>