<?php 
require "entete.php";
?>

  <form enctype="multipart/form-data" action="ajoutok.php" method="POST">
  Nom du produit<br> <input type="text" name="nom"> <br>
  Prix du produit <br> <input type="text" name="prix"> <br><br>
  Image du produit <input type ="file" name="image" ><br>
  <input type="submit" value="Enregistrer">

</form>
</body>

