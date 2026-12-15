<?php
// TSD-4RT | Filip Milais | 27.10.2026.


var_dump(7 / 2);
var_dump(8 / 2);      
var_dump("5" + 3);    
var_dump("5" . 3);    
var_dump(17 % 5);  


$minuteUkupno = 135;
$sati = intdiv($minuteUkupno, 60);
$minute = $minuteUkupno % 60;
echo "<p>Trajanje edukacije: " . $sati . " h " . $minute . " min</p>";


$nazivTvrtke = "Sigurna Mreža d.o.o.";

echo "<p>Duljina sa strlen: " . strlen($nazivTvrtke) . "</p>";
echo "<p>Duljina s mb_strlen: " . mb_strlen($nazivTvrtke) . "</p>";
echo "<p>Velika slova sa strtoupper: " . strtoupper($nazivTvrtke) . "</p>";
echo "<p>Velika slova s mb_strtoupper: " . mb_strtoupper($nazivTvrtke) . "</p>";
?>