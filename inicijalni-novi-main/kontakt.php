<?php require_once "dijelovi/funkcije.php"; ?>
<?php
date_default_timezone_set("Europe/Zagreb");
$dan = (int) date("N");
$sat = (int) date("G");

if ($dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno – radimo do 16:00";
    $klasa = "otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno – radimo do 13:00";
    $klasa = "otvoreno";
} else {
    $poruka = "Zatvoreno";
    $klasa = "zatvoreno";
}
?>
<!DOCTYPE html>
<?php
// TSD-4RT | FM | 15.10.2026.
?>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontakt — Sentinel Sigurnost</title>
<meta name="description" content="Kontaktirajte Sentinel Sigurnost putem forme, e-maila ili telefona.">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
  <nav class="nav">
    <a href="index.html" class="brand">
      <img src="images/logo-mark.svg" alt="" width="30" height="30">
      Sentinel Sigurnost
    </a>
    <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav">☰ Izbornik</button>
    <ul class="nav-links" id="primary-nav">
      <li><a href="index.html">Početna</a></li>
      <li><a href="o-nama.html">O nama</a></li>
      <li><a href="usluge.html">Usluge</a></li>
      <li><a href="blog.html">Novosti</a></li>
      <li><a href="kontakt.html" aria-current="page">Kontakt</a></li>
    </ul>
  </nav>
</header>

<main>

  <section class="section section--ink" style="padding-bottom:48px;">
    <div class="container">
      <span class="badge-inline" style="background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.25); color:#C9CEDA;">Kontakt</span>
      <h1>Javite nam se</h1>
      <p class="lead">Imate pitanje o našim uslugama ili želite ponudu? Ispunite formu ili nas kontaktirajte izravno.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="grid grid--2" style="align-items:start;">

        <div class="card">
          <h2 style="margin-bottom:1.2rem;">Kontakt forma</h2>
          <form id="contact-form" novalidate>

            <div class="form-field">
              <label for="ime">Ime <span class="required-mark">*</span></label>
              <input type="text" id="ime" name="ime" required placeholder="Vaše ime i prezime" autocomplete="name">
            </div>

            <div class="form-field">
              <label for="zaposlenici">Broj zaposlenika</label>
<select id="zaposlenici" name="zaposlenici">
  <?php for ($i = 10; $i <= 200; $i += 10) echo "<option value='$i'>$i</option>"; ?>
</select>

<label for="godina">Godina osnutka vaše tvrtke</label>
<select id="godina" name="godina">
  <?php for ($g = (int) date("Y"); $g >= 1990; $g--) echo "<option value='$g'>$g</option>"; ?>
</select>
              <label for="email">E-mail <span class="required-mark">*</span></label>
              <input
                type="email"
                id="email"
                name="email"
                required
                placeholder="ime.prezime@gmail.com"
                autocomplete="email"
                pattern="[^\s@]+@[^\s@]+\.[^\s@]+"
                title="Unesite ispravnu e-mail adresu, npr. ime.prezime@gmail.com">
              <p class="form-hint">Adresa mora sadržavati znak "@", npr. ime.prezime@gmail.com.</p>
            </div>

            <div class="form-field">
              <label for="poruka">Ostavite nam poruku <span class="required-mark">*</span></label>
              <textarea id="poruka" name="poruka" rows="5" required placeholder="Opišite ukratko vaš upit..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Pošalji upit</button>
            <p class="form-status" role="status" aria-live="polite"></p>
          </form>
        </div>

        <div>
          <h2>Podaci za kontakt</h2>
          <ul style="list-style:none; padding:0; margin:0 0 2rem;">
            <li style="margin-bottom:0.9rem;"><strong>Radno vrijeme:</strong><br>Ponedjeljak – petak, 8:00 – 16:00</li>
            <li style="margin-bottom:0.9rem;"><strong>E-mail:</strong><br><a href="mailto:info@sentinelsigurnost.hr">info@sentinelsigurnost.hr</a></li>
            <li style="margin-bottom:0.9rem;"><strong>Telefon:</strong><br><a href="tel:+38512345678">+385 1 234 5678</a></li>
            <li style="margin-bottom:0.9rem;"><strong>Adresa:</strong><br>Ilica 100, 10000 Zagreb, Hrvatska</li>
          </ul>
          <p class="form-hint">Odgovaramo na upite tijekom radnog vremena, obično u roku od jednog radnog dana.</p>
        </div>

      </div>
    </div>
  </section>

</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand" style="color:#fff; margin-bottom:0.8rem;">
          <img src="images/logo-mark.svg" alt="" width="26" height="26">
          Sentinel Sigurnost
        </div>
        <p>Informacijska sigurnost za tvrtke, ustanove i škole diljem Hrvatske.</p>
        <div class="social-links">
          <a href="https://www.facebook.com/" class="ext" target="_blank" rel="noopener noreferrer" aria-label="Sentinel Sigurnost na Facebooku (otvara se u novoj kartici)">f</a>
          <a href="https://www.instagram.com/" class="ext" target="_blank" rel="noopener noreferrer" aria-label="Sentinel Sigurnost na Instagramu (otvara se u novoj kartici)">ig</a>
          <a href="https://www.linkedin.com/" class="ext" target="_blank" rel="noopener noreferrer" aria-label="Sentinel Sigurnost na LinkedInu (otvara se u novoj kartici)">in</a>
        </div>
      </div>
      <div>
        <h4>Stranice</h4>
        <ul>
          <li><a href="o-nama.html">O nama</a></li>
          <li><a href="usluge.html">Usluge</a></li>
          <li><a href="blog.html">Novosti</a></li>
          <li><a href="kontakt.html">Kontakt</a></li>
        </ul>
      </div>
      <div>
        <h4>Pravno</h4>
        <ul>
          <li><a href="pravne-informacije.html#politika-privatnosti">Politika privatnosti</a></li>
          <li><a href="pravne-informacije.html#uvjeti-koristenja">Uvjeti korištenja</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontakt</h4>
        <ul>
          <li>Pon–Pet, 8:00–16:00</li>
          <li><a href="mailto:info@sentinelsigurnost.hr">info@sentinelsigurnost.hr</a></li>
          <table>
  <tr><th>Dan</th><th>Radno vrijeme</th></tr>
  <tr><td>Ponedjeljak – petak</td><td>8:00 – 16:00</td></tr>
  <tr><td>Subota</td><td>9:00 – 13:00</td></tr>
  <tr><td>Nedjelja</td><td>Zatvoreno</td></tr>
</table>
<p class="<?= $klasa ?>"><?= $poruka ?></p>
          <li><a href="tel:+38512345678">+385 1 234 5678</a></li>
          <li>Ilica 100, 10000 Zagreb</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; 2026 Sentinel Sigurnost d.o.o. Sva prava pridržana.</span>
      <span><a href="pravne-informacije.html">Politika privatnosti i Uvjeti korištenja</a></span>
    </div>
  </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>
