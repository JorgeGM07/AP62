<!DOCTYPE html>
<head></head>

<body>

<?php

class Animal {
    protected $nombre;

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

?>

</body>