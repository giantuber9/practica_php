<?php
$a = 8;
$b = 10;
$c = 6;
function mayorDeTres($a, $b, $c){
    if ($a > $b && $a > $c){
        return $a;
    } elseif ($b > $a && $b > $c) {
        return $b;
    } else {
        return $c;
    }
}
echo "El número más grande es: " . mayorDeTres($a, $b, $c);
?>