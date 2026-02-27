<?php  
  include "Connexion.php";



function ajouter_filieres ($id_filieres , $nom , $domaine , $id_debouches){


    $req = " INSERT INTO  filieres ( id_filieres ,nom ,domaine ,ref_debouches) VALUES ($id_filieres , $nom , $domaine , $id_debouches)" ;
    $result = mysql_query($req) ;
    if ($result == false ) return false ;
    else return true;
} 


function supprimer_filieres($id_filieres){
  $sql_query = "DELETE FROM filieres WHERE id_filieres = $id_filieres";

  $res = mysql_query($sql_query);
  
  if ($res == false)	return false;
  else 	return true;
}


function modifier_filieres($id_filieres , $nom , $domaine , $id_debouches){
  $sql_query = "UPDATE filieres SET id_filieres=$id_filieres, nom=$nom, domaine='$domaine',id_debouches=$id_debouches";
  $res = mysql_query($sql_query);
  if ($res == false)		return false;
  else 	return true;
}
?>