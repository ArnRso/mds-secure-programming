<?php
// =============================================
// CSRF — Demo avec et sans token
// =============================================

$vuln_action_done = false;
$safe_action_done = false;
$csrf_error       = false;

// Simulation d'un utilisateur connecté
if (empty($_SESSION['fake_email'])) {
    $_SESSION['fake_email'] = 'alice@example.com';
}

// --- DÉMO VULNÉRABLE : pas de vérification CSRF ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vuln_new_email'])) {
    $new_email = htmlspecialchars($_POST['vuln_new_email'], ENT_QUOTES, 'UTF-8');
    $_SESSION['fake_email'] = $new_email;
    $vuln_action_done = true;
}

// --- DÉMO SÉCURISÉE : vérification du token CSRF ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['safe_new_email'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $csrf_error = true;
    } else {
        $new_email = htmlspecialchars($_POST['safe_new_email'], ENT_QUOTES, 'UTF-8');
        $_SESSION['fake_email'] = $new_email;
        $safe_action_done = true;
        // Régénérer le token après usage
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
?>

<div class="page-header">
    <span class="page-label">Failles Web — OWASP A01:2021</span>
    <h1 class="page-title">CSRF</h1>
    <p class="page-desc">
        Le Cross-Site Request Forgery force un utilisateur authentifié à exécuter des actions non désirées
        sur un site où il est connecté, à son insu.
    </p>
</div>

<div class="section">
    <div class="section-title">Qu'est-ce que le CSRF ?</div>
    <div class="theory-box">
        <p>
            Le <strong>Cross-Site Request Forgery (CSRF)</strong> est une attaque qui exploite la confiance
            qu'un site accorde au navigateur d'un utilisateur authentifié.
            L'attaquant pousse la victime à déclencher involontairement une requête HTTP vers un site
            sur lequel elle est connectée — le serveur l'exécute car les cookies de session sont envoyés automatiquement.
        </p>
        <p style="margin-top:10px;">
            Contrairement au XSS (qui vole l'identité), le CSRF <strong>utilise</strong> l'identité existante
            sans avoir besoin de la connaître. La victime n'a souvent qu'à visiter une page piégée
            ou cliquer sur un lien.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Pourquoi le navigateur envoie les cookies automatiquement</div>
    <div class="theory-box">
        <p>
            Quand vous vous connectez sur un site, le serveur crée une <strong>session</strong> et place un cookie
            dans votre navigateur (ex: <code>PHPSESSID=abc123</code>). Ce cookie identifie votre session.
        </p>
        <p style="margin-top:10px;">
            Le comportement fondamental des navigateurs est d'<strong>envoyer automatiquement tous les cookies</strong>
            associés à un domaine avec chaque requête vers ce domaine — quelle que soit l'origine de la requête.
            C'est ce comportement que le CSRF exploite.
        </p>
        <p style="margin-top:10px;">
            Autrement dit : si une page sur <em>attacker.example</em> déclenche une requête vers <em>banque.example</em>,
            le navigateur y joint le cookie de session de <em>banque.example</em>. Le serveur ne peut pas
            distinguer cette requête d'une action légitime de l'utilisateur.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Scénario d'attaque pas à pas</div>
    <div class="exploit-steps">
        <div class="exploit-step">
            <div class="exploit-step-num">1</div>
            <div class="exploit-step-content">
                <strong>Alice est connectée sur banque.example</strong><br>
                Son navigateur possède un cookie de session valide pour ce domaine.
                Elle n'a pas besoin d'être active sur le site — il suffit qu'elle soit connectée.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">2</div>
            <div class="exploit-step-content">
                <strong>Alice visite attacker.example</strong><br>
                Ce site contient un formulaire HTML invisible qui cible <em>banque.example/virement</em>.
                Un script le soumet automatiquement au chargement de la page — Alice ne voit rien.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">3</div>
            <div class="exploit-step-content">
                <strong>Le navigateur envoie la requête avec le cookie</strong><br>
                La requête POST arrive sur <em>banque.example</em> avec le cookie de session d'Alice.
                Le serveur la reçoit, vérifie la session → Alice est connectée → il exécute l'action.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">4</div>
            <div class="exploit-step-content">
                <strong>L'action est exécutée à l'insu d'Alice</strong><br>
                Virement effectué, email modifié, mot de passe changé... Sans que l'attaquant
                ait eu besoin de connaître les identifiants ou le cookie d'Alice.
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">Pourquoi le token CSRF fonctionne</div>
    <div class="theory-box">
        <p>
            Le token CSRF est une valeur <strong>aléatoire secrète</strong> générée par le serveur,
            placée dans un champ caché du formulaire HTML et stockée en session côté serveur.
        </p>
        <p style="margin-top:10px;">
            Quand le formulaire est soumis, le serveur compare le token reçu avec celui en session.
            Un site tiers ne peut pas connaître ce token — il n'a pas accès au HTML de <em>banque.example</em>
            (politique Same-Origin). Sa requête forgée arrivera sans token, ou avec un token invalide → rejetée.
        </p>
        <p style="margin-top:10px;">
            Le principe clé : le cookie est envoyé <em>automatiquement</em> par le navigateur,
            mais le token doit être <em>explicitement</em> inclus dans le formulaire — ce que seul
            le site légitime peut faire.
        </p>
    </div>
</div>

<!-- ETAT COURANT -->
<div class="section">
    <div class="section-title">État de session simulé</div>
    <div class="result-box result-info">
        <span class="text-mono" style="font-size:12px;color:var(--text-dim);">Email de l'utilisateur connecté :</span><br>
        <strong style="font-size:16px;"><?= htmlspecialchars($_SESSION['fake_email']) ?></strong>
    </div>
</div>

<!-- DEMO VULNERABLE -->
<div class="section" id="demo-vuln">
    <div class="section-title">Démonstration — Formulaire sans protection CSRF</div>

    <div class="alert alert-danger">
        <span class="alert-icon">💀</span>
        <div>
            Ce formulaire ne vérifie pas l'origine de la requête. Un site tiers pourrait soumettre ce formulaire
            à votre place avec un <code>&lt;form&gt;</code> caché en autosubmit.
        </div>
    </div>

    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge">Changement d'email (vulnérable)</span>
            <span class="demo-warning">⚠️ Pas de token CSRF</span>
        </div>
        <div class="demo-body">
            <?php if ($vuln_action_done): ?>
            <div class="alert alert-warning mb-4">
                <span class="alert-icon">💀</span>
                Email modifié ! N'importe quel site tiers aurait pu faire ça à votre insu.
            </div>
            <?php endif; ?>

            <form class="demo-form" method="POST" action="/?page=csrf#demo-vuln">
                <div class="form-group">
                    <label class="form-label">Nouvel email</label>
                    <input type="email" name="vuln_new_email" class="form-input" placeholder="hacker@attacker.example" value="hacker@attacker.example">
                </div>
                <button type="submit" class="btn btn-danger">📧 Changer l'email (vulnérable)</button>
            </form>

            <div style="margin-top:20px;background:var(--bg3);border:1px solid var(--border2);border-radius:var(--radius);padding:16px;">
                <div class="text-mono" style="font-size:11px;color:var(--text-dim);margin-bottom:8px;">Simulation — Page attacker.example avec autosubmit :</div>
                <pre style="margin:0;font-size:12px;"><code class="language-html">&lt;!-- Sur attacker.example : s'exécute dès le chargement --&gt;
&lt;form id="f" method="POST"
      action="https://cible.example/?page=csrf"
      style="display:none"&gt;
  &lt;input name="vuln_new_email" value="hacker@attacker.example"&gt;
&lt;/form&gt;
&lt;script&gt;document.getElementById('f').submit()&lt;/script&gt;</code></pre>
            </div>
        </div>
    </div>
</div>

<!-- DEMO SECURISEE -->
<div class="section" id="demo-safe">
    <div class="section-title">Démonstration — Formulaire avec token CSRF</div>
    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge" style="color:var(--green);">Changement d'email (sécurisé)</span>
            <span style="font-family:var(--font-mono);font-size:10px;color:var(--green);background:rgba(34,211,160,.1);border:1px solid rgba(34,211,160,.25);padding:3px 10px;border-radius:20px;">✅ Token CSRF</span>
        </div>
        <div class="demo-body">
            <?php if ($csrf_error): ?>
            <div class="alert alert-danger mb-4">
                <span class="alert-icon">🛡️</span>
                <strong>Attaque CSRF bloquée !</strong> Token invalide ou manquant.
            </div>
            <?php elseif ($safe_action_done): ?>
            <div class="alert alert-success mb-4">
                <span class="alert-icon">✅</span>
                Email modifié avec succès — action légitime vérifiée.
            </div>
            <?php endif; ?>

            <form class="demo-form" method="POST" action="/?page=csrf#demo-safe">
                <!-- ✅ Token CSRF caché dans le formulaire -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <div class="form-group">
                    <label class="form-label">Nouvel email</label>
                    <input type="email" name="safe_new_email" class="form-input" placeholder="nouveau@email.com">
                </div>
                <div style="font-size:12px;color:var(--text-dim);font-family:var(--font-mono);">
                    Token actuel : <code style="font-size:11px;"><?= substr(htmlspecialchars($_SESSION['csrf_token']), 0, 16) ?>...</code>
                </div>
                <button type="submit" class="btn btn-success">📧 Changer l'email (sécurisé)</button>
            </form>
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
                <strong>Identifier une action sensible sans token</strong><br>
                Analyser les formulaires avec les outils développeur. Un formulaire sans champ caché de token CSRF est potentiellement vulnérable.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">2</div>
            <div class="exploit-step-content">
                <strong>Créer la page piège</strong><br>
                Héberger sur un domaine contrôlé un formulaire HTML auto-soumis pointant vers la cible. Peut être déclenché par une image, un iframe ou JS.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">3</div>
            <div class="exploit-step-content">
                <strong>Attirer la victime</strong><br>
                Envoyer un lien par email/réseaux sociaux. La victime doit être connectée sur le site cible. Dès qu'elle charge la page, l'action est exécutée.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">4</div>
            <div class="exploit-step-content">
                <strong>Prendre le contrôle du compte</strong><br>
                Changer l'email → demander une réinitialisation du mot de passe → connexion avec le nouvel email → compte compromis.
            </div>
        </div>
    </div>
</div>

<!-- CODE COMPARE -->
<div class="section">
    <div class="section-title">Code vulnérable vs code sécurisé</div>
    <div class="code-compare">
        <div class="code-panel">
            <div class="code-panel-header vuln">💀 Vulnérable</div>
            <pre><code class="language-php">// ⚠️ Aucune vérification d'origine
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_email = $_POST['email'];
    // Mise à jour directe !
    updateUserEmail(
        $_SESSION['user_id'],
        $new_email
    );
}
</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">✅ Sécurisé</div>
            <pre><code class="language-php">// ✅ Génération du token en session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
}

// ✅ Dans le formulaire HTML :
// &lt;input type="hidden" name="csrf_token"
//   value="&lt;?= $_SESSION['csrf_token'] ?&gt;"&gt;

// ✅ Vérification à la réception
if ($_POST['csrf_token']
    !== $_SESSION['csrf_token']) {
    http_response_code(403);
    die('CSRF détecté');
}
// Régénérer après usage
$_SESSION['csrf_token'] =
    bin2hex(random_bytes(32));
</code></pre>
        </div>
    </div>

    <div class="theory-box mt-4">
        <h2>🛡️ Parade complète</h2>
        <ul>
            <li>Token CSRF unique par session, régénéré après chaque action sensible</li>
            <li>Vérifier l'en-tête <code>Referer</code> / <code>Origin</code> comme couche supplémentaire</li>
            <li>Utiliser l'attribut <code>SameSite=Strict</code> (ou <code>Lax</code>) sur les cookies</li>
            <li>Double Submit Cookie pattern comme alternative</li>
            <li>Les frameworks modernes (Symfony, Laravel) gèrent ça automatiquement</li>
        </ul>
    </div>
</div>
