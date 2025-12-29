<?php

namespace src;

class FakerFactory {
    public static function create(String $type) : Faker {
        if($type == "AR"){
            $Faker = FakerARCreator::create();
        }
        if($type == "FR"){
            $Faker = FakerFRCreator::create();
        }
        return $Faker;
    }
}