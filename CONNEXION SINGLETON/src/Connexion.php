<?php

namespace src;

use PDO;

class Connexion {

    protected PDO $pdo;
    private static ?Connexion $uniqueInstance=NULL;

    private function __construct()
    {
        $content = file_get_contents(__DIR__."//configDB.json");
        $config = json_decode($content);
        $this->pdo = new PDO("mysql:host=".$config->host.";dbname=".$config->dbname,
        $config->username,
        $config->password);
    }

    public static function getInstance() : ?Connexion{
        if(self::$uniqueInstance==NULL){
            self::$uniqueInstance=new Connexion();
        }
        return self::$uniqueInstance;
    }

    /**
     * Get the value of pdo
     */ 
    public function getPdo()
    {
        return $this->pdo;
    }
}