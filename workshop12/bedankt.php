<?php
include "include/db.php";

// Gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1); // (int) maakt er altijd een heel getal van

// Zoek het bestelde product op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();
?>
<?php include "include/header.php"; ?>

<?php $totaal = $aantal * $product['prijs']; ?>
<div id="thanks">
<p2>
    Aantal: <?php echo htmlspecialchars($aantal); ?>
</p2>
<p>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
</p>

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>
<p4>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p4>
</div>
<?php include "include/footer.php"; ?>