    <?php include "main_data.php"; ?>

    <main>
        <h1> bellissima APP!!! </h1>
        <h2> vetrina </h2>
        <?php
        //var_dump($VETRINA);
        foreach ($VETRINA as $prodotto) {
            //var_dump($prodotto);
            echo '<a href="prodotto.php?id=' . $prodotto["id"] . '">' .
                $prodotto["descrizione"] .
                '</a>';
            echo "<br>";
        };
        ?>
    </main>