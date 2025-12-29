<?php

namespace src;

class FakerFRCreator extends FakerCreator {
    public static function create(): Faker
    {
            $Faker = new FakerFR();
            $Faker->setFirstName();
            $Faker->setLastName();
            return $Faker;
    }
}