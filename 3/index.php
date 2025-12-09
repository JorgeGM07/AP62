<!DOCTYPE html>
<head></head>

<body>

<?php

require 'autoload.php';

$perro = new Perro("Toby");
$gato  = new Gato("Uñitas");

echo $perro->presentacion() . ": " . $perro->hacerSonido() . "<br>";
echo $gato->presentacion() . ": " . $gato->hacerSonido();

?>

</body>