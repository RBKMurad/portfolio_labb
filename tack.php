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

  <header class="top-bar">
    <p class="top-bar__brand">Sara M</p>

    <!-- JS: när knappen används ska funktionen toggleMenu() i script.js köras.
         Den visar eller döljer menyn (target "menu") och växlar
         aria-expanded mellan "true" och "false". -->
    <button type="button" class="top-bar__toggle"
            aria-controls="main-menu" aria-expanded="true"
            data-js-action="toggle-menu"
            data-menu="main">
      Meny
    </button>

    <nav class="main-menu" id="main-menu" aria-label="Huvudmeny" data-js-target="menu">
      <ul class="main-menu__links">
        <li class="main-menu__entry"><a class="main-menu__link" href="index.html">Om mig</a></li>
        <li class="main-menu__entry"><a class="main-menu__link" href="kompetenser.html">Kompetenser</a></li>
        <li class="main-menu__entry"><a class="main-menu__link" href="projekt.html">Projekt</a></li>
        <li class="main-menu__entry"><a class="main-menu__link" href="utbildning.html">Utbildning och erfarenhet</a></li>
        <li class="main-menu__entry"><a class="main-menu__link" href="referenser.html">Referenser</a></li>
        <li class="main-menu__entry"><a class="main-menu__link" href="kontakt.html">Kontakt</a></li>
      </ul>
    </nav>
  </header>

  <main class="content-area" id="main-content">
    <section class="thank-you">
    <?php if ($hasData): ?>
      <div class="page-heading">
        <h1 class="page-heading__title">Tack!</h1>
      </div>
      <p class="thank-you__message">
        Hej <?php echo htmlspecialchars($name); ?>, tack för ditt meddelande.
        Du valde ämnet <?php echo htmlspecialchars($type); ?> och hittade portfolion via
        <?php echo htmlspecialchars($source); ?>.
      </p>
      <p class="thank-you__message">Ditt meddelande: <?php echo htmlspecialchars($message); ?></p>
      <p class="thank-you__message">Jag svarar till <?php echo htmlspecialchars($email); ?>.</p>
      <?php if ($copy): ?>
        <p class="thank-you__message">Du har bett om en kopia på meddelandet.</p>
      <?php endif; ?>
    <?php else: ?>
      <div class="page-heading">
        <h1 class="page-heading__title">Något saknas</h1>
      </div>
      <p class="thank-you__message">Fyll i formuläret på sidan <a class="thank-you__link" href="kontakt.html">Kontakt</a>.</p>
    <?php endif; ?>
    </section>
  </main>

  <footer class="copyright-notice">
    <p class="copyright-notice__text">© 2026 Sara M – Portfolio</p>
  </footer>
</body>
</html>