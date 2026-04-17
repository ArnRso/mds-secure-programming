<?php
$owasp = [
    ['id' => 'A01', 'title' => 'Broken Access Control',        'desc' => 'Les contrôles d\'accès ne sont pas correctement appliqués. Un utilisateur peut accéder à des ressources ou actions non autorisées.', 'example' => 'Modifier l\'URL /user/123 en /user/456 pour accéder au profil d\'un autre utilisateur.', 'covered' => 'csrf'],
    ['id' => 'A02', 'title' => 'Cryptographic Failures',       'desc' => 'Données sensibles exposées par un chiffrement faible ou absent (mots de passe en MD5, HTTP non chiffré, etc.)', 'example' => 'Stocker les mots de passe en MD5 ou en clair dans la base de données.', 'covered' => 'passwords'],
    ['id' => 'A03', 'title' => 'Injection',                    'desc' => 'Les données non fiables sont envoyées à un interpréteur (SQL, HTML, OS...). Inclut XSS et SQLi.', 'example' => 'Injecter \' OR \'1\'=\'1\' dans un champ de login.', 'covered' => 'sqli', 'covered2' => 'xss-reflected'],
    ['id' => 'A04', 'title' => 'Insecure Design',              'desc' => 'Manque de contrôles de sécurité dès la conception. La sécurité doit être intégrée, pas rajoutée.', 'example' => 'Pas de limite de tentatives de connexion, logique métier contournable.', 'covered' => null],
    ['id' => 'A05', 'title' => 'Security Misconfiguration',    'desc' => 'Mauvaise configuration des serveurs, frameworks, cloud. Permissions trop larges, pages d\'erreur verbeuses.', 'example' => 'Apache avec directory listing activé, erreurs SQL affichées en production.', 'covered' => null],
    ['id' => 'A06', 'title' => 'Vulnerable Components',        'desc' => 'Utilisation de bibliothèques, frameworks ou OS avec des vulnérabilités connues.', 'example' => 'PHP 7.0 non patchée, jQuery 1.x avec XSS connues.', 'covered' => null],
    ['id' => 'A07', 'title' => 'Auth Failures',                'desc' => 'Mauvaise gestion de l\'authentification et des sessions (sessions non expirées, tokens prévisibles).', 'example' => 'Token de session en URL, pas de déconnexion côté serveur.', 'covered' => null],
    ['id' => 'A08', 'title' => 'Software Integrity Failures',  'desc' => 'Code et infrastructure sans vérification d\'intégrité. Mises à jour automatiques sans signature.', 'example' => 'Pipeline CI/CD qui récupère des dépendances npm sans vérification d\'intégrité.', 'covered' => null],
    ['id' => 'A09', 'title' => 'Logging Failures',             'desc' => 'Logs insuffisants ou absents. Les attaques ne sont pas détectées ni tracées.', 'example' => 'Aucun log des tentatives de connexion échouées.', 'covered' => null],
    ['id' => 'A10', 'title' => 'SSRF',                         'desc' => 'Server-Side Request Forgery : forcer le serveur à effectuer des requêtes vers des ressources internes.', 'example' => 'URL fetch user input : fetch("http://192.168.1.1/admin")', 'covered' => null],
];
?>

<div class="page-header">
    <span class="page-label">Bonnes pratiques</span>
    <h1 class="page-title">OWASP Top 10</h1>
    <p class="page-desc">
        Le Top 10 OWASP est la référence mondiale des failles de sécurité web les plus critiques.
        Mise à jour en 2021, cette liste est le point de départ de tout audit de sécurité.
    </p>
</div>

