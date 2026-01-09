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

    public function __construct(){
        $this->couleur = $nom;
        $this->puissance = $puissance;
        $this->type = $type;
        $this->vie = $vie;
    }

    public function getPokedex(){
        return $this->nom;
        return $this->puissance;
        return $this->type;
        return $this->vie;
        }

    public function setPokedex($nom, $puissance, $type, $vie){
        $this->nom = $nom;
        $this->puissance = $puissance;
        $this->type = $type;
        $this->vie = $vie;

    }
}