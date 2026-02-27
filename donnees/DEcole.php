<?php  
  include "Connexion.php";



function ajouter_ecoles($id_ecoles , $nom , $effectif , $localisation){


    $req = " INSERT INTO  ecoles( id_ecoles ,nom ,effectif, localisation) VALUES($id_ecoles , $nom , $effectif , $localisation)" ;
    $result = mysql_query($req) ;
    if ($result == false ) return false ;
    else return true;
} 


function supprimer_ecoles($id_ecoles){
  $sql_query = "DELETE FROM instituts WHERE id_ecoles = $id_ecoles";

  $res = mysql_query($sql_query);
  
  if ($res == false)	return false;
  else 	return true;
}


function modifier_ecoles($id_ecoles, $nom , $effectif , $localisation){
  $sql_query = "UPDATE ecoles SET id_ecoles=$id_ecoles, nom=$nom, effectif='$effectif";
  $res = mysql_query($sql_query);
  if ($res == false)		return false;
  else 	return true;
}
?>