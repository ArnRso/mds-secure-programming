<?php
// =============================================
// INJECTION SQL — Demo vulnérable intentionnelle
// =============================================

$vuln_result = null;
$safe_result  = null;
$vuln_error   = null;
$safe_error   = null;

// --- DEMO VULNÉRABLE ---
if (isset($_POST['vuln_user'])) {
    $username = $_POST['vuln_user'];
    $password = $_POST['vuln_pass'];

    // ⚠️ VOLONTAIREMENT VULNÉRABLE : concaténation directe
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

    try {
        $stmt = $db->query($query);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $vuln_result = ['success' => true, 'user' => $user, 'query' => $query];
        } else {
            $vuln_result = ['success' => false, 'query' => $query];
        }
    } catch (Exception $e) {
        $vuln_result = ['success' => false, 'query' => $query, 'error' => $e->getMessage()];
    }
}

// --- DEMO SÉCURISÉE ---
if (isset($_POST['safe_user'])) {
    $username = $_POST['safe_user'];
    $password = $_POST['safe_pass'];

    // ✅ SÉCURISÉ : requête préparée
    $query = "SELECT * FROM users WHERE username = ? AND password = ?";
    try {
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $safe_result = ['success' => true, 'user' => $user];
        } else {
            $safe_result = ['success' => false];
        }
    } catch (Exception $e) {
        $safe_result = ['success' => false, 'error' => $e->getMessage()];
    }
}
?>

<div class="page-header">
    <span class="page-label">Failles Web — OWASP A03:2021</span>
    <h1 class="page-title">Injection SQL</h1>
    <p class="page-desc">
        L'injection SQL permet à un attaquant de manipuler les requêtes envoyées à la base de données,
        pouvant mener au contournement d'authentification, l'exfiltration ou la destruction de données.
    </p>
</div>

<div class="section">
    <div class="section-title">Qu'est-ce que l'injection SQL ?</div>
    <div class="theory-box">
        <p>
            L'<strong>injection SQL</strong> est une attaque qui consiste à insérer du code SQL malveillant
            dans une entrée utilisateur (champ de formulaire, paramètre URL...) afin de manipuler
            les requêtes envoyées à la base de données.
        </p>
        <p style="margin-top:10px;">
            C'est l'une des vulnérabilités les plus anciennes et les plus répandues du web.
            Elle peut permettre de contourner l'authentification, d'extraire l'intégralité d'une base de données,
            de modifier ou supprimer des données, voire d'exécuter des commandes système
            selon le moteur SQL et la configuration du serveur.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Pourquoi la concaténation est dangereuse</div>
    <div class="theory-box">
        <p>
            Le problème vient du fait que le code SQL et les données utilisateur sont mélangés dans une même chaîne.
            Prenons ce formulaire de login classique :
        </p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-php">$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";</code></pre>
        <p>Avec des valeurs normales <code>admin</code> / <code>secret</code>, ça donne :</p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-sql">SELECT * FROM users WHERE username = 'admin' AND password = 'secret'</code></pre>
        <p style="margin-top:10px;">Mais si l'utilisateur tape <code>admin' --</code> comme nom d'utilisateur, la requête devient :</p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-sql">SELECT * FROM users WHERE username = 'admin' --' AND password = '...'</code></pre>
        <p>
            Le <code>'</code> ferme la chaîne prématurément. Le <code>--</code> est un commentaire SQL :
            tout ce qui suit est ignoré, dont la vérification du mot de passe.
            L'attaquant est connecté en tant qu'<code>admin</code> sans connaître son mot de passe.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Les différents types d'injection SQL</div>
    <div class="theory-box">
        <h2>🔓 Bypass d'authentification</h2>
        <p>Le plus simple : modifier la logique <code>WHERE</code> pour qu'elle soit toujours vraie.</p>
        <pre style="margin:8px 0 16px;font-size:0.72rem;"><code class="language-sql">-- Payload : ' OR '1'='1' --
SELECT * FROM users WHERE username = '' OR '1'='1' --' AND password = '...'
-- '1'='1' est toujours vrai → retourne tous les utilisateurs</code></pre>

        <h2 style="margin-top:16px;">📦 Exfiltration avec UNION</h2>
        <p>Permet d'ajouter une deuxième requête et de récupérer des données d'autres tables.</p>
        <pre style="margin:8px 0 16px;font-size:0.72rem;"><code class="language-sql">-- Payload dans un champ de recherche
