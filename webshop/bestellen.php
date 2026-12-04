<?php
include "include/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

?>
<?php include "include/header.php"; ?>

    <div id="contents">
             <div class= "left">
              <h2>Bestellen: <?php echo $product['naam']; ?></h2> 

             <h2><a href="detail.php?id=<?php echo $id; ?>">&larr; go back</a></h2>
            </div>
        <div class="middle">
         
             <img src="images/<?php echo$product['afbeelding']; ?>" alt="<?php echo$product['naam']; ?>">
        </div>
        <div class="right">
            <form action="bedankt.php" method="post" class="formulier">
                <div class="veld">
                    <label for="voornaam">first name</label>
                    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Sanne" required>
                </div>

                <div class="veld">
                    <label for="achternaam">last name</label>
                    <input type="text" id="achternaam" name="achternaam" required>
                </div>

                <div class="veld">
                    <label for="email">E-mailadres</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="veld">
                    <label for="aantal">how many</label>
                    <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
                </div>
                <div class="veld">
                    <label for="maat">days to deliver</label>
                    <select id="maat" name="maat">
                        <option value="40">2</option>
                        <option value="4">4</option>
                        <option value="6">6</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                    </select>
                </div>
                <div class="veld vinkje">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">i agree with the terms and conditions</label>
                    </div>
                </div>
                
 </div>


<input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">
<div id="id">
        <input type="submit" value="Bestelling plaatsen" class="knop">
        </div>
        </form>
    <?php
 include "include/footer.php";
?>
</body>

</html>