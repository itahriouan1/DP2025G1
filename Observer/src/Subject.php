<?php

namespace Observer;

class Subject {
    protected array $Observers = [];

    public function addObserver(ObserverInterface $Observer){
        if(array_search($Observer,$this->Observers)==false){
            $this->Observers [] = $Observer;
        }
    }
    public function removeObserver(ObserverInterface $Observer){
        if($i=array_search($Observer,$this->Observers)==true){
            unset($this->Observers[$i]);
        }
    }
    public function notifyObservers(){
        foreach($this->Observers as $Observer){
            $Observer->notify();
        }
    }
}