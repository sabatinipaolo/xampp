<h1>
    <?php echo basename(__FILE__); ?>
</h1>
<?php
if (isset($_GET['id'])) {
    $id_richiesto = $_GET['id'];
    echo "<h2>Dettaglio prodotto ID: " . htmlspecialchars($id_richiesto) . "</h2>";
}
?>
<?php include "wip.php" ?>