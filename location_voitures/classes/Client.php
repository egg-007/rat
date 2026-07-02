<?php

class Client extends Personne{
    protected $location = [];

    public function __construct(string $nom,string $email) {
        $this->nom = $nom;
        $this->email = $email;
    }

    public function ajouterLocation($location){
        
    }
    public function afficherLocations(){
        foreach ($this->location as $locat) {
            $locat->afficherLocation();
        }
    }
    public function getLocation(){
        return $this->location;
    }
}