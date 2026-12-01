<?php
include "include/db.php";
// Het id uit de link: detail.php?id=2 geeft 2
$id = $_GET['id'] ?? 0;

// Haal het product met dit id uit de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "include/header.php"; ?>



<?php if ($product) { ?>
<div id="back"><a href="index.php">&larr; Terug naar alle sneakers</a></div>
    <div class="beat">
        <img src="images/<?php echo$product['afbeelding']; ?>" alt="<?php echo$product['naam']; ?>">
        <div class="content">
            <h2><?php echo $product['naam']; ?></h2>
            <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
            <p><?php echo $product['omschrijving']; ?></p>
            <a href="bestellen.php?id=<?php echo$product['id']; ?>" class="knop">Bestellen</a>
        </div>
    </div>
<?php } else { ?>
    <p>Dit product bestaat niet.</p>
<?php } ?>

<?php include "include/footer.php"; ?>