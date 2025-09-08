<?php
class Stagiaire implements Exploite
{
    use HumanTrait;


    public function __construct($nom, $prenom, $age)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->age = $age;
    }

    public function travaille() :void{
        echo "Le stagiair {$this->nom} travaille"; 
    }

   
}
