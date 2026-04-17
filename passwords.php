<?php
// =============================================
// MOTS DE PASSE & HASH
// =============================================

$hash_result = null;
$verify_result = null;
$brute_result  = null;

// Demo hashage
if (isset($_POST['password_to_hash'])) {
    $pwd = $_POST['password_to_hash'];
    $algo = $_POST['hash_algo'] ?? 'bcrypt';

    switch ($algo) {
        case 'md5':
            $hash = md5($pwd);
            $note = '⚠️ MD5 : JAMAIS pour des mots de passe. Cassable en quelques secondes.';
            $color = 'var(--red)';
            break;
        case 'sha1':
            $hash = sha1($pwd);
            $note = '⚠️ SHA1 : Obsolète pour les mots de passe. Tables arc-en-ciel disponibles.';
            $color = 'var(--yellow)';
            break;
        case 'sha256':
            $hash = hash('sha256', $pwd);
            $note = '⚠️ SHA-256 (sans sel) : Rapide = vulnérable au brute force massif.';
            $color = 'var(--yellow)';
            break;
        case 'bcrypt':
        default:
            $hash = password_hash($pwd, PASSWORD_BCRYPT, ['cost' => 12]);
            $note = '✅ bcrypt (cost=12) : Lent intentionnellement, sel intégré. Recommandé.';
            $color = 'var(--green)';
            break;
        case 'argon2':
            $hash = password_hash($pwd, PASSWORD_ARGON2ID);
            $note = '✅ Argon2id : Meilleur choix actuel (résistant aux GPU et ASIC). OWASP recommandé.';
            $color = 'var(--green)';
            break;
    }
    $hash_result = ['hash' => $hash, 'note' => $note, 'color' => $color, 'algo' => $algo, 'pwd' => $pwd];
}

// Demo vérification
if (isset($_POST['verify_hash']) && isset($_POST['verify_password'])) {
    $pwd  = $_POST['verify_password'];
    $hash = trim($_POST['verify_hash']);
    $ok   = password_verify($pwd, $hash);
    $verify_result = ['ok' => $ok, 'pwd' => $pwd];
}

// Simulation brute force (liste de mots de passe courants)
$common_passwords = ['123456', 'password', 'admin', 'qwerty', '123456789', 'letmein', 'welcome', 'monkey'];
$brute_target = null;
if (isset($_POST['brute_hash'])) {
    $target_hash = trim($_POST['brute_hash']);
    $found = false;
    foreach ($common_passwords as $try) {
        if (md5($try) === $target_hash) {
            $brute_result = ['found' => true, 'password' => $try, 'hash' => $target_hash];
            $found = true;
            break;
        }
    }
    if (!$found) {
        $brute_result = ['found' => false, 'hash' => $target_hash];
    }
}
?>

<div class="page-header">
    <span class="page-label">Cryptographie — OWASP A02:2021</span>
    <h1 class="page-title">Mots de passe & Hash</h1>
    <p class="page-desc">
        Le stockage des mots de passe est une responsabilité critique. Un hash inadapté peut exposer
        des millions d'utilisateurs en cas de fuite de base de données.
    </p>
</div>

<div class="section">
    <div class="section-title">Pourquoi le stockage des mots de passe est critique</div>
    <div class="theory-box">
        <p>
            Stocker des mots de passe est une <strong>responsabilité de sécurité majeure</strong>.
            Les bases de données sont régulièrement compromises par des fuites, injections SQL ou accès non autorisés.
            Si les mots de passe y sont lisibles, tous les comptes sont immédiatement compromis —
            et souvent réutilisés sur d'autres services.
        </p>
        <p style="margin-top:10px;">
            La solution est le <strong>hashage adaptatif</strong> : une fonction à sens unique, intentionnellement lente,
            qui rend le brute force prohibitif. MD5 et SHA-1 ne sont <em>pas</em> des solutions — ils sont conçus
            pour être rapides, ce qui les rend inutilisables pour protéger des mots de passe.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Théorie</div>
    <div class="theory-box">
        <h2>🧠 Pourquoi ne pas stocker en clair</h2>
        <p>
            En cas de fuite de base de données, si les mots de passe sont en clair, <strong>tous les comptes sont compromis immédiatement</strong>.
            Un hash cryptographique est une transformation à sens unique : on ne peut pas retrouver le mot de passe original.
        </p>
        <ul>
            <li><strong>MD5/SHA1/SHA256</strong> : Conçus pour être <em>rapides</em> → vulnérables au brute force (milliards de tentatives/sec)</li>
            <li><strong>bcrypt, scrypt, Argon2</strong> : Conçus pour être <em>lents</em> → 1 tentative = beaucoup de temps</li>
            <li>Le <strong>sel</strong> (salt) : valeur aléatoire ajoutée avant le hash pour invalider les tables arc-en-ciel</li>
        </ul>
    </div>
