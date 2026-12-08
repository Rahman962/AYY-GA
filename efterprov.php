<?php
session_start();

$titel = "Efterprov";
$sida = "efterprov.php";
$k = "quiz_efterprov";
$text = "10 nya ord, lika svåra som i snabbprovet. Gör det efter övningarna.";
$info = "10 frågor · ca 5 min";
$tipsInnan = [];

$fragor = [
    ["fraga" => 'Vad betyder "enträgen"?', "alternativ" => ["Tyst", "Glad", "Ihärdig, påstridig", "Likgiltig"], "ratt" => 2, "tips" => "Enträgen = som ber om något om och om igen."],
    ["fraga" => 'Vad betyder "förmoda"?', "alternativ" => ["Anta, tro", "Veta säkert", "Förneka", "Glömma"], "ratt" => 0, "tips" => "Förmoda = tro något utan att vara helt säker."],
    ["fraga" => 'Vad betyder "ogenomtränglig"?', "alternativ" => ["Genomskinlig", "Omöjlig att ta sig igenom", "Tunn", "Lätt"], "ratt" => 1, "tips" => "o- + genomtränga + -lig = som man inte kan tränga igenom."],
    ["fraga" => 'Vad betyder "tillmötesgående"?', "alternativ" => ["Ovänlig", "Trög", "Tjänstvillig, medgörlig", "Rädd"], "ratt" => 2, "tips" => "Gå någon till mötes = vara villig att hjälpa eller kompromissa."],
    ["fraga" => 'Vad betyder "underlåta"?', "alternativ" => ["Utföra", "Skynda", "Beundra", "Avstå från att göra"], "ratt" => 3, "tips" => "Underlåta = låta bli att göra något man borde."],
    ["fraga" => 'Vad betyder "överhängande"?', "alternativ" => ["Avlägsen", "Nära förestående, hotande", "Gammal", "Omöjlig"], "ratt" => 1, "tips" => "Något som hänger över oss och snart kan falla, till exempel en fara."],
    ["fraga" => 'Vad betyder "motsträvig"?', "alternativ" => ["Bångstyrig, ovillig", "Villig", "Svag", "Glad"], "ratt" => 0, "tips" => "mot- = emot. Motsträvig = någon som streckar emot."],
    ["fraga" => 'Vad betyder "framhärda"?', "alternativ" => ["Ge upp", "Börja om", "Envist fortsätta", "Vila"], "ratt" => 2, "tips" => "Framhärda = hålla fast vid något trots motstånd."],
    ["fraga" => 'Vad betyder "förbise"?', "alternativ" => ["Granska noga", "Minnas", "Visa", "Inte lägga märke till"], "ratt" => 3, "tips" => "för- kan betyda \"fel\". Förbise = se fel eller missa."],
    ["fraga" => 'Vad betyder "påkostad"?', "alternativ" => ["Billig", "Dyrbart utförd", "Gammal", "Enkel"], "ratt" => 1, "tips" => "Påkostad = man har lagt mycket pengar på den."],
];

$antal = count($fragor);

if (isset($_GET["start"])) {
    $_SESSION[$k] = ["nr" => 0, "poang" => 0, "svarat" => false, "valt" => null];
    header("Location: $sida");
    exit;
}

$S = $_SESSION[$k] ?? null;

if ($S !== null && isset($_POST["svar"]) && !$S["svarat"] && $S["nr"] < $antal) {
    $S["valt"] = (int) $_POST["svar"];
    $S["svarat"] = true;
    if ($S["valt"] === $fragor[$S["nr"]]["ratt"]) {
        $S["poang"]++;
    }
    $_SESSION[$k] = $S;
}

if ($S !== null && isset($_POST["nasta"]) && $S["svarat"]) {
    $S["nr"]++;
    $S["svarat"] = false;
    $S["valt"] = null;
    $_SESSION[$k] = $S;

    if ($S["nr"] >= $antal && isset($_SESSION["namn"])) {
        $rad = $_SESSION["namn"] . ";" . date("Y-m-d H:i") . ";" . $titel . ";" . $S["poang"] . ";" . $antal . "\n";
        file_put_contents("resultat.txt", $rad, FILE_APPEND);
    }
    header("Location: $sida");
    exit;
}

