<?php

$nom = "Alice";
$age = 28;
$actif = true;
$donnee = null;

var_dump($nom);     // string(5) "Alice"
var_dump($age);     // int(28)
var_dump($actif);   // bool(true)
var_dump($donnee);  // NULL

// Pour voir le type seulement
echo gettype($nom);  // string
echo gettype($age);  // integer