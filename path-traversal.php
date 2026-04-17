<?php
// =============================================
// PATH TRAVERSAL — Demo vulnérable intentionnelle
// =============================================

$vuln_result = null;
$safe_result  = null;
$vuln_error   = null;

// Fichiers de démo disponibles
$allowed_files = ['intro.txt', 'about.txt', 'faq.txt'];

// Contenu simulé des fichiers légitimes
$fake_files = [
    'intro.txt'  => "Bienvenue sur SecureLab !\nCe site est un support de cours pédagogique.",
    'about.txt'  => "SecureLab — Module Sécurité Web B3.\nCréé à des fins éducatives.",
    'faq.txt'    => "Q: Ce site est-il dangereux ?\nR: Uniquement si vous l'exposez publiquement.",
];

// Contenu simulé de fichiers sensibles (pour la démo)
$sensitive_files = [
    '../config.php'         => "<?php\n\$db_host = 'localhost';\n\$db_user = 'root';\n\$db_pass = 's3cr3t_p4ssw0rd';\n\$db_name = 'production_db';\n\$api_key = 'sk-prod-a8f3k2...';\n?>",
    '../../etc/passwd'      => "root:x:0:0:root:/root:/bin/bash\ndaemon:x:1:1:daemon:/usr/sbin:/usr/sbin/nologin\nwww-data:x:33:33:www-data:/var/www:/usr/sbin/nologin\n...",
    '../../../etc/passwd'   => "root:x:0:0:root:/root:/bin/bash\ndaemon:x:1:1:daemon:/usr/sbin:/usr/sbin/nologin\nwww-data:x:33:33:www-data:/var/www:/usr/sbin/nologin\n...",
    '....//....//etc/passwd'=> "root:x:0:0:root:/root:/bin/bash\ndaemon:x:1:1:daemon:/usr/sbin:/usr/sbin/nologin\n...",
];

// --- DEMO VULNÉRABLE ---
if (isset($_GET['vuln_file'])) {
    $filename = $_GET['vuln_file'];
    // ⚠️ VOLONTAIREMENT VULNÉRABLE : pas de validation du chemin
    if (isset($fake_files[$filename])) {
        $vuln_result = ['content' => $fake_files[$filename], 'file' => $filename, 'type' => 'normal'];
    } elseif (isset($sensitive_files[$filename])) {
        $vuln_result = ['content' => $sensitive_files[$filename], 'file' => $filename, 'type' => 'sensitive'];
    } else {
        $vuln_result = ['content' => null, 'file' => $filename, 'type' => 'notfound'];
    }
}

// --- DEMO SÉCURISÉE ---
if (isset($_GET['safe_file'])) {
    $filename = $_GET['safe_file'];
    // ✅ Validation par liste blanche
    if (in_array($filename, $allowed_files, true)) {
        $safe_result = ['content' => $fake_files[$filename], 'file' => $filename];
    } else {
        $safe_result = ['blocked' => true, 'file' => $filename];
    }
}
?>

<div class="page-header">
    <span class="page-label">Failles Web — OWASP A01:2021</span>
    <h1 class="page-title">Path Traversal</h1>
    <p class="page-desc">
        Le Path Traversal permet à un attaquant de sortir du répertoire prévu
        en manipulant un chemin de fichier, pour accéder à des fichiers arbitraires du serveur.
    </p>
</div>

