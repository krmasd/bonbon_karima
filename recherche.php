<?php 
$recherche=strtolower($_POST["bonbon"]);
require 'entete.php';
require "pied.php";
$bdd=connect();
$sql="select * from produit where lower(nom) LIKE'%$recherche%'";
$resultat=$bdd->query($sql);
while($produit=$resultat->fetch(PDO::FETCH_OBJ)){
    ?>
    <div class="card" style="width: 18rem;">
  <img src="Images/<?php echo $produit->photo; ?>"class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"><?php echo  $produit->nom ?></h5>
    <p class="card-text"><?php echo $produit->prix ?> euros</p>
    <a href="#" class="btn btn-primary">Ajoutez au panier</a>
  </div>
</div>
<?php
}



?>

</body>
</html>