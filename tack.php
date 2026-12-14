<?php
// Läs datan. Nyckeln i $_POST är fältets name-attribut.
// ?? '' ger en tom text om fältet saknas (tex. om man öppnar sidan direkt).
$name    = trim($_POST["name"] ?? "");
$email   = trim($_POST["email"] ?? "");
$source  = $_POST["source"] ?? "";
$type    = $_POST["type"] ?? "";
$message = trim($_POST["message"] ?? "");
$copy    = isset($_POST["copy"]);
$hasData = ($name !== "" && $email !== "");
?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tack – Sara M</title>
  <meta name="description" content="Tack för ditt meddelande till Sara M.">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#main-content">Hoppa till huvudinnehållet</a>

  <header class="site-header">
    <p class="site-header__logo">Sara M</p>

    <!-- JS: när knappen används ska menyn (target "menu") visas eller döljas.
         aria-expanded ska växla mellan "true" och "false". -->
    <button type="button" class="site-header__toggle"
            aria-controls="main-menu" aria-expanded="false"
            data-js-action="toggle"
            data-menu="main">
      Meny
    </button>

    <nav class="site-header__nav" id="main-menu" aria-label="Huvudmeny" data-js-target="menu">
      <ul class="site-header__list">
        <li class="site-header__item"><a class="site-header__link" href="index.html">Om mig</a></li>
        <li class="site-header__item"><a class="site-header__link" href="kompetenser.html">Kompetenser</a></li>
        <li class="site-header__item"><a class="site-header__link" href="projekt.html">Projekt</a></li>
        <li class="site-header__item"><a class="site-header__link" href="utbildning.html">Utbildning och erfarenhet</a></li>
        <li class="site-header__item"><a class="site-header__link" href="referenser.html">Referenser</a></li>
        <li class="site-header__item"><a class="site-header__link" href="kontakt.html">Kontakt</a></li>
      </ul>
    </nav>
  </header>

  <main class="thanks" id="main-content">
    <?php if ($hasData): ?>
      <h1 class="thanks__title">Tack!</h1>
      <p class="thanks__text">
        Hej <?php echo htmlspecialchars($name); ?>, tack för ditt meddelande.
        Du valde ämnet <?php echo htmlspecialchars($type); ?> och hittade portfolion via
        <?php echo htmlspecialchars($source); ?>.
      </p>
      <p class="thanks__text">Ditt meddelande: <?php echo htmlspecialchars($message); ?></p>
      <p class="thanks__text">Jag svarar till <?php echo htmlspecialchars($email); ?>.</p>
      <?php if ($copy): ?>
        <p class="thanks__text">Du har bett om en kopia på meddelandet.</p>
      <?php endif; ?>
    <?php else: ?>
      <h1 class="thanks__title">Något saknas</h1>
      <p class="thanks__text">Fyll i formuläret på sidan <a class="thanks__link" href="kontakt.html">Kontakt</a>.</p>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <p class="site-footer__text">© 2026 Sara M – Portfolio</p>
  </footer>
</body>
</html>