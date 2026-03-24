<?php
require "entete.php";
require "pied.php";
$nom=$_POST["nom"];
$prix=$_POST["prix"];
$id=$_POST["id"];

$nom_image = basename($_FILES["image"]['name']);
$chemin_destination = 'images/' . $nom_image;
move_uploaded_file($_FILES['image']['tmp_name'], $chemin_destination);
$bdd=connect();
$sql="UPDATE produit SET prix = $prix, nom = '$nom', nom_image = 'Images/$nom_image' 
WHERE id=$id";
echo $sql ;
$resultat=$bdd->query($sql);
header("location:index.php");


?>