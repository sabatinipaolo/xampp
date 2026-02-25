<?php include "header_data.php";
?>
<header>
    <nav>
        <a href="#">
            Il mio sito
        </a><br>

        <a href="#">
            Home
        </a><br>
        <a href="\pagina1.php">
            pagina1
        </a><br>
        <a href="\pagina2.php">
            pagina2
        </a><br>
        <!-- profilo utente/login -->
        <?php
        if ($USER_IS_LOGGED) {
            include "badge_user_profile.php";
        } else {
            include "badge_for_login.php";
        }
        ?>
        <br>
    </nav>
</header>