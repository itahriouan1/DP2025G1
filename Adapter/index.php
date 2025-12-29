<?php

use src\ChevilleCarree;
use src\ChevilleCarreeAdapter;
use src\ChevilleRonde;
use src\TrouRond;

require "vendor/autoload.php";

$trou = new TrouRond(3);

$ChevilleRonde = new ChevilleRonde(1);

$ChevilleCarree = new ChevilleCarree(5);

$ChevilleCarreeAdaptee = new ChevilleCarreeAdapter($ChevilleCarree);

var_dump($trou->Correspond($ChevilleCarreeAdaptee));