<?php
 include "include/header.php";
?>
<?php
include "include/db.php";
// Haal alle producten uit de database
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
?>

<div id="products">
    <div id="content">
      <div class="beat">
    <?php foreach ($producten as $product) { ?>
  <div class="product">
    <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
    <h3><?php echo $product['naam']; ?></h3>
    <p class="prijs">&euro; <?php echo $product['prijs']; ?></p>
    <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">look into</a>
</div>
    <?php } ?>
</div>

    </div>
</div>
    <?php
 include "include/footer.php";
?>