<?php

namespace src;

class FakerARCreator extends FakerCreator {
    public static function create(): Faker
    {
            $Faker = new FakerAR();
            $Faker->setFirstName();
            $Faker->setLastName();
            return $Faker;
    }
}