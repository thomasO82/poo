<?php

require_once './trait/HumanTrait.php';
require_once './interface/Exploite.php';
require_once ('./interface/EmployeInterface.php');
require_once ('./interface/ResponsableInterface.php');

require_once("./class/Travailleur.php");
require_once("./class/Employe.php");
require_once("./class/Responsable.php");

$roger=new Responsable("roger","prout",42,10,);
$charles = new Employe("Charles", "Toto", 34,3 );
$albert = new Employe("albert", "tata", 34,1 );
$brigitte = new Employe("brigitte", "tutu", 34,1 );

$roger->ajouterEmploye($charles);
$roger->ajouterEmploye($brigitte);

// $roger->faireTravailler($charles);;
$roger->faireTravaillerEquipe();


?>

