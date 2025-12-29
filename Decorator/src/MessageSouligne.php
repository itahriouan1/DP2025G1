<?php

namespace src;

class MessageSouligne extends MessageVueDecorator {
    public function Afficher():void
    {
        echo $this->titre;
        echo "<br>";
        echo $this->Description;
    }

    public function __construct(AbstractMessageVue $abstractMessageVue)
    {
        parent::__construct($abstractMessageVue);
        $this->setTitre("<S>".$this->getTitre()."</S>");
        $this->setDescription("<S>".$this->getDescription()."</S>");

    }
}