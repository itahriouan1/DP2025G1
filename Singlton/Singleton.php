<?php

class Singleton {
 private static ?Singleton $uniqueInstance=NULL;

 private function __construct()
 {
    
 }
 public static function getInstance() : ?Singleton{

    if(self::$uniqueInstance==NULL){
        self::$uniqueInstance = new Singleton();
    }
    return self::$uniqueInstance;
 }

 private function __clone()
 {
    
 }

}