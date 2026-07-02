<?php

class Location {
    protected $total;
    protected $vehicule = [];

    public function ajouterVehicule($nom,$prix){
        $this->vehicule = [$nom => $prix];
    }
    public function calculerTotal(){
        foreach ($this->vehicule as $vehicule => $value) {
            $this->total += $value;
        }
        return $this->total;
    }

    public function getTotal(){
        return $this->total;
    }
    public function getVehicule(){
        return $this->vehicule;
    }
    public function afficherLocation(){
        foreach ($this->vehicule as $vehicule => $value) {
            echo "{$vehicule} : {$value}";
        }
    }
}