<?php

namespace src;

class TrouRond {
    private float $Rayon;

    public function __construct(float $Rayon)
    {
        $this->Rayon = $Rayon;
    }

    /**
     * Get the value of Rayon
     */ 
    public function getRayon()
    {
        return $this->Rayon;
    }

    /**
     * Set the value of Rayon
     *
     * @return  self
     */ 
    public function setRayon($Rayon)
    {
        $this->Rayon = $Rayon;

        return $this;
    }
    public function Correspond(ChevilleRonde $cheville) :bool{
        if($this->Rayon>$cheville->getRayon()){
            return true;
        }
        else {
            return false;
        }
    }
}