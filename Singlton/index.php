<?php

require 'Singleton.php';


$Single = Singleton::getInstance();

var_dump($Single);

$Single2 = clone($Single);

var_dump($Single2);