<?php 
require 'entete.php';
require "pied.php";
$bdd=connect();
$sql="select * from produit";
$resultat=$bdd->query($sql);
while($produit=$resultat->fetch(PDO::FETCH_OBJ)){
    ?>
    <div class="card" style="width: 18rem;">
  <img src="Images/<?php echo $produit->photo; ?>"class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"><?php echo  $produit->nom ?></h5>
    <p class="card-text"><?php echo $produit->prix ?> euros</p>
    <div class="row">
        <div class="col-6">
            <a href="modif.php?id=<?php echo  $produit->id ?>" class="btn btn-warning ">Modifier</a>
        </div>
        <div class="col-6">
        <a href="supprimer.php?id=<?php echo  $produit->id ?>" class="btn btn-danger ">Supprimer</a>

           
        </div>
    </div>
  </div>
</div>
<?php
}
?>
