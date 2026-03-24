<?php
require "entete.php";
require "pied.php";
$id=$_GET["id"];

$bdd=connect();
$sql="select * from produit where id=$id";
$resultat=$bdd->query($sql);
$produit=$resultat->fetch(PDO::FETCH_OBJ);

?>

 <form enctype="multipart/form-data" action="modifok.php" method="POST">
Nom du produit <input type="text" name="nom" value="<?php echo  $produit->nom; ?>"> 
  Prix du produit <input type="text" name="prix" value="<?php echo  $produit->prix;?>"> 
  Image du produit <input type ="text" name="image" ><br><br>
  <input type="hidden" name="id" value="<?php echo $id ;?>">
  <input type="submit" value="Validez les modification ">
</form>