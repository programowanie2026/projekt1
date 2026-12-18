<!doctype html>
<html lang="en">
    <head>
 <?php
 $title="dodaj produkt";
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
     <h1 class="text-center">dodaj produkt</h1>
     <div class="col-12">
        <form method="post" action="product_save.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">nazwa produktu</label>
                <input type="text" class="form-control" id="name" placeholder="Podaj nazwe produktu" name="name"  required>
            </div>
             <div class="form-group">
                <label for="price">cena produktu</label>
                <input type="number" class="form-control" id="price" placeholder="Podaj cene produktu" name="price" min="0"  required>
            </div>
             <div class="form-group">
                <label for="category">kategoria produktu</label>
                <select class="select form-control" name="category" id="category" required>
                   <?php
                         include("config/config.php");
                        $stmt = $conn->query("SELECT * FROM categories");
                        while ($row = $stmt->fetch()) {
                            $id=$row['id'];
                            echo "<option value='$id'>".$row['name']."</option>";
                        }
                   ?>
                </select>
            </div>
             <div class="form-group">
                <label for="description">opis produktu</label>
                <textarea name="description" id="description" class="form-control" rows="6" placeholder="opis produktu" required></textarea>
            </div>
             <div class="form-group my-2">
                <button class="btn btn-primary" type="button" id="btn-create-property">dodaj właściwość</button>
                <div class="properties"></div>
                <script>
                     function elementFromHtml(html) {
            const template = document.createElement("template");

            template.innerHTML = html.trim();

            return template.content.firstElementChild
        }

        let body = document.querySelector(".properties");

        const myList = elementFromHtml(`
            <div class="row my-2">
              <div class="col-5">
                <input type="text" class="form-control" placeholder="nazwa właściwości">
             </div>
               <div class="col-5">
                <input type="text" class="form-control" placeholder="wartosc właściwości">
             </div>
             <div class="col-2">
             <button class="btn btn-danger btn-del" type="button">usuń</button>
             </div>
            </div>
        `);


                    let btn_create_property=document.querySelector("#btn-create-property");
                    btn_create_property.addEventListener("click",function(){
                    let counter=1;
                       body.append(myList.cloneNode(true));


                        // dodawanie id do wierszy
                        counter=1;
                         let rows=document.querySelectorAll(".row");
                        rows.forEach(row=>{
                            row.dataset.id=counter;
                            counter++;
                        })

                        //    dodawanie id do przycisków
                         counter=1;
                       let del_btns=document.querySelectorAll(".btn-del");
                        del_btns.forEach(btn=>{
                            btn.dataset.id=counter;
                            counter++;
                        })


                        
                        del_btns.forEach(btn=>{
                            btn.addEventListener("click",function(){
                            rows=document.querySelectorAll(".row");
                        rows.forEach(row=>{
                            if(btn.dataset.id==row.dataset.id){
                            row.remove()
                            }
                        })
                            })
                        })

                    })
                
                </script>
             </div>
             <div class="form-group">
                <label for="image">zdjecie produktu</label>
    <input type="file" id="image" name="image" class="form-control" required>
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