<?php ?>

<div class="page-header">
    <span class="page-label">Failles Web — OWASP A05:2021</span>
    <h1 class="page-title">Clickjacking</h1>
    <p class="page-desc">
        Le clickjacking superpose une iframe invisible sur un élément cliquable légitime,
        poussant l'utilisateur à effectuer une action à son insu.
    </p>
</div>

<!-- DEFINITION -->
<div class="section">
    <div class="section-title">Qu'est-ce que le Clickjacking ?</div>
    <div class="theory-box">
        <p>
            Le <strong>Clickjacking</strong> (ou UI Redressing) est une attaque qui consiste à
            superposer une page cible dans une <code>&lt;iframe&gt;</code> transparente par-dessus
            une page piège. L'utilisateur pense cliquer sur un bouton inoffensif de la page piège,
            mais clique en réalité sur un élément de la page cible chargée dans l'iframe.
        </p>
        <p style="margin-top:10px;">
            L'attaque exploite le fait que les navigateurs chargent les iframes avec les cookies
            de session de l'utilisateur — il est donc authentifié sur le site cible sans le savoir.
            Un seul clic peut suffire à valider un virement, confirmer un achat ou modifier des paramètres de compte.
        </p>
    </div>
</div>

<!-- SCENARIO -->
<div class="section">
    <div class="section-title">Scénario d'attaque</div>
    <div class="exploit-steps">
        <div class="exploit-step">
            <div class="exploit-step-num">1</div>
            <div class="exploit-step-content">
                <strong>L'attaquant crée une page piège</strong><br>
                La page contient une iframe chargée avec <code>opacity: 0</code> qui pointe vers
                une action sensible du site cible (ex: <em>banque.example/confirmer-virement</em>).
                L'iframe est positionnée précisément par-dessus un faux bouton attrayant.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">2</div>
            <div class="exploit-step-content">
                <strong>La victime visite la page piège</strong><br>
                Elle est connectée sur le site cible (cookie de session valide).
                Elle voit un bouton "Gagner un cadeau" ou "Continuer" — elle clique.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">3</div>
            <div class="exploit-step-content">
                <strong>Le clic atterrit sur l'iframe invisible</strong><br>
                Le navigateur enregistre le clic sur le bouton de confirmation de l'iframe —
                le site cible reçoit la requête authentifiée et exécute l'action.
            </div>
        </div>
        <div class="exploit-step">
            <div class="exploit-step-num">4</div>
            <div class="exploit-step-content">
                <strong>L'action est exécutée à l'insu de la victime</strong><br>
                La victime ne voit que la page piège. Elle n'a aucune idée de ce qui vient de se passer.
            </div>
        </div>
    </div>
</div>

<!-- CODE ATTAQUE -->
<div class="section">
    <div class="section-title">Code d'une page piège typique</div>
    <div class="theory-box">
        <p>Voici la structure d'une attaque clickjacking basique :</p>
        <pre style="margin:12px 0;font-size:0.72rem;"><code class="language-html">&lt;!-- Page sur attacker.example --&gt;
&lt;style&gt;
  .trap {
    position: relative;
    width: 200px;
  }
  iframe {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    opacity: 0;          /* Invisible pour la victime */
    pointer-events: all; /* Capte les clics */
  }
  .fake-btn {
    display: block;
    width: 200px;
    padding: 12px;
    background: green;
    color: white;
    text-align: center;
  }
&lt;/style&gt;

&lt;div class="trap"&gt;
  &lt;!-- Le vrai bouton visible --&gt;
  &lt;span class="fake-btn"&gt;🎁 Réclamer mon cadeau&lt;/span&gt;

  &lt;!-- L'iframe invisible par-dessus --&gt;
  &lt;iframe src="https://banque.example/confirmer-virement?montant=500"&gt;
  &lt;/iframe&gt;
&lt;/div&gt;</code></pre>
    </div>
</div>

