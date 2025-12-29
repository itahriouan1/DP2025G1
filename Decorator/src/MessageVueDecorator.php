<?php

namespace src;

abstract class MessageVueDecorator extends AbstractMessageVue {

    protected AbstractMessageVue $abstractMessageVue;
    abstract public function Afficher(): void;

    public function __construct(AbstractMessageVue $abstractMessageVue)
    {
        $this->abstractMessageVue = $abstractMessageVue;
        $this->titre = $abstractMessageVue->getTitre();
        $this->Description = $abstractMessageVue->getDescription();
    }
}