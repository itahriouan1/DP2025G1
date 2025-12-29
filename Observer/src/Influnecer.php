<?php

namespace Observer;

class Influnecer extends Subject {


    public function PartagerPhoto(){
        echo "<br>photo bien partagée";
        $this->notifyObservers();
    }
}