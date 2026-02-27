<?php  
  include "Connexion.php";



function imprimer_ficher (){


    $req = " INSERT INTO  utilisateurs ( id_utilisateurs,nom ,email ,phone,commentaire) VALUES ($id_utiisateurs, $nom , $email , $phone  , $commentaire)" ;
    $result = mysql_query($req) ;
    if ($result == false ) return false ;
    else return true;
} 


function rechercher_utilisateurs($id_utilisateurs){
  $sql_query = "DELETE FROM filieres WHERE id_filieres = $id_filieres";

  $res = mysql_query($sql_query);
  
  if ($res == false)	return false;
  else 	return true;
}


function rechercher_ecole($id_utilisateurs, $id_utilisateurs){
  $sql_query = "UPDATE utilisateursSET id_utilisateurs=$id_utilisateurs, nom=$nom, email='$email',phone=$phone ,commentaire=$commentaire";
  $res = mysql_query($sql_query);
  if ($res == false)		return false;
  else 	return true;
}
?>