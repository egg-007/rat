<?php

class Vehicule
{
    protected string $nom;
    protected float $prix;
    protected string $status;

    public function __construct(string $nom, float $prix)
    {
        $this->nom = $nom;
        $this->prix = $prix;
    }

    public function getNom()
    {
        return $this->nom;
    }
    public function getPrix()
    {
        return $this->prix;
    }

    public function afficherVehicule()
    {
        echo "{$this->nom}  {$this->prix} ({$this->calculStatut()})";
    }
    public function calculStatut()
    {
        if ($this->prix >= 100)
            return "LUXE";
        else if ($this->prix < 100 && $this->prix >= 20)
            return "CONFORT";
        else
            return "ECO";
    }
    public function getStatutVehicule()
    {
        return $this->calculStatut();
    }
}