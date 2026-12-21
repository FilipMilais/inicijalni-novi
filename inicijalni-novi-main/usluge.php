<?php require_once "dijelovi/funkcije.php"; ?>
<?php
$cijena = 12;
$popust = 10;
?>
<!DOCTYPE html>
<?php
// TSD-4RT | FM | 15.10.2026.ž
$naziv1 = "Procjena rizika";
$cijena1 = "450 eura";

$naziv2 = "Sigurnosna analiza";
$cijena2 = "780 eura";

$naziv3 = "Edukacija zaposlenika";
$cijena3 = "300 eura";
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Usluge | SigurnaMreža d.o.o.</title>
</head>
<body>

    <?php require "dijelovi/zaglavlje.php"; ?>

    <main>
        <h1>Naše usluge</h1>
        <table>
            <tr>
                <th>Paket</th>
                <th>Cijena</th>
            </tr>
            <tr>
                <td><?php echo $naziv1; ?></td>
                <td><?php echo $cijena1; ?></td>
            </tr>
            <tr>
                <td><?php echo $naziv2; ?></td>
                <td><?php echo $cijena2; ?></td>
            </tr>
            <tr>
                <td><?php echo $naziv3; ?></td>
                <td><?php echo $cijena3; ?></td>
            </tr>
        </table>
    </main>

    <?php include "dijelovi/podnozje.php"; ?>

</body>
</html>
?>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usluge i cjenik — Sentinel Sigurnost</title>
<meta name="description" content="Pregled usluga informacijske sigurnosti: procjena rizika, sigurnosna analiza, penetracijsko testiranje i edukacija — s jasnim cjenikom.">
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
      <li><a href="usluge.html" aria-current="page">Usluge</a></li>
      <li><a href="blog.html">Novosti</a></li>
      <li><a href="kontakt.html">Kontakt</a></li>
    </ul>
  </nav>
</header>

<main>

  <section class="section section--ink" style="padding-bottom:48px;">
    <div class="container">
      <span class="badge-inline" style="background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.25); color:#C9CEDA;">Usluge</span>
      <h1>Usluge prilagođene vašem sustavu i vašem proračunu</h1>
      <p class="lead">Bilo da vodite tvrtku koja tek počinje razmišljati o sigurnosti ili školu koja želi educirati učenike o sigurnom internetu — imamo uslugu koja odgovara.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="grid grid--2">

        <div class="card">
          <div class="icon-badge" aria-hidden="true">🛡</div>
          <h3>Procjena rizika informacijske sigurnosti</h3>
          <p>Sveobuhvatan pregled vaših sustava, procesa i postupanja s podacima. Rezultat je izvještaj s jasno rangiranim rizicima i konkretnim preporukama za njihovo smanjenje.</p>
        </div>

        <div class="card">
          <div class="icon-badge" aria-hidden="true">🔎</div>
          <h3>Sigurnosna analiza web stranica i aplikacija</h3>
          <p>Provjeravamo vašu web stranicu ili aplikaciju na uobičajene i napredne ranjivosti (npr. propuste u autentifikaciji, nesigurno rukovanje podacima) prije nego što ih netko zloupotrijebi.</p>
        </div>

        <div class="card">
          <div class="icon-badge" aria-hidden="true">🧪</div>
          <h3>Penetracijsko testiranje</h3>
          <p>Simuliramo stvaran napad na vaš sustav u kontroliranim uvjetima kako bismo otkrili slabe točke prije stvarnih napadača.</p>
        </div>

        <div class="card">
          <div class="icon-badge" aria-hidden="true">🎓</div>
          <h3>Edukacija zaposlenika i učenika</h3>
          <p>Praktične radionice o prepoznavanju phishing poruka, sigurnim lozinkama i osnovama digitalne higijene — prilagođene tvrtkama i školama.</p>
        </div>

      </div>
    </div>
  </section>

  <section class="section section--alt">
    <div class="container">
      <div class="section-head">
        <h2>Cjenik</h2>
        <p>Okvirne cijene za naše najtraženije usluge. Konačna cijena ovisi o opsegu i složenosti sustava koji se analizira, pa vam nakon kratkog razgovora šaljemo točnu ponudu.</p>
      </div>

      <div class="price-table-wrap">
        <table class="price-table">
          <caption>Cijene su izražene u eurima (€) i ne uključuju PDV.</caption>
          <thead>
            <tr>
              <th scope="col">Usluga</th>
              <th scope="col">Jedinica</th>
              <th scope="col">Cijena</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Procjena rizika informacijske sigurnosti</td>
              <td>po tvrtki, paušalno</td>
              <td class="price">od 350 €</td>
            </tr>
            <tr>
              <td>Sigurnosna analiza web stranice ili aplikacije</td>
              <td>po aplikaciji / stranici</td>
              <td class="price">od 250 €</td>
            </tr>
            <tr>
              <td>Penetracijsko testiranje sustava</td>
              <td>po sustavu</td>
              <td class="price">od 600 €</td>
            </tr>
            <tr>
              <td>Edukacija zaposlenika (radionica u tvrtki)</td>
              <td>po satu</td>
              <td class="price">80 €</td>
            </tr>
            <tr>
              <td>Edukacija za škole (predavanje učenicima)</td>
              <td>po satu</td>
              <td class="price">60 €</td>
            </tr>
          </tbody>
        </table>
      </div>
      <p class="price-note">Za tvrtke kojima je potrebna kombinacija više usluga (npr. procjena rizika + edukacija) izrađujemo paketnu ponudu s popustom. Javite nam se putem <a href="kontakt.html">kontakt forme</a> za točan izračun.</p>
    </div>
  </section>

  <table>
  <tr><th>Broj računala</th><th>Mjesečno</th></tr>
  <?php
  for ($i = 5; $i <= 50; $i += 5) {
      $iznos = $i * $cijena;
      $klasa = "";
      if ($i >= 20) {
          $iznos = $iznos * (1 - $popust / 100);
          $klasa = "popust";
      }
      echo "<tr class='$klasa'><td>$i</td><td>" . number_format($iznos, 2, ",", ".") . " €</td></tr>";
  }
  ?>
</table>

  <section class="section">
    <div class="container" style="text-align:center;">
      <h2>Niste sigurni koja vam usluga treba?</h2>
      <p style="margin:0 auto 1.5rem;">Pošaljite nam kratak opis vaše situacije, a mi ćemo predložiti najbolje rješenje za vaš proračun.</p>
      <a href="kontakt.html" class="btn btn-primary">Kontaktirajte nas</a>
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
