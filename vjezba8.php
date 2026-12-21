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


