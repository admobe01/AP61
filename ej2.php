<?php
//def clase
class Average{
    //propiedades

    private $num1;
    private $num2;
    private $num3;

//constructor
    Public function __construct($A,$B,$C){

        $this -> num1 = $A;
        $this -> num2 = $B;
        $this -> num3 = $C;
    }

public function GetMed(){
        $a = $this -> num1;
        $b = $this -> num2;
        $c = $this -> num3;

    $med = ($a + $b + $c)/3;

return $med;
    }
}

//def objetos

$nume = new Average(10,150,20);

echo "La media es " . $nume -> GetMed();

echo var_dump($nume);

?>