<?php include "header_data.php";
?>
<header>
    <nav>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">

                <a class="navbar-brand" href="#">
                    Il mio sito
                </a>
                <div class="d-flex align-items-center">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">

                        <ul class="navbar-nav">
                            <li class="nav-item"><a class="nav-link active" href="#">
                                    Home
                                </a></li>
                            <li class="nav-item"><a class="nav-link " href="\pagina1.php">
                                    pagina 1
                                </a></li>
                            <li class="nav-item"><a class="nav-link " href="\pagina2.php">
                                    pagina 2
                                </a></li>
                        </ul>
                    </div>
                </div>

                <!-- profilo utente/login -->
                <div class="d-flex align-items-right">
                    <?php
                    if ($USER_IS_LOGGED) {
                        include "badge_user_profile.php";
                    } else {
                        include "badge_for_login.php";
                    }
                    ?>
                </div>
        </nav>
</header>