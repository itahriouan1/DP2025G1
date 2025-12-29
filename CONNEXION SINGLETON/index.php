<?php

use src\Connexion;

require "vendor/autoload.php";

$connexion = Connexion::getInstance();

$pdo = $connexion->getPdo();

var_dump($connexion);

var_dump($pdo);

$connexion2 = Connexion::getInstance();

$pdo2 = $connexion->getPdo();

var_dump($connexion2);

var_dump($pdo2);

$stm = $pdo->prepare("select * from personne");
$stm->execute();
$data = $stm->fetchAll(PDO::FETCH_OBJ);