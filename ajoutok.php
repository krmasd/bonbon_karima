<!doctype html>
<html >
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Bonbon </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  	<link rel="stylesheet" href="style.css">
  </head>
  <body>
    <?php
    $nom=$_POST["nom"];
    $prix=$_POST["prix"];
    $nom_image = basename($_FILES["image"]['name']);
    $chemin_destination = 'images/' . $nom_image;
    move_uploaded_file($_FILES['image']['tmp_name'], $chemin_destination);
    require 'connexion.php';
    $bdd=connect();

    $sql="insert into produit (nom,prix,photo) values ('$nom',$prix,'Images/$nom_image')" ;
    echo "<br>$sql <br>";
    $resultat=$bdd->query($sql);
    header("location:index.php");
    ?>
  </body>