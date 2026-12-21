<?php require_once "dijelovi/funkcije.php"; ?>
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

<?php
function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena * (1 + $stopa);
}

function trajanje($minute) {
    $h = intdiv($minute, 60);
    $min = $minute % 60;
    return $h > 0 ? "$h h $min min" : "$min min";
}
?>