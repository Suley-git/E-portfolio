# E-portfolio : Suleyman Dja-Bouabdallah

Site de présentation (SAE1.04, BUT R&T 1re année) réalisé avec **Symfony 7.4** et **Bootstrap (thème Bootswatch Flatly)**.

Pages : Accueil (anglais), Loisirs, CV, E-portfolio de compétences, Inscription (formulaire → CV en PDF).

## Lancer le projet

Prérequis : PHP 8.3 ou plus, Composer (ou Symfony CLI).

```bash
git clone https://github.com/Suley-git/E-portfolio.git
cd E-portfolio
composer install          # ou : symfony composer install
symfony serve --no-tls    # ou : php -S 127.0.0.1:8000 -t public
```

Puis ouvrir http://127.0.0.1:8000

## Organisation

- `src/Controller/PortailController.php` : une méthode (et une route) par page
- `templates/base.html.twig` : squelette commun (thème, menu, pied de page)
- `templates/portail/` : une vue Twig par page
- `public/images/` : images du site
