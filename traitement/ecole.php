<?php
  		//Pour generer la categorie dans le formulaire
  // include "..\\Donnees\\DUniversite.php";
?>

<?php
	if (isset($_POST['submit'])){
		$id = $_POST['Id_ecole'];
		$nom = $_POST['nom'];
		$effectif = $_POST['effectif'];
		$qlte_enseignement = $_POST['qlte_enseignement'];
		$localisation = $_POST['localisation'];

		if (ajouter_ecole($id,$nom,$effectif,$qlte_enseignement,$localisation) == false){
            echo "<script>alert('Echec d'ajout');</script>";
		}
		else{
			echo "<script>alert('Ajout Effectue avec succés');</script>";
		}
	}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href=".css">
    <title>AJOUT</title>
</head>
     <!-- ..\  post -->
<body>
 
           
        <header>
            <center>
            <form name="ecole" action="ecole.php" method="post">
                <h1>ajouter ecole</h1>
            </center>
        </header>
        <fieldset>
         

             <legend>INFOS</legend>
            <label for="Id_ecole">Id_ecole</label><input type="text" name="Id_ecole"><br/>
            <label for="Nom">Nom</label><input type="text" name="nom"><br/>
            <label for="effectif">effectif</label><input type="number" name="effectif"><br/>
            <label for="qlte_enseignement">qlte_enseignement</label>
            <select name="qlte" id="qlte">
            <option value="Tres bonne">Tres bonne </option>
            <option value="Excellante">Excellante</option>
            <option value="bien">bien</option>
            <option value="mediocre">mediocre</option>
            <option value="faible">faible</option>
            <option value="efficasse">efficasse</option>
            </select><br />
            <label for="localisation">localisation</label><input type="text" name="localisation"><br/><br/>

            <input type="submit" value="Enregistrer">
            <input type="reset" value="Annuler">
         </fieldset>
      
    </form>
</body>

</html>