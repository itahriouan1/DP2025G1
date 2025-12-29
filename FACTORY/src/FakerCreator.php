<?php

namespace src;

abstract class FakerCreator {
    public static abstract function create() : Faker;
}