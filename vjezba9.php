<?php
// TSD-4RT | FM | 21.12.2026.
function kvadrat($broj) {
    return $broj * $broj;
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

echo kvadrat(7) . "<br>";           
echo kvadrat(kvadrat(2)) . "<br>";  
echo formatirajCijenu(1234.5);      
?>