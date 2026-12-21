<?php require_once "dijelovi/funkcije.php"; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sentinel Sigurnost — informacijska sigurnost za tvrtke i škole</title>
<meta name="description" content="Sentinel Sigurnost pruža procjenu rizika, sigurnosne analize web stranica i edukacije iz informacijske sigurnosti za tvrtke i škole.">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php

include "header.php";
?>
<main>

  <section class="hero">
    <div class="container">
      <div>
        <span class="badge-inline">Informacijska sigurnost</span>
        <h1>Štitimo vaše podatke prije nego što netko drugi dođe do njih.</h1>
        <p class="lead">Sentinel Sigurnost pomaže tvrtkama i školama u Hrvatskoj da prepoznaju sigurnosne rizike, zaštite svoje sustave i educiraju zaposlenike — prije nego što napad postane problem.</p>
        <div class="hero-actions">
          <a href="usluge.html" class="btn btn-primary">Pogledajte usluge</a>
          <a href="kontakt.html" class="btn btn-outline">Zatražite ponudu</a>
        </div>
      </div>
      <div class="hero-art">
        <img src="images/hero-shield.svg" alt="Ilustracija štita koji predstavlja digitalnu zaštitu" width="360" height="360">
      </div>
    </div>
    <div class="container">
      <div class="stat-row">
        <div class="stat">
          <b>120+</b>
          <span>obrađenih sigurnosnih slučajeva</span>
        </div>
        <div class="stat">
          <b>50+</b>
          <span>tvrtki i ustanova koje nam vjeruju</span>
        </div>
        <div class="stat">
          <b>7</b>
          <span>godina iskustva u struci</span>
        </div>
      </div>
    </div>
  </section>
  
<p><?= pozdravPremaSatu((int) date("G")) ?></p>
<?php
$misljenja = [
    ["ime" => "Ana K.", "tekst" => "Brza i stručna usluga.", "ocjena" => 5],
    ["ime" => "Marko P.", "tekst" => "Vrlo zadovoljni suradnjom.", "ocjena" => 4],
    ["ime" => "Ivana B.", "tekst" => "Dobra podrška, malo smo čekali.", "ocjena" => 3],
];

foreach ($misljenja as $m) {
    echo "<p>„{$m['tekst']}” – {$m['ime']}<br>";
    for ($i = 1; $i <= 5; $i++) {
        echo $i <= $m["ocjena"] ? "★" : "☆";
    }
    echo "</p>";
}
?>

  <section class="section">
    <div class="container">
      <div class="section-head">
        <h2>Čime se bavimo</h2>
        <p>Od procjene rizika do edukacije zaposlenika — pomažemo vam da razumijete gdje ste ranjivi i kako to riješiti, jasnim jezikom bez nepotrebnog žargona.</p>
      </div>
      <div class="grid grid--3">
        <div class="card">
          <div class="icon-badge" aria-hidden="true">🛡</div>
          <h3>Procjena rizika</h3>
          <p>Analiziramo vaše sustave i procese te utvrđujemo gdje postoje sigurnosni propusti prije nego što ih netko iskoristi.</p>
        </div>
        <div class="card">
          <div class="icon-badge" aria-hidden="true">🔎</div>
          <h3>Sigurnosna analiza web stranica</h3>
          <p>Provjeravamo vašu web stranicu ili aplikaciju na ranjivosti koje bi mogle ugroziti podatke vaših korisnika.</p>
        </div>
        <div class="card">
          <div class="icon-badge" aria-hidden="true">🎓</div>
          <h3>Edukacija</h3>
          <p>Održavamo radionice za zaposlenike i učenike o prepoznavanju phishing napada i sigurnom ponašanju na internetu.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--alt">
    <div class="container">
      <div class="grid grid--2" style="align-items:center;">
        <div>
          <h2>Zašto Sentinel Sigurnost?</h2>
          <p>Ne prodajemo strah — objašnjavamo rizike jasno i predlažemo rješenja koja imaju smisla za vaš proračun i vašu tvrtku. Svaki nalaz dolazi s konkretnim koracima za popravak, ne samo popisom problema.</p>
          <p><a href="o-nama.html">Saznajte više o timu i našem pristupu →</a></p>
        </div>
        <div class="card">
          <h3>Prijavite se na naš newsletter</h3>
          <p>Obavijestit ćemo vas o najnovijim istraživanjima vezanim uz cyber napade — koji je napad u pitanju, tko ga provodi i kako se zaštititi.</p>
          <form class="newsletter-form" novalidate>
            <div class="form-field" style="flex:1 1 220px; margin-bottom:0;">
              <label for="newsletter-email-home" class="visually-hidden" style="display:block;">E-mail adresa</label>
              <input type="email" id="newsletter-email-home" name="email" placeholder="vasa.adresa@gmail.com" required autocomplete="email">
            </div>
            <button type="submit" class="btn btn-primary">Prijavi me</button>
            <p class="form-status" role="status" aria-live="polite"></p>
          </form>
          <p class="form-hint">Vašu e-mail adresu nikada ne prodajemo niti dijelimo trećim stranama. Pogledajte <a href="pravne-informacije.html#politika-privatnosti">Politiku privatnosti</a>.</p>
        </div>
      </div>
    </div>
  </section>

  <?php
  echo "Zadnja izmjena je bila 6.10.2026.";
  ?>

</main>
<?php
include "footer.php";
?>
<script src="js/script.js"></script>
</body>
</html>
