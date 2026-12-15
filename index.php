<?php
session_start();
require_once 'auth.php';

if (isset($_GET["uitloggen"])) {
    session_unset();
    session_destroy();

    if (file_exists("inloggen.php")) {
        header("Location: inloggen.php");
    } else {
        header("Location: index.php");
    }
    exit;
}


if (!isset($_SESSION["user_id"])) {
    if (file_exists("inloggen.php")) {
        header("Location: inloggen.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$student = [
    "naam" => "Mijn ontwikkeling",
    "opleiding" => "Executieve functies – Mijn opleiding",
    "gemiddelde" => "3,6",
    "meetmoment" => "2 / 3",
];

$functies = [
    ["naam" => "Reactie-inhibitie", "score" => 4.0, "kleur" => "groen"],
    ["naam" => "Werkgeheugen", "score" => 3.0, "kleur" => "geel"],
    ["naam" => "Emotieregulatie", "score" => 3.0, "kleur" => "geel"],
    ["naam" => "Volgehouden aandacht", "score" => 4.0, "kleur" => "groen"],
    ["naam" => "Taakinitiatie", "score" => 4.0, "kleur" => "groen"],
    ["naam" => "Planning", "score" => 2.0, "kleur" => "oranje"],
    ["naam" => "Organisatie", "score" => 4.0, "kleur" => "groen"],
    ["naam" => "Timemanagement", "score" => 2.0, "kleur" => "oranje"],
    ["naam" => "Doorzettingsvermogen", "score" => 4.0, "kleur" => "groen"],
    ["naam" => "Flexibiliteit", "score" => 4.0, "kleur" => "groen"],
    ["naam" => "Metacognitie", "score" => 3.0, "kleur" => "geel"],
];

$status = $_SESSION["status"] ?? "leerling";

$pagina = $_GET["pagina"] ?? "Home";
$menu = ["Home", "Vragenlijst", "Mijn resultaten", "Ontwikkeling", "Klasoverzicht", "Studenten", "Interventies", "Rapportages"];
$icons = ["⌂", "▤", "▥", "↗", "♟", "♟", "◎", "▤"];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executieve Functies | Deltion College</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="?pagina=Home" aria-label="Deltion College - naar de homepagina">
        <img src="fotos/deltion_logo.png" alt="Deltion College">
    </a>
    <div class="header-title">
        <h1>Executieve Functies</h1>
        <p>Ontwikkelplatform voor de militaire opleiding</p>
    </div>
    <div class="header-tools">
        <div class="tool"><span class="tool-icon">◎</span><strong>Meten</strong><small>Zelfbeoordeling<br>(3 meetmomenten)</small></div>
        <div class="tool"><span class="tool-icon">▥</span><strong>Analyseren</strong><small>Inzicht in scores<br>en ontwikkeling</small></div>
    </div>
</header>
<main class="<?= $pagina === 'vragenlijst' ? 'scrollable' : '' ?>">

<div class="app">
    <aside class="sidebar">
        <div class="side-brand"><span class="shield">◆</span><strong>Executieve<br>Functies</strong></div>
        <nav>
            <?php foreach ($menu as $i => $item):
                if ($i <= 3): ?>
                    <a class="nav-link <?= $pagina === $item ? 'active' : '' ?>" href="?pagina=<?= urlencode($item) ?>">
                        <span class="nav-icon"><?= $icons[$i] ?></span><span><?= htmlspecialchars($item) ?></span>
                    </a>
                <?php elseif ($i > 3 && $i <= 7 && $status != "leerling"): ?>
                    <a class="nav-link <?= $pagina === $item ? 'active' : '' ?>" href="?pagina=<?= urlencode($item) ?>">
                        <span class="nav-icon"><?= $icons[$i] ?></span><span><?= htmlspecialchars($item) ?></span>
                    </a>
                <?php endif; ?>
                <?php if ($i === 3): ?><div class="nav-divider"></div>
                <?php endif; ?>
                <?php if ($i === 7 && $status != "leerling"): ?><div class="nav-divider"></div><?php endif; ?>
            <?php endforeach; ?>
        </nav>
        
        <?php if (file_exists("inloggen.php")): ?>
            <div style="padding: 0 8px 10px;">
                <a class="nav-link" href="?uitloggen=1">
                    <span class="nav-icon">⇥</span>
                    <span>Uitloggen</span>
                </a>
            </div>
        <?php endif; ?>
        <div style="padding: 0px 15px; color: #e4d8ef; font-size: 12px; line-height: 1.5;">
            Ingelogd als<br>
            <strong>
                <?= htmlspecialchars($_SESSION["voornaam"]) ?>
                <?= htmlspecialchars($_SESSION["achternaam"]) ?>
            </strong><br>
            <?= htmlspecialchars($_SESSION["status"]) ?>
        </div>
        <div class="sidebar-foot">
            DELTION COLLEGE<br>
            <small>Doorzetten loont</small>
        </div>
    </aside>

    <main class="main">
        <div class="crumb"><span class="user-symbol">●</span> Studentomgeving <span class="crumb-muted">– <?= htmlspecialchars($pagina) ?></span></div>

        <?php if ($pagina === "Home" || $pagina === "Mijn resultaten" || $pagina === "Ontwikkeling"): ?>
        <section class="dashboard">
            <div class="hero">
                <div class="hero-photo">
                    <div class="photo-overlay"></div>
                    <div class="hero-copy">
                        <p class="eyebrow">EXECUTIEVE FUNCTIES</p>
                        <h2><?= htmlspecialchars($student["naam"]) ?></h2>
                        <p><?= htmlspecialchars($student["opleiding"]) ?></p>
                        <div class="quick-stats">
                            <div class="stat-card"><span class="stat-icon star">☆</span><div><small>Mijn gemiddelde</small><strong><?= htmlspecialchars($student["gemiddelde"]) ?><em> / 4</em></strong></div></div>
                            <div class="stat-card"><span class="stat-icon calendar">▦</span><div><small>Meetmoment</small><strong><?= htmlspecialchars($student["meetmoment"]) ?><em><br>Tussenmeting</em></strong></div></div>
                        </div>
                    </div>
                </div>

                <section class="scores-card">
                    <h3>Mijn executieve functies</h3>
                    <?php foreach ($functies as $functie): ?>
                    <div class="score-row">
                        <span class="score-name"><?= htmlspecialchars($functie["naam"]) ?></span>
                        <div class="bar"><span class="<?= htmlspecialchars($functie["kleur"]) ?>" style="width: <?= ($functie["score"] / 4) * 100 ?>%"></span></div>
                        <strong><?= number_format($functie["score"], 1, ",", "") ?></strong>
                    </div>
                    <?php endforeach; ?>
                </section>
            </div>

            <aside class="right-column">
                <section class="chart-card">
                    <h3>Mijn ontwikkeling</h3>
                    <p class="muted">Score per meetmoment</p>
                    <div class="chart">
                        <div class="y-labels"><span>4,0</span><span>3,5</span><span>3,0</span><span>2,5</span><span>2,0</span></div>
                        <div class="chart-area">
                            <div class="grid-lines"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                            <svg viewBox="0 0 300 180" preserveAspectRatio="none" role="img" aria-label="Grafiek: score stijgt van 3 naar 4">
                                <polygon points="20,118 150,88 280,58 280,155 20,155" fill="rgba(111,65,154,.12)"/>
                                <polyline points="20,118 150,88 280,58" fill="none" stroke="#573184" stroke-width="3"/>
                                <circle cx="20" cy="118" r="6" fill="#573184"/><circle cx="150" cy="88" r="6" fill="#573184"/><circle cx="280" cy="58" r="6" fill="#573184"/>
                            </svg>
                        </div>
                    </div>
                    <div class="chart-labels"><span><b>M1</b><small>(Start)</small></span><span><b>M2</b><small>(Tussen)</small></span><span><b>M3</b><small>(Einde)</small></span></div>
                </section>

                <section class="insight-card strengths">
                    <span class="insight-icon">✓</span><div><h3>Mijn sterke punten</h3><ul><li>Doorzettingsvermogen</li><li>Reactie-inhibitie</li><li>Volgehouden aandacht</li></ul></div>
                </section>
                <section class="insight-card weaknesses">
                    <span class="insight-icon">◎</span><div><h3>Mijn zwakke punten</h3><ul><li>Planning</li><li>Timemanagement</li></ul></div>
                </section>
            </aside>
        </section>
        <?php elseif ($pagina === "Vragenlijst"): ?>
            <section class="simple-page">
                <div class="page-banner"></div>
                <span class="page-symbol">✦</span>
                <h2><?= htmlspecialchars($pagina) ?></h2>
                <?php include "vragenlijst.php"; ?>
            </section>
        <?php else: ?>
        <section class="simple-page">
            <div class="page-banner"></div>
            <span class="page-symbol">✦</span>
            <h2><?= htmlspecialchars($pagina) ?></h2>
            <p>Welkom bij <strong><?= htmlspecialchars($pagina) ?></strong>. Deze pagina is alvast aangemaakt als onderdeel van het dashboard.</p>
            <p class="hint">Gebruik het menu links om naar het dashboard terug te gaan. Je kunt deze pagina later verder invullen.</p>
            <a class="back-link" href="?pagina=Home">Terug naar Home</a>
        </section>
        <?php endif; ?>
        <footer>Executieve Functies <span>•</span> Deltion College <span>•</span> Demo-omgeving</footer>
    </main>
</div>
<script src="script.js"></script>
</body>
</html>
