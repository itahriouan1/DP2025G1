<?php

use Observer\FriendObserver;
use Observer\Influnecer;
use Observer\SubscriberObserver;

require "vendor/autoload.php";

$Inf1 = new Influnecer();

$Obs1 = new SubscriberObserver();
$Obs2 = new FriendObserver();

$Inf1->addObserver($Obs1);
$Inf1->addObserver($Obs2);

$Inf1->PartagerPhoto();