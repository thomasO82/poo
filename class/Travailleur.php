<?php
    abstract class Travailleur{
    protected const NB_EMPLOYE_MAX = 10;
    protected static int $nbEmploye = 0;
    use HumanTrait;
    protected int $anciennete;

    public function __construct(string $_prenom, string $_nom, int $_age, int $_anciennete)
    {
        $this->setPrenom($_prenom);
        $this->setNom($_nom);
        $this->setAge($_age);
        $this->setAnciennete($_anciennete);
        self::incrementeEploye();
        
    }

    public static function incrementeEploye():void{
        self:: $nbEmploye++;
    }

    abstract public function presentation():void;
    

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function setPrenom(string $prenom) : void{
        $this->prenom = $prenom;
    }

    public function getNom():string{
        return $this->nom;
    }

    public function setNom(string $nom):void {
        $this->nom = $nom;
    }

    public function getAge(): int{
        return $this ->age;
    }

    public function setAge(int $age) :void {
        if ($age < 18 || $age >= 65 ) {
            throw new InvalidArgumentException( "l'age est invalide (18 - 65)");
        }else{
            $this->age = $age;
        }
    }
    public function getAnciennete() : int{
        return $this->anciennete;
    }

    public function setAnciennete(int $anciennete) :void {
        if ($anciennete > 40) {
            throw("l'anciennet pas > 40");
        }else{
            $this->anciennete = $anciennete;
        }
    }

    public static function pourcentage():int{
         return self::$nbEmploye*100/self::NB_EMPLOYE_MAX;
    }

    }