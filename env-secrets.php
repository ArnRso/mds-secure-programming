<?php ?>

<div class="page-header">
    <span class="page-label">Bonnes pratiques</span>
    <h1 class="page-title">Fichiers .env & Secrets</h1>
    <p class="page-desc">
        La gestion des secrets (clés API, mots de passe de base de données, tokens)
        est une source fréquente de fuites de données critiques.
    </p>
</div>

<div class="section">
    <div class="section-title">Qu'est-ce qu'un secret applicatif ?</div>
    <div class="theory-box">
        <p>
            Un <strong>secret applicatif</strong> est toute information confidentielle dont une application a besoin
            pour fonctionner : clé API, mot de passe de base de données, token d'accès, clé de chiffrement,
            certificat privé. Ces informations ne doivent <strong>jamais</strong> apparaître dans le code source.
        </p>
        <p style="margin-top:10px;">
            Le fichier <code>.env</code> est le moyen standard d'injecter ces secrets dans une application
            via des variables d'environnement, séparément du code. Il doit rester local à chaque environnement
            et ne jamais être commis dans un dépôt Git — même privé.
        </p>
    </div>
</div>

<div class="alert alert-danger">
    <span class="alert-icon">💀</span>
    <div>
        Des milliers de credentials sont exposés chaque jour sur GitHub par des développeurs
        qui committent leurs fichiers <code>.env</code> ou hardcodent des secrets dans le code.
        Des bots scannent en temps réel les nouveaux commits publics.
    </div>
</div>

<div class="section">
    <div class="section-title">Pourquoi ne jamais committer les secrets</div>
    <div class="theory-box">
        <h2>🧠 Le problème</h2>
        <p>
            Le code source est souvent partagé (GitHub, GitLab, collègues). Si une clé API ou un mot de passe
            se retrouve dans un commit, il reste dans <strong>l'historique Git pour toujours</strong>,
            même si vous le supprimez dans un commit suivant.
        </p>
        <ul>
            <li>Clés AWS/GCP/Azure → des milliers d'euros de factures en quelques heures</li>
            <li>Credentials de base de données → exfiltration complète</li>
            <li>Tokens Stripe/PayPal → fraude financière</li>
            <li><code>git log</code> expose tout l'historique, même les branches supprimées</li>
        </ul>
    </div>
</div>

<!-- CODE COMPARE -->
<div class="section">
    <div class="section-title">Code vulnérable vs code sécurisé</div>
    <div class="code-compare">
        <div class="code-panel">
            <div class="code-panel-header vuln">💀 Ne jamais faire</div>
            <pre><code class="language-php">// ⚠️ Secrets en dur dans le code
$db_password = "S3cr3tP@ssw0rd!";
$api_key     = "sk_live_abc123xyz789";
$smtp_pass   = "emailpassword42";

$db = new PDO(
    "mysql:host=db;dbname=myapp",
    "root",
    $db_password  // 💥 Dans git pour toujours
);

// Même problème dans les fichiers de config
// config.php, database.php, settings.php...
</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">✅ Bonne pratique</div>
            <pre><code class="language-php">// ✅ Lire depuis les variables d'environnement
$db_password = $_ENV['DB_PASSWORD']
            ?? getenv('DB_PASSWORD');

$api_key = $_ENV['STRIPE_SECRET_KEY']
        ?? getenv('STRIPE_SECRET_KEY');

// Avec une lib comme vlucas/phpdotenv :
// $dotenv = Dotenv::createImmutable(__DIR__);
// $dotenv->load();
// $dotenv->required(['DB_PASSWORD', 'API_KEY']);

$db = new PDO(
    "mysql:host=" . $_ENV['DB_HOST'],
    $_ENV['DB_USER'],
    $_ENV['DB_PASSWORD']
);
</code></pre>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">Structure recommandée</div>
    <div class="theory-box">
        <h2>📁 Organisation des fichiers</h2>
        <div class="code-panel" style="margin-bottom:12px;">
            <div class="code-panel-header safe">Fichier .env (jamais commité)</div>
            <pre><code class="language-bash"># .env — LOCAL UNIQUEMENT, jamais dans git
APP_ENV=development
APP_SECRET=une-chaine-aleatoire-longue

DB_HOST=localhost
DB_PORT=3306
DB_NAME=myapp
DB_USER=appuser
DB_PASSWORD=unMotDePasseSolide

STRIPE_SECRET_KEY=sk_live_XXXXX
MAILER_DSN=smtp://user:pass@smtp.example.com</code></pre>
        </div>
        <div class="code-panel" style="margin-bottom:12px;">
            <div class="code-panel-header safe">Fichier .env.example (commité)</div>
            <pre><code class="language-bash"># .env.example — Template SANS valeurs réelles
APP_ENV=development
APP_SECRET=

DB_HOST=localhost
DB_PORT=3306
DB_NAME=
DB_USER=
DB_PASSWORD=

STRIPE_SECRET_KEY=
MAILER_DSN=</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">.gitignore</div>
            <pre><code class="language-bash"># .gitignore — Toujours ignorer ces fichiers
.env
.env.local
.env.*.local
*.env

# Jamais de secrets dans ces fichiers non plus
config/secrets.yaml
config/credentials.json</code></pre>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">En cas de fuite — Procédure d'urgence</div>
    <div class="exploit-steps">
        <div class="exploit-step">
            <div class="exploit-step-num">1</div>
            <div class="exploit-step-content">
                <strong>Révoquer immédiatement</strong><br>
                Invalider la clé/credential exposé sur le tableau de bord du service concerné. Avant même de nettoyer git.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">2</div>
            <div class="exploit-step-content">
                <strong>Vérifier les logs d'accès</strong><br>
                Regarder si la clé a été utilisée après le commit. Évaluer l'étendue de la compromission.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">3</div>
            <div class="exploit-step-content">
                <strong>Nettoyer l'historique git</strong><br>
                Utiliser <code>git filter-branch</code> ou <code>BFG Repo Cleaner</code> pour supprimer le secret de l'historique.
                Force-pusher toutes les branches, notifier tous les contributeurs de refaire un clone.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">4</div>
            <div class="exploit-step-content">
                <strong>Générer de nouvelles credentials</strong><br>
                Créer une nouvelle clé, la déployer via les variables d'environnement. Auditer le reste du projet.
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">Outils de gestion des secrets</div>
    <div class="theory-box">
        <h2>🛠️ En production</h2>
        <ul>
            <li><strong>Docker Secrets / Kubernetes Secrets</strong> : injection en mémoire, jamais sur disque</li>
            <li><strong>HashiCorp Vault</strong> : gestionnaire de secrets centralisé pour équipes</li>
            <li><strong>AWS Secrets Manager / GCP Secret Manager</strong> : services cloud managés</li>
            <li><strong>GitHub Actions Secrets</strong> : variables chiffrées dans les pipelines CI/CD</li>
        </ul>
        <h2 style="margin-top:12px;">🔍 Détecter les fuites</h2>
        <ul>
            <li><strong>git-secrets</strong> : hook pre-commit pour bloquer les commits avec secrets</li>
            <li><strong>truffleHog</strong> : scanner l'historique git à la recherche de secrets</li>
            <li><strong>GitHub Secret Scanning</strong> : détection automatique sur les repos GitHub</li>
        </ul>
    </div>
</div>
