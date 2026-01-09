<?php
// Creer une classe pokemon
// Creer une fonction pokedex qui affiche les informations du pokémon
// Faire en sorte que votre pokemon puisse frapper une cible et recevoir des dégâts
// Votre pokemon est KO quand ses pv sont a 0

class Pokemon {

    Private $nom;
    Private $puissance;
    Private $type;
    Private $vie;
    Private $force;

    public function __construct($nom,$puissance,$type,$vie,$force){
        $this->nom = $nom;
        $this->puissance = $puissance;
        $this->type = $type;
        $this->vie = $vie;
        $this->force = $force;
    }
    public function getNom(){
        return $this -> nom;
    }

    public function setNom($name) {
        $this -> nom = $name;
    }

    public function getPuissance(){
        return $this -> puissance;
    }

    public function setPuissance($valeur) {
        $this -> puissance = $valeur;
    }

    public function getForce(){
        return $this->force;
    }

    public function setForce($valeur) {
        $this -> force = $valeur;
    }

    public function getType(){
        return $this -> type;
    }

    public function setType($type) {
        $this -> type = $type;
    }

    // fonction pokedex
    public function pokedex(){
        echo $this->nom;
        echo $this->puissance;
        echo $this->type;
        echo $this->vie;
        }
    
    // fonction attaque

    public function attaque($cible){
        if (($this->type =="eau" && $this->type =="feu")||
            ($this->type =="feu" && $this->type =="plante")||
            ($this->type =="plante" && $this->type =="eau")
            )
        {   $cible=$this->vie-30;
            echo "Attaque efficace <br>";
        } else{
            $cible=$this->vie-10;
            echo "Attaque normale <br>";
        }
    } 

     // fonction arene
    public function arene($pokemon1, $pokemon2){
        return $pokemon1->attaque($pokemon2);
    }

    
}