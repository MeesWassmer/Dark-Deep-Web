<?php
// contact_verwerk.php - Verwerkt het contactformulier

$bericht = "";
$fout = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $naam      = htmlspecialchars(trim($_POST["naam"]));
    $email     = htmlspecialchars(trim($_POST["email"]));
    $onderwerp = htmlspecialchars(trim($_POST["onderwerp"]));
    $tekst     = htmlspecialchars(trim($_POST["bericht"]));

    if (empty($naam) || empty($email) || empty($tekst)) {
        $fout = "Vul alle verplichte velden in!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fout = "Voer een geldig e-mailadres in.";
    } else {
        // Stuur e-mail: mail("jouwemail@example.com", $onderwerp, $tekst, "From: " . $email);
        $bericht = "Bericht ontvangen van: $naam";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" />
    <title>Bericht verstuurd - Dark & Deep Web</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
    <h1>// DARK/DEEP WEB</h1>
    <p>HET VERBORGEN INTERNET — UITGELEGD</p>
</header>
<nav>
    <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="verschil.html">Deep vs Dark Web</a></li>
        <li><a href="hoe-werkt-het.html">Hoe werkt het?</a></li>
        <li><a href="geschiedenis.html">Geschiedenis</a></li>
        <li><a href="gevaren.html">Gevaren &amp; Ethiek</a></li>
        <li><a href="media.html">Media</a></li>
        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>
<main>
    <div class="section" data-label="[ RESULTAAT ]">
        <?php if (!empty($fout)): ?>
            <h2>Fout</h2>
            <p style="color:var(--rood);">&#10007; <?php echo $fout; ?></p>
            <br><a href="contact.html" style="color:var(--groen);">&lt; Terug naar formulier</a>
        <?php elseif (!empty($bericht)): ?>
            <h2>Verzonden</h2>
            <p style="color:var(--groen);">&#10003; <?php echo $bericht; ?>. We nemen contact op.</p>
            <br><a href="index.html" style="color:var(--groen);">&lt; Terug naar home</a>
        <?php endif; ?>
    </div>
</main>
<footer>
    <p>&copy; 2025 DARK &amp; DEEP WEB &mdash; <span>GEMAAKT DOOR J.D.</span> | ALLE RECHTEN VOORBEHOUDEN</p>
</footer>
</body>
</html>
