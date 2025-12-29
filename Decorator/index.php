<?php

use src\MessageEnGras;
use src\MessageEnItalique;
use src\MessageSouligne;
use src\MessageVue;

require 'vendor/autoload.php';

$msg = new MessageVue();

$msg->setTitre("titre");
$msg->setDescription("Description");

$msg->Afficher();
echo '<br>';

$msgEnI = new MessageEnItalique($msg);
$msgEnI->Afficher();


echo '<br>';
$msgEnG = new MessageEnGras($msgEnI);
$msgEnG->Afficher();

echo '<br>';
$msgS = new MessageSouligne($msgEnG);
$msgS->Afficher();