</div>

<!-- DEMO HASHAGE -->
<div class="section" id="demo-hash">
    <div class="section-title">Démonstration — Comparer les algorithmes</div>
    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge">Générateur de hash</span>
            <span class="demo-warning">⚠️ Demo pédagogique</span>
        </div>
        <div class="demo-body">
            <form class="demo-form" method="POST" action="/?page=passwords#demo-hash">
                <div class="form-group">
                    <label class="form-label">Mot de passe à hasher</label>
                    <input type="text" name="password_to_hash" class="form-input"
                           placeholder="ex: password123"
                           value="<?= isset($_POST['password_to_hash']) ? htmlspecialchars($_POST['password_to_hash']) : '' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Algorithme</label>
                    <select name="hash_algo" class="form-select">
                        <option value="md5"    <?= (isset($_POST['hash_algo']) && $_POST['hash_algo']==='md5')    ? 'selected':'' ?>>MD5 (⚠️ déconseillé)</option>
                        <option value="sha1"   <?= (isset($_POST['hash_algo']) && $_POST['hash_algo']==='sha1')   ? 'selected':'' ?>>SHA-1 (⚠️ obsolète)</option>
                        <option value="sha256" <?= (isset($_POST['hash_algo']) && $_POST['hash_algo']==='sha256') ? 'selected':'' ?>>SHA-256 (⚠️ insuffisant seul)</option>
                        <option value="bcrypt" <?= (!isset($_POST['hash_algo']) || $_POST['hash_algo']==='bcrypt') ? 'selected':'' ?>>bcrypt (✅ recommandé)</option>
                        <option value="argon2" <?= (isset($_POST['hash_algo']) && $_POST['hash_algo']==='argon2') ? 'selected':'' ?>>Argon2id (✅ meilleur choix)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">🔐 Hasher</button>
            </form>

            <?php if ($hash_result): ?>
            <div class="result-box result-info" style="margin-top:16px;">
                <div style="font-family:var(--font-mono);font-size:11px;color:var(--text-dim);margin-bottom:4px;">Hash produit (<?= htmlspecialchars($hash_result['algo']) ?>) :</div>
                <code style="display:block;word-break:break-all;margin-bottom:10px;"><?= htmlspecialchars($hash_result['hash']) ?></code>
                <div style="color:<?= $hash_result['color'] ?>;font-size:13px;"><?= $hash_result['note'] ?></div>
                <?php if (in_array($hash_result['algo'], ['bcrypt', 'argon2'])): ?>
                <div style="margin-top:8px;font-size:12px;color:var(--text-dim);">
                    Lancez deux fois avec le même mot de passe : le hash sera <strong>différent</strong> (sel aléatoire intégré).
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DEMO BRUTE FORCE MD5 -->
<div class="section" id="demo-bruteforce">
    <div class="section-title">Démonstration — Attaque par dictionnaire (MD5)</div>

    <div class="alert alert-warning">
        <span class="alert-icon">🔍</span>
        <div>
            Testez avec le hash MD5 de "password" : <code>5f4dcc3b5aa765d61d8327deb882cf99</code>
        </div>
    </div>

    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge">Brute force MD5</span>
            <span class="demo-warning">⚠️ Simulation d'attaque</span>
        </div>
        <div class="demo-body">
            <p style="font-size:13px;color:var(--text-dim);margin-bottom:16px;">
                Dictionnaire utilisé : <code><?= implode(', ', $common_passwords) ?></code>
            </p>
            <form class="demo-form" method="POST" action="/?page=passwords#demo-bruteforce">
                <div class="form-group">
                    <label class="form-label">Hash MD5 à cracker</label>
                    <input type="text" name="brute_hash" class="form-input"
                           placeholder="5f4dcc3b5aa765d61d8327deb882cf99"
                           value="<?= isset($_POST['brute_hash']) ? htmlspecialchars($_POST['brute_hash']) : '' ?>">
                </div>
                <button type="submit" class="btn btn-danger">🔓 Attaquer (dictionnaire)</button>
            </form>

            <?php if ($brute_result): ?>
            <div class="result-box <?= $brute_result['found'] ? 'result-danger' : 'result-success' ?>" style="margin-top:16px;">
                <?php if ($brute_result['found']): ?>
                    <div style="color:var(--red);font-weight:700;">💀 Mot de passe trouvé : <code><?= htmlspecialchars($brute_result['password']) ?></code></div>
                    <div style="font-size:13px;margin-top:4px;color:var(--text-dim);">En production avec un vrai dictionnaire (rockyou.txt = 14M mots), c'est instantané.</div>
                <?php else: ?>
                    <div style="color:var(--green);">Le hash ne correspond à aucun mot du dictionnaire de démonstration.</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DEMO VERIFY -->
