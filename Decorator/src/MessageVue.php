<?php
namespace src;

class MessageVue extends AbstractMessageVue {
    

    public function Afficher() :void{
        echo $this->titre;
        echo "<br>";
        echo $this->Description;
    }

    
}