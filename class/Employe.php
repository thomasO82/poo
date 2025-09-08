<?php

class Employe extends Travailleur implements EmployeInterface, Exploite{

    public function presentation():void{
        echo "Je m'appelle {$this->nom} $this->prenom , j'ai $this->age et je suis dans l'entreprise depuis $this->anciennete.";
    }

     public function travaille() :void{
        echo "L'employé {$this->nom} travaille"; 
    }

}
?>