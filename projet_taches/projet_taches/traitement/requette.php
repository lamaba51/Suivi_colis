<?php
include "db.php";

function getusers(){
    global $pdo;
    
    $req="select * from user order by prenom";
    $exe=$pdo->query($req);
    return $exe->fetchAll();
}

function adduser($prenom,$nom,$login,$role,$mdp){
    global $pdo;

    //    $req="insert into user(nom,prenom,login,role,mdp) VALUES (nom,:prenom,:login,:role,:mdp)";
    //    $exe=$pdo->query($req);

    //    $pdo->bindParm("nom",$nom);
    //    $pdo->bindParm("prenom",$prenom);
    //    $pdo->bindParm("login",$login);
    //    $pdo->bindParm("role",$role);
    //    $pdo->bindParm("password",$password);

    $stmt=$pdo->prepare("insert into user(nom,prenom,login,role,mdp) VALUES (?,?,?,?,?)");
    return $stmt->execute([$nom,$prenom,$login,$role,$mdp]);
}
?>
