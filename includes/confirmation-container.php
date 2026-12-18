    <div class="confirmation-container text-center">
    <span class="confirmation-info rounded <?php echo $_SESSION['class'];?>">
         <?php
                echo $_SESSION["success"];
                unset($_SESSION["success"]);
                 unset($_SESSION["class"]);
            ?>
    </span>
    <span class="confirmation-info-hidden d-none">
         <?php
                echo $_SESSION["ok"];
                unset($_SESSION["ok"]);
            ?>
    </span>
    </div>