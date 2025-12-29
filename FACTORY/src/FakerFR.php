<?php

namespace src;

class FakerFR extends Faker {

    public function setFirstName()
    {
        $table = ["emanuel", "marie", "sabine", "lauren"];
        $i = array_rand($table);
        $this->firstName = $table[$i];

    }

    public function setLastName()
    {
        $table = ["macron", "cauchois", "blanc", "lepin"];
        $i = array_rand($table);
        $this->lastName = $table[$i];
    }



}