<?php


use src\FakerAR;
use src\FakerFactory;
use src\FakerFR;

require "vendor/autoload.php";


// $Faker = new FakerAR();

// $Faker->setFirstName();
// $Faker->setLastName();

$Faker = FakerFactory::create("AR");

var_dump($Faker);

// $Faker = new FakerFR();

// $Faker->setFirstName();
// $Faker->setLastName();

$Faker = FakerFactory::create("FR");

var_dump($Faker);