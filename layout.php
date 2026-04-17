<?php
$nav_items = [
    'home'         => ['icon' => '🏠', 'label' => 'Accueil', 'group' => null],
    'xss-reflected'=> ['icon' => '💉', 'label' => 'XSS Reflected', 'group' => 'Failles Web'],
    'xss-stored'   => ['icon' => '🗃️', 'label' => 'XSS Stored', 'group' => 'Failles Web'],
    'sqli'         => ['icon' => '🔓', 'label' => 'Injection SQL', 'group' => 'Failles Web'],
    'csrf'         => ['icon' => '🎭', 'label' => 'CSRF',              'group' => 'Failles Web'],
    'clickjacking' => ['icon' => '🖱️', 'label' => 'Clickjacking',     'group' => 'Failles Web'],
    'path-traversal'=> ['icon' => '📂', 'label' => 'Path Traversal',  'group' => 'Failles Web'],
    'passwords'    => ['icon' => '🔑', 'label' => 'Mots de passe & Hash', 'group' => 'Cryptographie'],
    'cryptography' => ['icon' => '🔐', 'label' => 'Cryptographie', 'group' => 'Cryptographie'],
    'owasp'        => ['icon' => '📋', 'label' => 'Guide OWASP', 'group' => 'Bonnes pratiques'],
    'env-secrets'  => ['icon' => '🌿', 'label' => 'Fichiers .env', 'group' => 'Bonnes pratiques'],
    'about'        => ['icon' => 'ℹ️', 'label' => 'À propos', 'group' => null],
];
$current_page = $page;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureLab — Cours Sécurité Web B3</title>
    <meta name="description" content="Support de cours interactif sur la sécurité des applications web : XSS, injection SQL, CSRF, mots de passe, cryptographie et OWASP Top 10.">
    <script>if(localStorage.getItem('theme')==='light')document.documentElement.classList.add('light');</script>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet"></noscript>
    <!-- highlight.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/languages/php.min.js"></script>
</head>
<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">⚠️</span>
            <div>
                <span class="brand-title">SecureLab</span>
                <span class="brand-sub">B3 — Sécurité Web</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php
            $current_group = false;
            foreach ($nav_items as $key => $item):
                if ($item['group'] !== $current_group):
                    if ($current_group !== false) echo '</ul>';
                    $current_group = $item['group'];
                    if ($current_group): ?>
                        <div class="nav-group-label"><?= htmlspecialchars($current_group) ?></div>
                    <?php endif; ?>
                    <ul class="nav-list">
            <?php endif; ?>
                <li>
                    <a href="/?page=<?= $key ?>" class="nav-link <?= $current_page === $key ? 'active' : '' ?>">
                        <span class="nav-icon"><?= $item['icon'] ?></span>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <label class="theme-switch" id="theme-switch">
                <span class="switch-track"></span>
                <span id="theme-label">Light</span>
            </label>
        </div>
    </aside>

    <!-- Main content -->
    <main class="main-content">
        <div class="content-inner">
            <?php
            $page_file = __DIR__ . "/../pages/{$page}.php";
            if (file_exists($page_file)) {
                include $page_file;
            } else {
                include __DIR__ . "/../pages/404.php";
            }
            ?>
        </div>
    </main>

</div>

<script>
(function () {
    var html = document.documentElement;
    var stored = localStorage.getItem('theme');

    document.getElementById('theme-switch').addEventListener('click', function () {
        var isLight = html.classList.toggle('light');
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
        document.getElementById('theme-label').textContent = isLight ? 'Dark' : 'Light';
    });

    if (stored === 'light') {
        document.getElementById('theme-label').textContent = 'Dark';
    }
})();
</script>
<script>hljs.highlightAll();</script>
<script src="/js/app.js"></script>
</body>
</html>
