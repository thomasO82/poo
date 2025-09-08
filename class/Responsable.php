<?php

class Responsable extends Travailleur implements ResponsableInterface{
    protected array $equipe = [];

    public function getEquipe():array{
        return $this->equipe;
    }

    public function setEquipe(array $equipe):void{
        $this->equipe=$equipe;
    }

    public function ajouterEmploye(Employe $employe):array{
        array_push($this->equipe,$employe);
        return $this->equipe;
    }

     public function presentation():void{
        echo "Je m'appelle $this->nom $this->prenom , je suis responsable j'ai $this->age et je suis dans l'entreprise depuis $this->anciennete.";
    }

    public function faireTravailler(Exploite $obj){
        $obj->travaille();
    }

    public function faireTravaillerEquipe(){
        foreach($this->equipe as $membre){
            $membre->travaille();
        }
    }

}
?>