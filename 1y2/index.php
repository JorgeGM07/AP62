<!DOCTYPE html>
<head></head>

<body>

<?php


class Animal {
    protected $nombre;

    // Constructor del padre
    public function __construct($nombre){
        $this->nombre = $nombre;
    }

    public function hacerSonido(){
        return "Sonido genérico";
    }

    public function presentacion(){
        return "Soy un animal llamado " . $this->nombre;
    }
}

class Perro extends Animal {

    public function __construct($nombre){
        parent::__construct($nombre);
    }

    public function presentacion(){
        return "Soy un perro llamado " . $this->nombre;
    }

    public function hacerSonido(){
        return "Guau";
    }
}

class Gato extends Animal {

    public function __construct($nombre){
        parent::__construct($nombre);
    }

    public function presentacion(){
        return "Soy un gato llamado " . $this->nombre;
    }

    public function hacerSonido(){
        return "Miau";
    }
}

$perro = new Perro("Noa");
$gato = new Gato("Patricio");

echo $perro->presentacion() . "<br>";
echo $perro->hacerSonido() . "<br><br>";

echo $gato->presentacion() . "<br>";
echo $gato->hacerSonido();

?>

</body>