<?php ?>

<div class="page-header">
    <span class="page-label">Cryptographie — Fondamentaux</span>
    <h1 class="page-title">Cryptographie</h1>
    <p class="page-desc">
        Les bases de la cryptographie utilisée dans le web : chiffrement symétrique, asymétrique,
        certificats TLS, clés SSH et signatures PGP.
    </p>
</div>

<div class="section">
    <div class="section-title">Qu'est-ce que la cryptographie ?</div>
    <div class="theory-box">
        <p>
            La <strong>cryptographie</strong> est l'ensemble des techniques permettant de protéger l'information
            contre les accès non autorisés, d'en garantir l'intégrité et d'authentifier les parties communicantes.
            Sur le web, elle est omniprésente : HTTPS, authentification, signatures de code, emails chiffrés.
        </p>
        <p style="margin-top:10px;">
            On distingue deux grandes familles : le <strong>chiffrement symétrique</strong> (une clé partagée, rapide,
            pour chiffrer des volumes de données) et le <strong>chiffrement asymétrique</strong> (paire clé publique / privée,
            pour l'échange sécurisé de clés et les signatures). En pratique, les deux sont combinés — c'est le fonctionnement de TLS/HTTPS.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Chiffrement symétrique vs asymétrique</div>
    <div class="theory-box">
        <h2>🔑 Symétrique (ex: AES)</h2>
        <p>
            Une seule clé pour chiffrer et déchiffrer. Très rapide, utilisé pour le chiffrement de données volumineuses.
            Problème : comment partager la clé de façon sécurisée ?
        </p>
        <ul>
            <li>AES-256 : standard actuel, utilisé dans HTTPS pour les données</li>
            <li>Clé de 256 bits = 2<sup>256</sup> = 115 792 089 237 316 195 423 570 985 008 687 907 853 269 984 665 640 564 039 457 584 007 913 129 639 936 combinaisons possibles</li>
        </ul>
        <h2 style="margin-top:16px;">🔐 Asymétrique (ex: RSA, Ed25519)</h2>
        <p>
            Paire de clés : une <strong>publique</strong> (partageable) et une <strong>privée</strong> (secrète).
            Ce qui est chiffré avec la publique ne peut être déchiffré qu'avec la privée, et vice versa.
        </p>
        <ul>
            <li>Résout le problème de distribution de clés</li>
            <li>Plus lent → utilisé pour échanger la clé symétrique (HTTPS = les deux combinés)</li>
            <li>Signature numérique : signer avec la privée, vérifier avec la publique</li>
        </ul>
    </div>
</div>

<div class="section">
    <div class="section-title">HTTPS et TLS</div>
    <div class="theory-box">
        <h2>🌐 Comment fonctionne HTTPS</h2>
        <p>HTTPS = HTTP + TLS (Transport Layer Security). La connexion passe par plusieurs étapes :</p>
        <ul>
            <li><strong>1. ClientHello</strong> : Le navigateur annonce les algorithmes supportés</li>
            <li><strong>2. Certificat</strong> : Le serveur envoie son certificat (clé publique + identité)</li>
            <li><strong>3. Vérification CA</strong> : Le navigateur vérifie que le certificat est signé par une autorité de confiance</li>
            <li><strong>4. Handshake</strong> : Échange d'une clé de session symétrique via chiffrement asymétrique</li>
            <li><strong>5. Tunnel chiffré</strong> : Toutes les données transitent via AES avec la clé de session</li>
        </ul>
        <h2 style="margin-top:16px;">⚠️ Attaque Man in the Middle</h2>
        <p>
            Sans HTTPS, un attaquant entre le client et le serveur peut lire et modifier tout le trafic.
            Avec HTTPS bien configuré, cette attaque est impossible sauf compromission d'une CA.
        </p>
    </div>
</div>

<div class="section">
    <div class="section-title">Clés SSH</div>
    <div class="theory-box">
        <h2>💻 Authentification par clé SSH</h2>
        <p>
            Plutôt que d'utiliser un mot de passe pour se connecter à un serveur, on peut utiliser une paire de clés SSH.
            La clé publique est déposée sur le serveur, la privée ne quitte jamais votre machine.
        </p>
        <div class="code-panel" style="margin-top:12px;">
            <div class="code-panel-header safe">Génération d'une paire de clés SSH</div>
            <pre><code class="language-bash"># Générer une paire Ed25519 (recommandé)
ssh-keygen -t ed25519 -C "votre@email.com"

# Copier la clé publique sur le serveur
ssh-copy-id user@serveur.com

# Se connecter sans mot de passe
ssh user@serveur.com</code></pre>
        </div>
        <ul style="margin-top:12px;">
            <li><strong>~/.ssh/id_ed25519</strong> : Clé privée — ne jamais partager, protéger avec passphrase</li>
            <li><strong>~/.ssh/id_ed25519.pub</strong> : Clé publique — peut être partagée librement</li>
            <li>Sur le serveur : <code>~/.ssh/authorized_keys</code> contient les clés autorisées</li>
        </ul>
    </div>
</div>

<div class="section">
    <div class="section-title">PGP — Pretty Good Privacy</div>
    <div class="theory-box">
        <h2>✉️ Signature et chiffrement de messages</h2>
        <p>
            PGP utilise le chiffrement asymétrique pour <strong>signer</strong> et <strong>chiffrer</strong> des emails ou fichiers.
        </p>
        <ul>
            <li><strong>Chiffrer</strong> avec la clé publique du destinataire → seul lui peut lire</li>
            <li><strong>Signer</strong> avec votre clé privée → les autres vérifient avec votre clé publique</li>
            <li>Garantit : confidentialité + authenticité + intégrité</li>
            <li>Utilisé par les développeurs pour signer des commits Git, des releases logicielles</li>
        </ul>
        <div class="code-panel" style="margin-top:12px;">
            <div class="code-panel-header safe">Signer des commits Git avec GPG</div>
            <pre><code class="language-bash"># Générer une clé GPG
gpg --gen-key

# Configurer Git pour signer
git config --global user.signingkey KEYID
git config --global commit.gpgsign true

# Commit signé automatiquement
git commit -m "feat: nouvelle fonctionnalité"</code></pre>
        </div>
    </div>
</div>

<div class="section">
    <div class="section-title">Résumé des algorithmes</div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Algorithme</th>
                    <th>Type</th>
                    <th>Usage</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>MD5</code></td>
                    <td>Hash</td>
                    <td>Checksums fichiers (pas mots de passe)</td>
                    <td style="color:var(--red);">⚠️ Cassé</td>
                </tr>
                <tr>
                    <td><code>SHA-1</code></td>
                    <td>Hash</td>
                    <td>Git (identifiant commits)</td>
                    <td style="color:var(--yellow);">⚠️ Obsolète</td>
                </tr>
                <tr>
                    <td><code>SHA-256</code></td>
                    <td>Hash</td>
                    <td>Intégrité de fichiers, blockchain</td>
                    <td style="color:var(--green);">✅ OK</td>
                </tr>
                <tr>
                    <td><code>bcrypt</code></td>
                    <td>Hash lent</td>
                    <td>Mots de passe</td>
                    <td style="color:var(--green);">✅ Recommandé</td>
                </tr>
                <tr>
                    <td><code>Argon2id</code></td>
                    <td>Hash lent</td>
                    <td>Mots de passe</td>
                    <td style="color:var(--green);">✅ Meilleur choix</td>
                </tr>
                <tr>
                    <td><code>AES-256</code></td>
                    <td>Symétrique</td>
                    <td>Chiffrement données, TLS</td>
                    <td style="color:var(--green);">✅ Standard</td>
                </tr>
                <tr>
                    <td><code>RSA-4096</code></td>
                    <td>Asymétrique</td>
                    <td>Certificats TLS, SSH</td>
                    <td style="color:var(--green);">✅ OK</td>
                </tr>
                <tr>
                    <td><code>Ed25519</code></td>
                    <td>Asymétrique</td>
                    <td>SSH, signatures</td>
                    <td style="color:var(--green);">✅ Recommandé</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
