<!DOCTYPE html>
<?php
// TSD-4RT | FM | 20. 12. 2026.
?>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 8</title>
</head>
<body>
<h2>A1</h2>
<?php
$dani = ["ponedjeljak", "utorak", "srijeda", "četvrtak", "petak", "subota", "nedjelja"];

echo "<p>Prvi dan u tjednu je " . $dani[0] . ", a zadnji " . $dani[count($dani) - 1] . ".</p>";

echo "<p>";
for ($i = 0; $i < count($dani); $i++) {
    echo $dani[$i] . " ";
}
echo "</p>";
?>

<h2>A2</h2>
<ol>
  <?php foreach ($dani as $d) echo "<li>$d</li>"; ?>
</ol>

<h2>B1</h2> 

<?php 

$tvrtka = ["naziv" => "Sentinel Sigurnost", "grad" => "Zagreb", "godinaOsnutka" => 2026]; 

 
 

echo "<p>" . $tvrtka["naziv"] . " iz grada " . $tvrtka["grad"] . " radi od " . $tvrtka["godinaOsnutka"] . ".</p>"; 

 
 

$tvrtka["email"] = "info@sentinelsigurnost.hr"; 

 
 

echo "<ul>"; 

foreach ($tvrtka as $k => $v) { 

    echo "<li>$k: $v</li>"; 

} 

echo "</ul>"; 

?> 

 
 

<h2>B2</h2> 

<table> 

  <tr><th>Usluga</th><th>Cijena</th></tr> 

  <?php 

  $usluge = [ 

      ["naziv" => "Procjena rizika", "cijena" => 450], 

      ["naziv" => "Sigurnosna analiza", "cijena" => 1280], 

      ["naziv" => "Edukacija zaposlenika", "cijena" => 300], 

  ]; 

 
 

  $ukupno = 0; 

  $brojJeftinih = 0; 

  $max = $usluge[0]; 

 
 

  foreach ($usluge as $u) { 

      echo "<tr><td>{$u['naziv']}</td><td>{$u['cijena']} €</td></tr>"; 

      $ukupno += $u["cijena"]; 

      if ($u["cijena"] < 500) $brojJeftinih++; 

      if ($u["cijena"] > $max["cijena"]) $max = $u; 

  } 

  ?> 

</table> 

<p>Zbroj svih cijena je <?= $ukupno ?> €.</p> 

<p>Najskuplja je <?= $max["naziv"] ?> (<?= $max["cijena"] ?> €).</p> 

<p>Ispod 500 € stoje <?= $brojJeftinih ?> usluge.</p> 

 
 

<h2>B3</h2> 

<?php 

$ocjene = [4, 5, 3, 5, 2]; 

echo "<p>Prosjek: " . number_format(array_sum($ocjene) / count($ocjene), 2, ",", ".") . "</p>"; 

 
 

rsort($ocjene); 

echo "<p>Od najveće do najmanje: " . implode(", ", $ocjene) . "</p>"; 

?> 

<ul> 

  <?php foreach (explode(",", "HTML,CSS,PHP,SQL") as $jezik) echo "<li>$jezik</li>"; ?> 

</ul> 

</body> 

</html> 

