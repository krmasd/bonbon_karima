<?php
require "entete.php";
require "pied.php";
$num=$_GET["id"];
$bdd=connect();
$sql="delete from produit where id=$num";
//echo $sql;
$resultat=$bdd->query($sql);
header("location:index.php");

?>