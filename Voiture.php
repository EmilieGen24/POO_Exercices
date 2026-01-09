<?php

class Voiture {

    private $couleur;
    private $marque;
    private $nbPortes;
    private $km;
    private $essence;
    private $phare;
    private $tdbord;

    public function __construct($couleur="blanche",$nbPortes=3, $km=0, $essence=0, $phare="allumer", $tdbord=""){
        $this->couleur = $couleur;
        $this->nbPortes = $nbPortes;
        $this->km = $km;
        $this->essence = $essence;
        $this->phare = $phare;
        $this->tdbord = $tdbord;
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
    public function getTableau(){
        return $this->phare;
        return $this->essence;
    }
    // SETTER 
    public function setTableau($tdbord){
        $this->phare = $tdbord;
        $this->essence = $tdbord;
    }



    
    public function rouler(){
        // $this remplace la variable
        echo "La voiture " . $this->couleur  . " a roulé " . $this->km ;
    }

    

    
    

}