$startad = $S !== null;
$klar = $startad && $S["nr"] >= $antal;
?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titel ?> – AYY-HP</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body>

    <header class="site-header">
        <a class="logo" href="index.html">AYY-HP</a>

        <svg class="menu-icon" onclick="toggleMenu()" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 16 16">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="m2.75 12.25h10.5m-10.5-4h10.5m-10.5-4h10.5" />
        </svg>

        <nav class="main-nav" id="mainNav">
            <a href="index.html">Övningar</a>
            <a href="resultat.php">Resultat</a>
            <a href="tips.html">Tips</a>
            <a class="btn btn-outline" href="login.php">Logga in</a>
        </nav>
    </header>

    <section class="page-intro">
        <div class="page-intro-content">
            <h1 class="page-title"><?= $titel ?></h1>
            <p class="page-text"><?= $text ?></p>
        </div>
    </section>

    <nav class="category-nav">
        <a class="category-link" href="index.html">Alla</a>
        <a class="category-link" href="snabbprov.php">Snabbprov</a>
        <a class="category-link" href="prefix.php">Prefix</a>
        <a class="category-link" href="suffix.php">Suffix</a>
        <a class="category-link" href="synonymer.php">Synonymer</a>
        <a class="category-link active" href="efterprov.php">Efterprov</a>
    </nav>

    <main>
        <?php if ($klar): ?>
            <div class="quiz-box">
                <h3 class="quiz-result-title">Resultat</h3>
                <?php
                $poang = $S["poang"];
                $procent = round(($poang / $antal) * 100);
                if ($procent == 100) {
                    $msg = "Perfekt! Du fick $poang av $antal rätt ($procent %).";
                } elseif ($procent >= 75) {
                    $msg = "Bra jobbat! Du fick $poang av $antal rätt ($procent %).";
                } elseif ($procent >= 50) {
                    $msg = "Okej resultat – $poang av $antal rätt ($procent %). Öva gärna mer.";
                } else {
                    $msg = "Du fick $poang av $antal rätt ($procent %). Titta på tipsen och öva mer!";
                }
                ?>
                <p class="quiz-desc"><?= $msg ?></p>
                <?php if (!isset($_SESSION["namn"])): ?>
                    <p class="quiz-desc">Du är inte inloggad, så resultatet sparades inte. <a href="login.php">Logga in här</a>.</p>
                <?php endif; ?>
                <a class="btn btn-primary" href="<?= $sida ?>?start=1">Gör om</a>
                <a class="btn btn-outline" href="resultat.php">Se mina resultat</a>
            </div>

        <?php elseif (!$startad): ?>
            <div class="quiz-box">
                <p class="quiz-info"><?= $info ?> · tips efter varje fråga</p>
                <p class="quiz-desc">Du får en fråga i taget. Välj ett alternativ och gå vidare till nästa.</p>
                <?php foreach ($tipsInnan as $t): ?>
                    <p class="quiz-tip"><?= htmlspecialchars($t) ?></p>
                <?php endforeach; ?>
                <?php if (!isset($_SESSION["namn"])): ?>
                    <p class="quiz-desc">Du är inte inloggad, så resultatet sparas inte. <a href="login.php">Logga in här</a>.</p>
                <?php endif; ?>
                <a class="btn btn-primary" href="<?= $sida ?>?start=1">Starta</a>
            </div>

        <?php else: ?>
            <?php
            $nr = $S["nr"];
            $svarat = $S["svarat"];
            $valt = $S["valt"];
            $q = $fragor[$nr];
            ?>
            <div class="quiz-box">
                <div class="quiz-progress">
                    <span>Fråga <?= $nr + 1 ?> av <?= $antal ?></span>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= round((($nr + ($svarat ? 1 : 0)) / $antal) * 100) ?>%;"></div>
                    </div>
                </div>

                <p class="quiz-question"><?= htmlspecialchars($q["fraga"]) ?></p>

                <?php if (!$svarat): ?>
                    <form method="post" class="quiz-options">
                        <?php foreach ($q["alternativ"] as $i => $t): ?>
                            <button type="submit" name="svar" value="<?= $i ?>" class="quiz-option-btn"><?= htmlspecialchars($t) ?></button>
                        <?php endforeach; ?>
                    </form>
                <?php else: ?>
                    <div class="quiz-options">
                        <?php foreach ($q["alternativ"] as $i => $t): ?>
                            <?php
                            $klass = "quiz-option-btn";
                            if ($i === $q["ratt"]) {
                                $klass .= " correct";
                            } elseif ($i === $valt) {
                                $klass .= " wrong";
                            } else {
                                $klass .= " dimmed";
                            }
                            ?>
                            <button type="button" class="<?= $klass ?>" disabled><?= htmlspecialchars($t) ?></button>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($valt === $q["ratt"]): ?>
                        <p class="quiz-feedback ok">Rätt!</p>
                    <?php else: ?>
                        <p class="quiz-feedback fail">Fel!</p>
                    <?php endif; ?>
                    <p class="quiz-tip">Tänk på: <?= htmlspecialchars($q["tips"]) ?></p>

                    <form method="post" class="quiz-nav">
                        <button type="submit" name="nasta" value="1" class="btn btn-primary">
                            <?= ($nr + 1 >= $antal) ? "Se resultat" : "Nästa fråga" ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="footer-banner">
            <div>
                <h3>Håll koll på din utveckling.</h3>
                <p>Se dina sparade resultat och jämför snabbprov och efterprov.</p>
            </div>
            <a class="btn btn-primary" href="resultat.php">Se resultat</a>
        </div>

        <div class="footer-bottom">
            <span class="logo">AYY-HP</span>
            <a href="login.php">Logga in</a>
            <p>Skolprojekt av Yaman, Yacoub, Abdulrahamn</p>
        </div>
    </footer>

</body>

</html>