<?php
// TSD-4RT | FM | 21.12.2026.
const PDV = 0.25;

function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

function zvjezdice($ocjena, $najvise = 5) {
    $tekst = "";
    for ($i = 1; $i <= $najvise; $i++) {
        $tekst .= $i <= $ocjena ? "★" : "☆";
    }
    return $tekst;
}

function jeOtvoreno($dan, $sat) {
    if ($dan <= 5) {
        return $sat >= 8 && $sat < 16;
    }
    return $dan === 6 && $sat >= 9 && $sat < 13;
}

function pozdravPremaSatu($sat) {
    if ($sat < 12) return "Dobro jutro";
    if ($sat < 18) return "Dobar dan";
    return "Dobra večer";
}

function tablicaIzNiza($redci) {
    if (empty($redci)) return "";
    $html = "<table><tr>";
    foreach (array_keys($redci[0]) as $kljuc) {
        $html .= "<th>" . htmlspecialchars($kljuc) . "</th>";
    }
    $html .= "</tr>";
    foreach ($redci as $redak) {
        $html .= "<tr>";
        foreach ($redak as $vrijednost) {
            $html .= "<td>" . htmlspecialchars($vrijednost) . "</td>";
        }
        $html .= "</tr>";
    }
    return $html . "</table>";
}
?>