<?php

namespace src;

class MessageEnItalique extends MessageVueDecorator {
    public function Afficher():void
    {
        echo $this->titre;
        echo "<br>";
        echo $this->Description;
    }

    public function __construct(AbstractMessageVue $abstractMessageVue)
    {
        parent::__construct($abstractMessageVue);
        $this->setTitre("<I>".$this->getTitre()."</I>");
        $this->setDescription("<I>".$this->getDescription()."</I>");

    }
}