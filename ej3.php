<?php

class Empleado {

    private $nombre;
    private $salarioHora;
    private $horasDia;

    public function __construct($a,$b,$c){

        $this -> nombre = $a;
        $this -> horasDia = $c;
        $this -> salarioHora = $b;


}


    public function getNom(){

        return $this -> nombre;

    }



    public function getInfo(){

        //calcular salario mensual basico

        $sal = $this -> salarioHora;
        $horas = $this -> horasDia;

        return ($sal * $horas * 30);
    }

    public function AddSal(){

        if($this->getInfo() < 500){

            $this->salarioHora+=10;

        }
    }

    public function AddWork(){
        $horas = $this -> horasDia;

        if($horas > 6){

            $this -> salarioHora += 5;

        }
    }
}

$primero = new Empleado('Adrian',10,8);
echo "ANTES DE SUBIDA " . $primero -> getNom() . " su salario neto es de " . $primero -> getInfo() . "<br>";

$primero->AddSal();
$primero->AddWork();

echo "DESPUÉS DE SUBIDA " . $primero -> getNom() . " su salario neto es de " . $primero -> getInfo();
 
?>