<?php  
  include "Connexion.php";



function ajouter_debouches ($id_debouches , $nom , $salaire, $categorie){


    $req = " INSERT INTO  debouches ( id_debouches ,nom ,salaire ,categorie) VALUES ($id_debouches , $nom , $salaire, $categorie)" ;
    $result = mysql_query($req) ;
    if ($result == false ) return false ;
    else return true;
} 


function supprimer_debouches($id_debouches){
  $sql_query = "DELETE FROM debouches WHERE id_debouches = $id_debouches";

  $res = mysql_query($sql_query);
  
  if ($res == false)	return false;
  else 	return true;
}


function modifier_filieres($id_debouches , $nom , $salaire , $categorie){
  $sql_query = "UPDATE debouches SET id_debouches=$id_debouches, nom=$nom, salaire='$salaire', categorie=$categorie";
  $res = mysql_query($sql_query);
  if ($res == false)		return false;
  else 	return true;
}
?>