<?php

namespace Strategy;

class Distance {
    public static function calculer(Point $P1, Point $P2){
        return sqrt(pow($P1->getX()-$P2->getX(),2)+pow($P1->getY()-$P2->getY(),2));
    }
}