<!-- DEFINITION -->
<div class="section">
    <div class="section-title">Qu'est-ce que le Path Traversal ?</div>
    <div class="theory-box">
        <p>
            Le <strong>Path Traversal</strong> (ou Directory Traversal) est une attaque qui exploite
            une validation insuffisante des chemins de fichiers fournis par l'utilisateur.
            En injectant des séquences <code>../</code> (<em>remonte d'un répertoire</em>),
            un attaquant peut accéder à des fichiers en dehors du répertoire racine prévu.
        </p>
        <p style="margin-top:10px;">
            Une application vulnérable qui lit un fichier à partir d'un paramètre GET comme
            <code>?file=rapport.pdf</code> peut être amenée à lire <code>?file=../../../etc/passwd</code>
            — révélant la liste des utilisateurs système, des clés privées, des fichiers de configuration
            contenant des mots de passe de base de données, etc.
        </p>
    </div>
</div>

<!-- POURQUOI -->
<div class="section">
    <div class="section-title">Pourquoi ../ est dangereux</div>
    <div class="theory-box">
        <p>Sur un système Unix, chaque répertoire contient deux entrées spéciales :</p>
        <ul>
            <li><code>.</code> — le répertoire courant</li>
            <li><code>..</code> — le répertoire parent</li>
        </ul>
        <p style="margin-top:10px;">
            Imaginons une application dont les fichiers publics sont dans <code>/var/www/html/files/</code>.
            Si elle construit le chemin ainsi :
        </p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-php">$path = '/var/www/html/files/' . $_GET['file'];
readfile($path);</code></pre>
        <p>Avec le payload <code>../../../etc/passwd</code>, le chemin résolu devient :</p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-text">/var/www/html/files/../../../etc/passwd
→ /etc/passwd</code></pre>
        <p style="margin-top:10px;">
            Les <code>../</code> successifs remontent l'arborescence jusqu'à la racine du système.
            Sur Windows, la séquence équivalente est <code>..\</code>.
        </p>
    </div>
</div>

<!-- DEMO VULNERABLE -->
<div class="section" id="demo-vuln">
    <div class="section-title">Démonstration — Lecture de fichier vulnérable</div>

    <div class="alert alert-danger">
        <span class="alert-icon">💀</span>
        <div>
            Payloads à essayer dans le champ "nom de fichier" :<br>
            <code>../config.php</code> &nbsp;|&nbsp;
            <code>../../etc/passwd</code> &nbsp;|&nbsp;
            <code>....//....//etc/passwd</code> (bypass de filtre naïf)
        </div>
    </div>

    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge">Lecture de fichier (vulnérable)</span>
            <span class="demo-warning">⚠️ Faille active</span>
        </div>
        <div class="demo-body">
            <form class="demo-form" method="GET" action="#demo-vuln">
                <input type="hidden" name="page" value="path-traversal">
                <div class="form-group">
                    <label class="form-label">Nom du fichier</label>
                    <input type="text" name="vuln_file" class="form-input"
                           placeholder="intro.txt"
                           value="<?= isset($_GET['vuln_file']) ? htmlspecialchars($_GET['vuln_file'], ENT_QUOTES, 'UTF-8') : '' ?>">
                </div>
                <div>
                    <button type="submit" class="btn btn-danger">📄 Lire le fichier (vulnérable)</button>
                </div>
            </form>

            <?php if ($vuln_result !== null): ?>
            <div class="result-box <?= $vuln_result['type'] === 'sensitive' ? 'result-danger' : ($vuln_result['type'] === 'notfound' ? 'result-info' : '') ?>" style="margin-top:16px;">
                <div class="text-mono" style="font-size:0.61rem;color:var(--text-dim);margin-bottom:8px;">
                    Chemin résolu : <code>/var/www/html/files/<?= htmlspecialchars($vuln_result['file'], ENT_QUOTES, 'UTF-8') ?></code>
                </div>
                <?php if ($vuln_result['type'] === 'notfound'): ?>
                    <div style="color:var(--text-dim);">Fichier introuvable — essayez un payload ci-dessus.</div>
                <?php else: ?>
                    <?php if ($vuln_result['type'] === 'sensitive'): ?>
                    <div style="color:var(--red);font-weight:700;margin-bottom:8px;">💀 FICHIER SENSIBLE LU !</div>
                    <?php endif; ?>
                    <pre style="margin:0;font-size:0.72rem;white-space:pre-wrap;"><?= htmlspecialchars($vuln_result['content'], ENT_QUOTES, 'UTF-8') ?></pre>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- DEMO SECURISEE -->
<div class="section" id="demo-safe">
    <div class="section-title">Démonstration — Version sécurisée</div>
    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge" style="color:var(--green);">Lecture de fichier (sécurisée)</span>
            <span style="font-family:var(--font-mono);font-size:0.61rem;color:var(--green);background:rgba(34,211,160,.1);border:1px solid rgba(34,211,160,.25);padding:3px 10px;border-radius:20px;">✅ Liste blanche</span>
        </div>
        <div class="demo-body">
            <p style="font-size:0.78rem;color:var(--text-dim);margin-bottom:16px;">
                Fichiers autorisés : <code>intro.txt</code>, <code>about.txt</code>, <code>faq.txt</code>
            </p>
            <form class="demo-form" method="GET" action="#demo-safe">
                <input type="hidden" name="page" value="path-traversal">
                <div class="form-group">
                    <label class="form-label">Nom du fichier</label>
                    <input type="text" name="safe_file" class="form-input"
                           placeholder="intro.txt"
                           value="<?= isset($_GET['safe_file']) ? htmlspecialchars($_GET['safe_file'], ENT_QUOTES, 'UTF-8') : '' ?>">
                </div>
                <div>
                    <button type="submit" class="btn btn-success">📄 Lire le fichier (sécurisé)</button>
                </div>
            </form>

            <?php if ($safe_result !== null): ?>
            <div class="result-box <?= isset($safe_result['blocked']) ? 'result-danger' : 'result-success' ?>" style="margin-top:16px;">
                <?php if (isset($safe_result['blocked'])): ?>
                    <div style="color:var(--red);font-weight:700;">🛡️ Accès refusé — "<code><?= htmlspecialchars($safe_result['file'], ENT_QUOTES, 'UTF-8') ?></code>" n'est pas dans la liste blanche.</div>
                <?php else: ?>
                    <pre style="margin:0;font-size:0.72rem;white-space:pre-wrap;"><?= htmlspecialchars($safe_result['content'], ENT_QUOTES, 'UTF-8') ?></pre>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- EXPLOITATION -->
<div class="section">
    <div class="section-title">Cibles classiques sur un serveur Linux</div>
    <div class="theory-box">
        <ul>
            <li><code>/etc/passwd</code> — liste des utilisateurs système</li>
            <li><code>/etc/shadow</code> — hashes des mots de passe (si droits suffisants)</li>
            <li><code>../config.php</code>, <code>../.env</code> — credentials de base de données, clés API</li>
            <li><code>/var/log/apache2/access.log</code> — logs d'accès (utile pour du Log Poisoning)</li>
            <li><code>/proc/self/environ</code> — variables d'environnement du processus web</li>
            <li><code>~/.ssh/id_rsa</code> — clé privée SSH si le serveur tourne sous un user avec une clé</li>
        </ul>
    </div>
</div>

<!-- BYPASS -->
<div class="section">
    <div class="section-title">Contourner les filtres naïfs</div>
    <div class="theory-box">
        <p>Un filtre qui supprime simplement <code>../</code> peut être contourné :</p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-php">// Filtre naïf — INSUFFISANT
$file = str_replace('../', '', $_GET['file']);

// Bypass : ....// → après suppression de ../ → ../
// ....//....//etc/passwd → ../../etc/passwd</code></pre>
        <p style="margin-top:10px;">Autres variantes courantes :</p>
        <ul>
            <li><code>..%2F..%2F</code> — encodage URL du slash</li>
            <li><code>..%252F</code> — double encodage</li>
            <li><code>..\</code> — séparateur Windows</li>
            <li><code>%2e%2e%2f</code> — encodage complet</li>
        </ul>
    </div>
</div>

<!-- CODE COMPARE -->
<div class="section">
    <div class="section-title">Code vulnérable vs code sécurisé</div>
    <div class="code-compare">
        <div class="code-panel">
            <div class="code-panel-header vuln">💀 Vulnérable</div>
            <pre><code class="language-php">// ⚠️ Concaténation directe
$file = $_GET['file'];
$path = '/var/www/files/' . $file;

readfile($path);

// Payload : ../../etc/passwd
// → lit /etc/passwd</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">✅ Sécurisé</div>
            <pre><code class="language-php">// ✅ Liste blanche stricte
$allowed = ['intro.txt', 'faq.txt'];
$file = $_GET['file'] ?? '';

if (!in_array($file, $allowed, true)) {
    http_response_code(403);
    exit('Accès refusé');
}

$path = '/var/www/files/' . $file;
readfile($path);

// Aucun ../ possible :
// seuls les noms exacts sont acceptés</code></pre>
        </div>
    </div>

    <div class="theory-box mt-4">
        <h2>🛡️ Parade complète</h2>
        <ul>
            <li><strong>Liste blanche</strong> — n'accepter que des noms de fichiers connus et validés</li>
            <li><code>basename()</code> — extrait uniquement le nom de fichier, supprime le chemin</li>
            <li><code>realpath()</code> — résout le chemin réel et permet de vérifier qu'il commence par le répertoire autorisé</li>
            <li>Ne jamais exposer une arborescence de fichiers via un paramètre utilisateur non contrôlé</li>
            <li>Principe du moindre privilège : le process web ne doit pas pouvoir lire <code>/etc/shadow</code></li>
        </ul>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-php">// ✅ Vérification avec realpath()
$base = realpath('/var/www/files');
$path = realpath($base . '/' . $_GET['file']);

if ($path === false || strpos($path, $base) !== 0) {
    http_response_code(403);
    exit('Accès refusé');
}</code></pre>
    </div>
</div>