<!-- DEMO -->
<div class="section" id="demo-vuln">
    <div class="section-title">Démonstration — Visualisation de l'attaque</div>

    <div class="alert alert-warning">
        <span class="alert-icon">⚠️</span>
        <div>
            Cette démo rend l'iframe <strong>semi-transparente</strong> pour visualiser la superposition.
            Dans une vraie attaque, l'iframe est à <code>opacity: 0</code> — complètement invisible.
        </div>
    </div>

    <div class="demo-zone">
        <div class="demo-header">
            <span class="demo-badge">Simulation visuelle</span>
            <span class="demo-warning">⚠️ Iframe superposée</span>
        </div>
        <div class="demo-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">

                <!-- Ce que voit la victime -->
                <div>
                    <div style="font-family:var(--font-mono);font-size:0.61rem;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">👁️ Ce que voit la victime</div>
                    <div style="background:var(--bg3);border:1px solid var(--border2);border-radius:var(--radius);padding:32px 24px;text-align:center;">
                        <div style="font-size:1.4rem;margin-bottom:10px;">🎁</div>
                        <div style="font-size:0.78rem;color:var(--text-dim);margin-bottom:14px;">Vous avez gagné un cadeau !</div>
                        <div style="background:var(--green);color:#0d0f14;padding:10px 20px;border-radius:var(--radius);font-weight:700;font-family:var(--font-mono);font-size:0.78rem;cursor:pointer;display:inline-block;">
                            🎁 Réclamer mon cadeau
                        </div>
                    </div>
                </div>

                <!-- La réalité -->
                <div>
                    <div style="font-family:var(--font-mono);font-size:0.61rem;color:var(--accent);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">💀 La réalité (iframe à opacity:0.3 ici)</div>
                    <div style="position:relative;border-radius:var(--radius);overflow:hidden;">
                        <!-- Fond : page piège estompée -->
                        <div style="background:var(--bg3);border:1px solid var(--border2);border-radius:var(--radius);padding:32px 24px;text-align:center;opacity:0.25;">
                            <div style="font-size:1.4rem;margin-bottom:10px;">🎁</div>
                            <div style="font-size:0.78rem;margin-bottom:14px;">Vous avez gagné un cadeau !</div>
                            <div style="background:var(--green);color:#0d0f14;padding:10px 20px;border-radius:var(--radius);font-weight:700;font-family:var(--font-mono);font-size:0.78rem;display:inline-block;">
                                🎁 Réclamer mon cadeau
                            </div>
                        </div>
                        <!-- Iframe visible par-dessus — couvre toute la zone -->
                        <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(249,115,22,0.12);border:2px solid var(--accent);border-radius:var(--radius);">
                            <!-- Label en haut -->
                            <div style="position:absolute;top:8px;left:0;right:0;text-align:center;font-family:var(--font-mono);font-size:0.56rem;font-weight:700;color:var(--accent);">IFRAME superposée — banque.example — opacity: 0 en réalité</div>
                            <!-- Bouton aligné exactement sur le bouton cadeau en dessous -->
                            <div style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);white-space:nowrap;">
                                <div style="background:var(--accent);color:#fff;padding:10px 20px;border-radius:var(--radius);font-weight:700;font-family:var(--font-mono);font-size:0.78rem;cursor:pointer;">
                                    ✅ Confirmer le virement (500€)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- CODE COMPARE -->
<div class="section">
    <div class="section-title">Protection — Headers HTTP</div>
    <div class="code-compare">
        <div class="code-panel">
            <div class="code-panel-header vuln">💀 Sans protection</div>
            <pre><code class="language-http"># Aucun header X-Frame-Options
# Le site peut être chargé dans
# n'importe quelle iframe,
# depuis n'importe quel domaine.

# Résultat : vulnerable au
# clickjacking</code></pre>
        </div>
        <div class="code-panel">
            <div class="code-panel-header safe">✅ Avec protection</div>
            <pre><code class="language-apache"># Apache — .htaccess ou vhost
Header always set X-Frame-Options "DENY"

# Ou via Content-Security-Policy
Header always set Content-Security-Policy \
  "frame-ancestors 'none'"

# PHP
header('X-Frame-Options: DENY');
header("Content-Security-Policy: frame-ancestors 'none'")</code></pre>
        </div>
    </div>

    <div class="theory-box mt-4">
        <h2>🛡️ Parade complète</h2>
        <ul>
            <li><code>X-Frame-Options: DENY</code> — interdit tout chargement en iframe</li>
            <li><code>X-Frame-Options: SAMEORIGIN</code> — autorise uniquement le même domaine</li>
            <li><code>Content-Security-Policy: frame-ancestors 'none'</code> — équivalent moderne, plus flexible</li>
            <li>Les frameworks modernes (Symfony, Laravel) envoient ces headers par défaut</li>
            <li><strong>Différence avec CSRF</strong> : le clickjacking trompe visuellement l'utilisateur, le CSRF forge une requête en arrière-plan — les deux peuvent être combinés</li>
        </ul>
    </div>
</div>
