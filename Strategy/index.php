<?php

use Strategy\Distance;
use Strategy\Point;

require 'vendor/autoload.php';

$P1 = new Point(2,2);
$P2 = new Point(4,4);

echo Distance::calculer($P1,$P2);