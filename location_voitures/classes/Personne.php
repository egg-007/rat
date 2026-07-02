<?php

abstract class Personne{
    protected int $id;
    protected string $nom;
    protected string $email;

    protected int $cmpt;

    public function __construct( string $nom, string $email) {
        $this->nom = $nom;
        $this->email = $email;
    }
  
    public function getId(){
        return $this->id;
    }
    public function getNom(){
        return $this->nom;
    }
    public function getEmail(){
        return $this->email;
    }

    public function setNom($nom){
        $this->nom = $nom;
    }
    public function setEmail($email){
        $this->$email = $email;
    }
    
}