' UNION SELECT id, username, password FROM users --
-- La page affiche maintenant tous les comptes de la base</code></pre>

        <h2 style="margin-top:16px;">🕵️ Injection aveugle (Blind SQLi)</h2>
        <p>
            Quand l'application n'affiche pas les erreurs ni les résultats, l'attaquant infère les données
            en posant des questions dont la réponse est vrai/faux — en observant si la page change.
        </p>
        <pre style="margin:8px 0;font-size:0.72rem;"><code class="language-sql">-- Est-ce que le premier caractère du mot de passe admin est 'a' ?
' AND (SELECT SUBSTR(password,1,1) FROM users WHERE username='admin')='a' --
-- Si la page répond normalement → oui. Sinon → non. Répéter 1000 fois.</code></pre>
    </div>
</div>

<!-- DEMO VULNERABLE -->
<div class="section" id="demo-vuln">
    <div class="section-title">Démonstration — Bypass d'authentification</div>

    <div class="alert alert-info" style="margin-bottom:12px;">
        <span class="alert-icon">ℹ️</span>
        <div>
            Utilisateurs connus en base : <code>admin</code>, <code>alice</code>, <code>bob</code>
            — leurs mots de passe sont inconnus de l'attaquant.
        </div>
    </div>

    <div class="alert alert-danger">
        <span class="alert-icon">💀</span>
        <div>
            Payload magique pour se connecter sans mot de passe :<br>
            Username : <code>' OR '1'='1' --</code> &nbsp;|&nbsp; Password : <em>(n'importe quoi)</em><br>
            Ou directement : Username : <code>admin' --</code> &nbsp;|&nbsp; Password : <em>(n'importe quoi)</em>
        </div>
    </div>

    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge">Login vulnérable</span>
            <span class="demo-warning">⚠️ Faille active</span>
        </div>
        <div class="demo-body">
            <form class="demo-form" method="POST" action="/?page=sqli#demo-vuln">
                <div class="form-group">
                    <label class="form-label">Nom d'utilisateur</label>
                    <input type="text" name="vuln_user" class="form-input" placeholder="admin' --">
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <input type="text" name="vuln_pass" class="form-input" placeholder="n'importe quoi">
                </div>
                <button type="submit" class="btn btn-danger">🔓 Se connecter (vulnérable)</button>
            </form>

            <?php if ($vuln_result !== null): ?>
            <div class="result-box <?= $vuln_result['success'] ? 'result-danger' : 'result-info' ?>" style="margin-top:16px;">
                <div class="text-mono" style="font-size:11px;color:var(--text-dim);margin-bottom:8px;">Requête SQL exécutée :</div>
                <code style="display:block;word-break:break-all;margin-bottom:10px;font-size:12px;"><?= htmlspecialchars($vuln_result['query']) ?></code>
                <?php if ($vuln_result['success']): ?>
                    <div style="color:var(--red);font-weight:700;">💀 CONNEXION RÉUSSIE sans mot de passe valide !</div>
                    <div class="text-mono" style="font-size:12px;margin-top:6px;">
                        Utilisateur : <?= htmlspecialchars($vuln_result['user']['username']) ?> (id: <?= htmlspecialchars((string)$vuln_result['user']['id']) ?>)
                    </div>
                <?php else: ?>
                    <div style="color:var(--text-dim);">Connexion échouée — essayez le payload ci-dessus.</div>
                    <?php if (isset($vuln_result['error'])): ?>
                        <div style="color:var(--red);font-size:12px;margin-top:4px;"><?= htmlspecialchars($vuln_result['error']) ?></div>
                    <?php endif; ?>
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
            <span class="demo-badge" style="color:var(--green);">Login sécurisé</span>
            <span style="font-family:var(--font-mono);font-size:10px;color:var(--green);background:rgba(34,211,160,.1);border:1px solid rgba(34,211,160,.25);padding:3px 10px;border-radius:20px;">✅ Requêtes préparées</span>
        </div>
        <div class="demo-body">
            <p style="font-size:13px;color:var(--text-dim);margin-bottom:16px;">Comptes valides : <code>admin / admin123</code> — <code>alice / password</code> — <code>bob / 123456</code></p>
            <form class="demo-form" method="POST" action="/?page=sqli#demo-safe">
                <div class="form-group">
                    <label class="form-label">Nom d'utilisateur</label>
                    <input type="text" name="safe_user" class="form-input" placeholder="admin">
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <input type="text" name="safe_pass" class="form-input" placeholder="admin123">
                </div>
                <button type="submit" class="btn btn-success">🔐 Se connecter (sécurisé)</button>
            </form>

            <?php if ($safe_result !== null): ?>
            <div class="result-box <?= $safe_result['success'] ? 'result-success' : 'result-info' ?>" style="margin-top:16px;">
                <?php if ($safe_result['success']): ?>
                    <div style="color:var(--green);font-weight:700;">✅ Connexion réussie avec les bons identifiants.</div>
                    <div class="text-mono" style="font-size:12px;margin-top:6px;">Bienvenue <?= htmlspecialchars($safe_result['user']['username']) ?> !</div>
                <?php else: ?>
                    <div style="color:var(--text-dim);">Identifiants incorrects. Le payload SQL n'a aucun effet.</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- EXPLOITATION -->