<div class="section" id="demo-verify">
    <div class="section-title">Démonstration — Vérification bcrypt</div>
    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge" style="color:var(--green);">Vérification password_verify()</span>
        </div>
        <div class="demo-body">
            <p style="font-size:13px;color:var(--text-dim);margin-bottom:16px;">
                Générez d'abord un hash bcrypt ci-dessus, puis collez-le ici pour tester <code>password_verify()</code>.
            </p>
            <form class="demo-form" method="POST" action="/?page=passwords#demo-verify">
                <div class="form-group">
                    <label class="form-label">Mot de passe en clair</label>
                    <input type="text" name="verify_password" class="form-input" placeholder="password123">
                </div>
                <div class="form-group">
                    <label class="form-label">Hash bcrypt</label>
                    <input type="text" name="verify_hash" class="form-input" placeholder="$2y$12$...">
                </div>
                <button type="submit" class="btn btn-success">✅ Vérifier</button>
            </form>
            <?php if ($verify_result !== null): ?>
            <div class="result-box <?= $verify_result['ok'] ? 'result-success' : 'result-danger' ?>" style="margin-top:16px;">
                <?php if ($verify_result['ok']): ?>
                    <div style="color:var(--green);font-weight:700;">✅ Le mot de passe correspond au hash.</div>
                <?php else: ?>
                    <div style="color:var(--red);">❌ Le mot de passe ne correspond pas.</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- CODE COMPARE -->
<div class="section">
    <div class="section-title">Code vulnérable vs code sécurisé</div>
    <div class="code-compare">
        <div class="code-panel">
            <div class="code-panel-header vuln">💀 Vulnérable</div>
            <pre><code class="language-php">// ⚠️ Stockage en clair
$password = $_POST['password'];
$sql = "INSERT INTO users (password)
        VALUES ('$password')";

// ⚠️ MD5 sans sel
$hash = md5($_POST['password']);

// ⚠️ Vérification MD5
$stored = "5f4dcc3b5aa765d61d8327deb882cf99";
if (md5($password) === $stored) {
    // OK... mais crackable
}
</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">✅ Sécurisé</div>
            <pre><code class="language-php">// ✅ Hashage avec password_hash()
$hash = password_hash(
    $_POST['password'],
    PASSWORD_ARGON2ID  // ou BCRYPT
);
// Stocker $hash en DB

// ✅ Vérification avec password_verify()
$hash_from_db = getUserHash($username);
if (password_verify($password, $hash_from_db)) {
    // Connexion OK
}

// ✅ Rehash si algorithme obsolète
if (password_needs_rehash($hash, PASSWORD_ARGON2ID)) {
    $new_hash = password_hash($pwd, PASSWORD_ARGON2ID);
    // Mettre à jour en DB
}
</code></pre>
        </div>
    </div>
</div>
