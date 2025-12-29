<?php

namespace src;

class FakerAR extends Faker {

    public function setFirstName()
    {
        $table = ["omar", "yassine", "saad", "mohammed"];
        $i = array_rand($table);
        $this->firstName = $table[$i];

    }

    public function setLastName()
    {
        $table = ["Berrada", "Alami", "Alaoui", "Bakkali"];
        $i = array_rand($table);
        $this->lastName = $table[$i];
    }



}