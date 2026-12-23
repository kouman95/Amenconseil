# Amen Conseils — site Laravel

Site francophone d’Amen Conseils construit avec Laravel. Les pages publiques sont l’accueil (`/`), les services (`/services`), À propos (`/a-propos`) et le contact (`/contact`).

Le formulaire transmet les demandes par le système de courrier Laravel à `CONTACT_RECIPIENT`. Les sujets sont ceux de l’ancien site Amen Conseils. L’envoi réel nécessite de configurer le serveur SMTP dans le fichier `.env`; aucune base de données n’est requise pour les pages et le formulaire.

Voir [INSTALLATION.md](INSTALLATION.md) pour les prérequis, la configuration du serveur et les paramètres de messagerie.
