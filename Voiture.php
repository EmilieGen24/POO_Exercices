<?php

class Voiture {

    private $couleur;
    private $marque;
    private $nbPortes;
    private $km;
    private $essence;
    private $phare;
    private $compteur;
    private $reservoir;

    public function __construct($couleur="blanche",$nbPortes=3, $km=0, $essence=50, $phare="allumés", $compteur="0", $reservoir=100){
        $this->couleur = $couleur;
        $this->nbPortes = $nbPortes;
        $this->km = $km;
        $this->essence = $essence;
        $this->phare = $phare;
        $this->compteur = $compteur;
        $this->reservoir = $reservoir;
    }

    // GETTER 
    public function getCouleur(){
        return $this->couleur;
    }
    // SETTER
    public function setCouleur($couleur){
        $this->couleur = $couleur;
    }
    // GETTER 
    public function getNbPortes(){
        return $this->nbPortes;
    }
    // SETTER
    public function setNbPortes($Nbportes){
        $this->nbPortes = $Nbportes;
    }
    // GETTER 
    public function getKm(){
        return $this->km;
    }
    // SETTER 
    public function setKm($nbKm){
        $this->km = $nbKm;
    }

    // GETTER 
    public function getEssence(){
        return $this->essence;
    }
    // SETTER 
    public function setEssence($litre){
        $this->essence = $litre;
    }
    // GETTER 
    public function getFeu(){
        return $this->phare;
    }
    // SETTER 
    public function setFeu($feu){
        $this->phare = $feu;
    }
    // GETTER 
    public function getCompteur(){
        return $this->compteur;
    }
    // SETTER 
    public function setCompteur($compteur){
        $this->compteur = $compteur;
    }
    // GETTER 
    public function getReservoir(){
        return $this->reservoir;
    }
    // SETTER 
    public function setReservoir($reservoir){
        $this->reservoir = $reservoir;
    }

    // Fonction rouler
    public function rouler($km){
        $this->compteur +=$km;
        
    }
    // Fonction allumer les phares
    public function allumerFeu(){
        $this->phare == true;
    }

    // Fonction afficher tableau de bord
    public function tdBord(){
        echo $this->essence;
        echo $this->reservoir;
        echo $this->phare;
        echo $this->compteur;
    }

    // Fonction faire le plein
    public function fairePlein(){
        $this->essence == $this->reservoir;
    }

    
    

}

