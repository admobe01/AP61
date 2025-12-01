<?php

Class Complex {

    private $Numero1;
    private $Numero2;

    public function __construct($num1, $num2){

        $this -> $Numero1 = $num1;
        $this -> $Numero2 = $num2;

    }

public function OperacionSuma(){

return ($Numero1 + $Numero2);

}

public function OperacionResta(){

    return (abs($Numero1 + $Numero2));
}

public function OperacionProducto(){

    return ($Numero1 * $Numero2);
}

public function 
}

$numeros = new Complex(2,3);

?>