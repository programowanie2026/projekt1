<!doctype html>
<html lang="en">
  <head>
 <?php
 session_start();
 $title="edytuj kategorie";
    include("includes/head.php");

    $id=$_REQUEST["id"];
    include("config/config.php");
    $stmt = $conn->query("SELECT * FROM categories WHERE id='$id'");
while ($row = $stmt->fetch()) {
    $name=$row['name'];
    $icon=$row['icon'];
}
 ?>
</head>
  <body>
    <header>
        <?php
            include("includes/nav.php");
        ?>
    </header>
    <main class="container">
     <h1 class="text-center"><?php echo $title;?></h1>
     <div class="col-12">
        <form method="post" action="category_update.php" enctype="multipart/form-data">
            <input type="hidden" value="<?php echo $id; ?>" name="id">
            <div class="form-group">
                <label for="name">nazwa kategori</label>
                <input type="text" class="form-control" id="name" placeholder="Podaj nazwe kategori" name="name" value="<?php echo $name; ?>"  required>
            </div>
            <div class="form-group">
                <label for="icon">ikona</label>
                <input type="text" class="form-control" id="icon" placeholder="Podaj ikone" name="icon" value="<?php echo $icon; ?>" required>
                <p>
                    <i id="icon-preview" class="<?php echo $icon; ?> icon"></i>
                </p>
            </div>

            <div class="form-group  my-4 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
     </div>
    </main>
        <?php
        include("includes/confirmation-container.php");
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script src="js/icon-preview.js?v=<?php echo time(); ?>"></script>
      <script src="js/confirmation.js?v=<?php echo time();?>"></script>
  </body>
</html>