<div class="section">
    <div class="section-title">Comment exploiter cette faille</div>
    <div class="exploit-steps">
        <div class="exploit-step">
            <div class="exploit-step-num">1</div>
            <div class="exploit-step-content">
                <strong>Détection</strong><br>
                Injecter un <code>'</code> simple dans un champ. Si une erreur SQL apparaît, le champ est vulnérable.
                Tester aussi avec <code>1' AND '1'='1</code> vs <code>1' AND '1'='2</code> (réponses différentes = SQLi booléen).
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">2</div>
            <div class="exploit-step-content">
                <strong>Bypass login</strong><br>
                <code>' OR '1'='1' --</code> transforme la requête en :<br>
                <code>WHERE username = '' OR '1'='1' --' AND password = '...'</code><br>
                La condition est toujours vraie, le <code>--</code> commente le reste.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">3</div>
            <div class="exploit-step-content">
                <strong>Exfiltration avec UNION</strong><br>
                <code>' UNION SELECT 1, username, password FROM users --</code><br>
                Récupère tous les utilisateurs et mots de passe de la base.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">4</div>
            <div class="exploit-step-content">
                <strong>Automatisation avec sqlmap</strong><br>
                <code>sqlmap -u "https://site.com/login" --data="user=X&pass=Y" --dump</code><br>
                Outil qui automatise l'injection et l'extraction de toute la base.
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">Pourquoi les requêtes préparées fonctionnent</div>
    <div class="theory-box">
        <p>
            Avec une requête préparée, le code SQL et les données sont envoyés au moteur de base de données
            <strong>séparément</strong>. Le moteur compile d'abord la structure de la requête,
            puis insère les données dans des emplacements déjà délimités — les <code>?</code>.
        </p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-php">$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->execute([$username, $password]);</code></pre>
        <p style="margin-top:10px;">
            Même si <code>$username</code> contient <code>admin' --</code>, le moteur SQL le traite
            comme une valeur littérale à comparer — pas comme du code à exécuter.
            Il cherche un utilisateur dont le nom est exactement <code>admin' --</code>, qui n'existe pas.
        </p>
        <p style="margin-top:10px;">
            Le principe clé : <strong>séparer le code des données</strong>.
            Jamais de concaténation. Jamais d'interpolation de variables dans une chaîne SQL.
        </p>
    </div>
</div>

<!-- CODE COMPARE -->
<div class="section">
    <div class="section-title">Code vulnérable vs code sécurisé</div>
    <div class="code-compare">
        <div class="code-panel">
            <div class="code-panel-header vuln">💀 Vulnérable</div>
            <pre><code class="language-php">// ⚠️ Concaténation directe
$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE username = '$user'
        AND password = '$pass'";

$result = $pdo->query($sql);
$user = $result->fetch();

// Payload : ' OR '1'='1' --
// → Bypass total de l'auth
</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">✅ Sécurisé</div>
            <pre><code class="language-php">// ✅ Requête préparée (PDO)
$user = $_POST['username'];
$pass = $_POST['password'];

$stmt = $pdo->prepare(
    "SELECT * FROM users
     WHERE username = ?
     AND password = ?"
);
$stmt->execute([$user, $pass]);
$user = $stmt->fetch();

// Les ? sont traités comme données
// jamais comme code SQL
// Aucun payload ne peut s'injecter
</code></pre>
        </div>
    </div>

    <div class="theory-box mt-4">
        <h2>🛡️ Parade complète</h2>
        <ul>
            <li>Utiliser <strong>exclusivement des requêtes préparées</strong> (PDO ou MySQLi)</li>
            <li>Ne jamais stocker les mots de passe en clair (voir module <a href="/?page=passwords">Mots de passe</a>)</li>
            <li>Principe du moindre privilège : l'utilisateur DB n'a accès qu'aux tables nécessaires</li>
            <li>Ne jamais afficher les erreurs SQL en production (<code>PDO::ERRMODE_SILENT</code> + log)</li>
            <li>Utiliser un WAF (Web Application Firewall) comme couche supplémentaire</li>
        </ul>
    </div>
</div>
