<?php

class Triangulo{
    //propiedades
    private $ladoA;
    private $ladoB;
    private $ladoC;

public function __construct($lado1, $lado2, $lado3){
        $this ->ladoA = $lado1;
        $this -> ladoB = $lado2;
        $this -> ladoC = $lado3;
    }

public function getArea(){
   $a = $this ->ladoA;
   $b = $this -> ladoB;
   $c = $this -> ladoC;

    $s = ($a + $b + $c) / 2;
    $area = sqrt($s * ($s - $a) * ($s - $b) * ($s - $c));

    return $area;
}
public function getPeri(){

    $a = $this -> ladoA;
    $b = $this -> ladoB;
    $c = $this -> ladoC;

    $peri = $a + $b + $c;

    return $peri;
}
} 

$triang = new Triangulo(5, 1, 5);
echo "El area del triangulo es de " . round($triang->getArea()) . " y su perimetro es de " . $triang->getPeri();

?>