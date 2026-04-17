# SecureLab — Support de cours Sécurité Web B3

Site PHP interactif servant de support au module **Sécurité des Applications Web** (14h, B3 DW).

## 🚀 Lancement rapide

```bash
docker build -t securecours . && docker rm -f securecours 2>/dev/null; docker run -d -p 8080:80 --name securecours securecours && open http://localhost:8080
```

Pour arrêter / supprimer :

```bash
docker stop securecours && docker rm securecours
```

## 📁 Structure

```
securecours/
├── Dockerfile
├── public/
│   ├── index.php          # Router principal
│   ├── css/style.css
│   └── js/app.js
├── includes/
│   └── layout.php         # Template commun + nav
└── pages/
    ├── home.php
    ├── xss-reflected.php  # 💀 Faille active
    ├── xss-stored.php     # 💀 Faille active (SQLite)
    ├── sqli.php           # 💀 Faille active (SQLite)
    ├── csrf.php           # 💀 + ✅ comparaison
    ├── passwords.php      # Demo hashage interactif
    ├── cryptography.php   # Cours théorique
    ├── owasp.php          # Top 10 OWASP 2021
    ├── env-secrets.php    # Bonnes pratiques .env
    └── about.php
```

## ⚠️ Avertissement

Ce site contient des **failles de sécurité intentionnelles** à des fins pédagogiques.
Ne jamais déployer sur un serveur accessible publiquement.
À utiliser uniquement en local via Docker.

## 🛠️ Modules couverts

| Module               | Type                             | Faille active |
| -------------------- | -------------------------------- | ------------- |
| XSS Reflected        | Démo interactive                 | ✅            |
| XSS Stored           | Formulaire + SQLite              | ✅            |
| Injection SQL        | Login bypass                     | ✅            |
| CSRF                 | Comparaison avec/sans token      | ✅            |
| Mots de passe & Hash | Générateur de hash + brute force | —             |
| Cryptographie        | Cours théorique                  | —             |
| OWASP Top 10         | Référence                        | —             |
| Fichiers .env        | Bonnes pratiques                 | —             |