<div class="section">
    <div class="section-title">Qu'est-ce que l'OWASP ?</div>
    <div class="theory-box">
        <p>
            L'<strong>OWASP</strong> (Open Web Application Security Project) est une fondation internationale
            à but non lucratif dont la mission est d'améliorer la sécurité des logiciels.
            Elle produit des guides, outils, standards et formations entièrement libres d'accès.
        </p>
        <p style="margin-top:10px;">
            Son document le plus connu, le <strong>Top 10</strong>, liste les dix catégories de vulnérabilités
            les plus critiques et les plus répandues dans les applications web.
            Mis à jour tous les 3-4 ans à partir de données réelles collectées auprès de milliers d'organisations,
            il est devenu la référence de facto pour les audits de sécurité, les certifications et les formations.
        </p>
    </div>
</div>

<div class="alert alert-info">
    <span class="alert-icon">ℹ️</span>
    <div>
        <strong>OWASP</strong> (Open Web Application Security Project) — fondation à but non lucratif, guides et outils libres. Site : <a href="https://owasp.org" target="_blank">owasp.org</a>
    </div>
</div>

<div class="section">
    <div class="section-title">Les 10 risques — 2021</div>
    <div style="display:flex;flex-direction:column;gap:12px;">
        <?php foreach ($owasp as $i => $item): ?>
        <div style="background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);padding:16px 20px;display:flex;gap:16px;align-items:flex-start;">
            <div style="min-width:48px;text-align:center;">
                <div style="font-family:var(--font-mono);font-size:11px;color:var(--text-muted);">OWASP</div>
                <div style="font-family:var(--font-mono);font-size:16px;font-weight:700;color:var(--accent);"><?= $item['id'] ?></div>
            </div>
            <div style="flex:1;">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                    <strong style="font-size:15px;"><?= htmlspecialchars($item['title']) ?></strong>
                    <?php if ($item['covered']): ?>
                    <a href="/?page=<?= $item['covered'] ?>" style="font-family:var(--font-mono);font-size:10px;background:rgba(34,211,160,.1);color:var(--green);border:1px solid rgba(34,211,160,.25);padding:2px 8px;border-radius:20px;text-decoration:none;">✅ Module disponible</a>
                    <?php endif; ?>
                    <?php if (!empty($item['covered2'])): ?>
                    <a href="/?page=<?= $item['covered2'] ?>" style="font-family:var(--font-mono);font-size:10px;background:rgba(34,211,160,.1);color:var(--green);border:1px solid rgba(34,211,160,.25);padding:2px 8px;border-radius:20px;text-decoration:none;">✅ Module XSS</a>
                    <?php endif; ?>
                </div>
                <p style="font-size:13.5px;color:var(--text-dim);margin-bottom:8px;"><?= htmlspecialchars($item['desc']) ?></p>
                <div style="font-family:var(--font-mono);font-size:12px;background:var(--bg3);border:1px solid var(--border2);padding:8px 12px;border-radius:var(--radius);color:var(--yellow);">
                    Exemple : <?= htmlspecialchars($item['example']) ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="section">
    <div class="section-title">Ressources pour aller plus loin</div>
    <div class="theory-box">
        <h2>📚 Guides OWASP utiles</h2>
        <ul>
            <li><a href="https://owasp.org/www-project-web-security-testing-guide/" target="_blank"><strong>OWASP Testing Guide</strong></a> : Méthodologie complète de tests de pénétration web</li>
            <li><a href="https://cheatsheetseries.owasp.org/" target="_blank"><strong>OWASP Cheat Sheet Series</strong></a> : Fiches pratiques par vulnérabilité (XSS, CSRF, SQLi...)</li>
            <li><a href="https://owasp.org/www-project-application-security-verification-standard/" target="_blank"><strong>OWASP ASVS</strong></a> : Application Security Verification Standard — référentiel de conformité</li>
            <li><a href="https://www.zaproxy.org/" target="_blank"><strong>OWASP ZAP</strong></a> : Outil de scan automatique de vulnérabilités (open source)</li>
            <li><a href="https://owasp.org/www-project-webgoat/" target="_blank"><strong>WebGoat</strong></a> : Application intentionnellement vulnérable pour s'entraîner (OWASP)</li>
        </ul>
    </div>
</div>
