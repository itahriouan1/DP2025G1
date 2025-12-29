<?php

namespace src;

class MessageEnGras extends MessageVueDecorator {
    public function Afficher():void
    {
        echo $this->titre;
        echo "<br>";
        echo $this->Description;
    }
    public function __construct(AbstractMessageVue $abstractMessageVue)
    {
        parent::__construct($abstractMessageVue);
        $this->setTitre("<b>".$this->getTitre()."</b>");
        $this->setDescription("<b>".$this->getDescription()."</b>");

    }
}