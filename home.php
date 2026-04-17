<?php
$modules = [
    ['page' => 'xss-reflected', 'icon' => '💉', 'title' => 'XSS Reflected',    'desc' => 'Injection de script via paramètre URL. Le payload est immédiatement renvoyé dans la réponse.',  'severity' => 'high'],
    ['page' => 'xss-stored',    'icon' => '🗃️', 'title' => 'XSS Stored',       'desc' => 'Le payload est sauvegardé en base et exécuté pour chaque visiteur.',                                'severity' => 'critical'],
    ['page' => 'sqli',          'icon' => '🔓', 'title' => 'Injection SQL',     'desc' => 'Manipulation de requêtes SQL pour contourner l\'authentification ou exfiltrer des données.',        'severity' => 'critical'],
    ['page' => 'csrf',          'icon' => '🎭', 'title' => 'CSRF',              'desc' => 'Forcer un utilisateur authentifié à effectuer une action à son insu.',                              'severity' => 'high'],
    ['page' => 'passwords',     'icon' => '🔑', 'title' => 'Mots de passe',     'desc' => 'Stockage sécurisé des mots de passe, hashage, résistance aux attaques par dictionnaire.',          'severity' => 'medium'],
    ['page' => 'cryptography',  'icon' => '🔐', 'title' => 'Cryptographie',     'desc' => 'Hash, chiffrement symétrique et asymétrique, clés SSH/PGP, HTTPS.',                               'severity' => 'info'],
    ['page' => 'owasp',         'icon' => '📋', 'title' => 'Guide OWASP',       'desc' => 'Top 10 OWASP 2021 : les failles les plus critiques des applications web.',                         'severity' => 'info'],
    ['page' => 'env-secrets',   'icon' => '🌿', 'title' => 'Fichiers .env',     'desc' => 'Gestion rigoureuse des secrets, variables d\'environnement et fichiers de configuration.',          'severity' => 'medium'],
];
$severity_colors = [
    'critical' => '#f43f5e',
    'high'     => '#f97316',
    'medium'   => '#fbbf24',
    'info'     => '#60a5fa',
];
?>

<div class="page-header">
    <span class="page-label">Module B3 — 14h</span>
    <h1 class="page-title">Sécurité des<br>Applications Web</h1>
    <p class="page-desc">
        Un laboratoire interactif pour apprendre à identifier, exploiter et corriger les principales failles de sécurité web.
        Chaque module contient de la <strong>théorie</strong>, une <strong>démonstration en direct</strong> et des exemples de code
        <strong>vulnérable / sécurisé</strong>.
    </p>
</div>

<div class="alert alert-danger">
    <span class="alert-icon">⚠️</span>
    <div>
        <strong>Environnement de laboratoire.</strong>
        Les failles présentes sur ce site sont <em>intentionnelles</em> à des fins pédagogiques.
        Ne jamais reproduire ces pratiques sur des applications de production.
    </div>
</div>

<div class="section">
    <div class="section-title">Modules du cours</div>
    <div class="card-grid">
        <?php foreach ($modules as $m): ?>
        <a href="/?page=<?= $m['page'] ?>" class="card">
            <span class="card-icon"><?= $m['icon'] ?></span>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                <span class="card-title"><?= htmlspecialchars($m['title']) ?></span>
                <span style="font-family:var(--font-mono);font-size:9px;padding:2px 7px;border-radius:20px;background:<?= $severity_colors[$m['severity']] ?>22;color:<?= $severity_colors[$m['severity']] ?>;border:1px solid <?= $severity_colors[$m['severity']] ?>55;text-transform:uppercase;font-weight:700;letter-spacing:.5px;"><?= $m['severity'] ?></span>
            </div>
            <span class="card-desc"><?= htmlspecialchars($m['desc']) ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<hr>

<div class="section">
    <div class="section-title">Comment utiliser ce site</div>
    <div class="theory-box">
        <h2>📖 Structure de chaque module</h2>
        <ul>
            <li><strong>Théorie</strong> — Explication du concept, mécanisme d'attaque, contexte OWASP</li>
            <li><strong>Démonstration</strong> — Formulaire interactif avec la faille volontairement active</li>
            <li><strong>Comment exploiter</strong> — Étapes concrètes d'une attaque réelle</li>
            <li><strong>Code vulnérable vs sécurisé</strong> — Comparaison côte à côte du PHP problématique et corrigé</li>
        </ul>
    </div>
</div>
