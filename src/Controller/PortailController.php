<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Ce contrôleur gère toutes les pages du site.
// Une méthode = une page :
//   - #[Route('/adresse', name: 'nom')] dit à quelle adresse répond la page
//   - $this->render('fichier.html.twig', [données]) affiche le template avec ces données
final class PortailController extends AbstractController
{
    // Page d'accueil (en anglais), adresse : /
    #[Route('/', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/index.html.twig', [
            'groupeTp' => 'A1',
        ]);
    }

    // Page "Pour en savoir plus" : mes loisirs avec photos, adresse : /loisirs
    #[Route('/loisirs', name: 'app_loisirs')]
    public function loisirs(): Response
    {
        // Chaque loisir : un titre, une image (rangée dans public/images) et un texte
        $loisirs = [
            ['titre' => 'Sport', 'image' => 'images/sport.svg', 'texte' => 'Je pratique le football avec mes amis chaque semaine.'],
            ['titre' => 'Musique', 'image' => 'images/musique.svg', 'texte' => "J'écoute beaucoup de musique et j'aime découvrir de nouveaux artistes."],
            ['titre' => 'Informatique', 'image' => 'images/informatique.svg', 'texte' => "J'aime monter des PC et tester des réseaux chez moi."],
        ];

        return $this->render('portail/loisirs.html.twig', [
            'loisirs' => $loisirs,
        ]);
    }

    // Page CV, adresse : /cv
    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'poste' => 'Administrateur réseaux et sécurité',
            'age' => 19,
            'formations' => [
                ['date' => '2026 - 2029', 'titre' => 'BUT Réseaux et Télécommunications, Université Jean Monnet (Saint-Étienne)'],
                ['date' => '2026', 'titre' => 'Baccalauréat général'],
            ],
            'experiences' => [
                ['date' => 'Été 2026', 'titre' => 'Job d\'été : employé polyvalent (exemple, à adapter)'],
                ['date' => '2025', 'titre' => 'Stage d\'observation en entreprise informatique (exemple, à adapter)'],
            ],
            'competences' => [
                'Réseaux : adressage IP, câblage, configuration de switchs et routeurs',
                'Programmation : Python, HTML/CSS, Symfony',
                'Systèmes : Windows, Linux (bases)',
                'Langues : Français, Anglais',
            ],
        ]);
    }

    // Page E-portfolio de compétences, adresse : /portfolio
    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        // Les 3 compétences du BUT R&T en 1re année. Pour chacune :
        //   - niveau : mon auto-évaluation sur 4 (1 = débutant, 4 = autonome)
        //   - synthese : ce que je sais faire aujourd'hui
        //   - preuves : un extrait ciblé par apprentissage critique (AC), avec son image dans public/images/portfolio
        //   - analyse et progression : mon analyse réflexive (modèle de Gibbs) et mon plan pour progresser
        $competences = [
            [
                'nom' => 'RT1 - Administrer les réseaux et l\'Internet',
                'niveau' => 3,
                'synthese' => 'Je sais configurer un switch Cisco (VLAN, trunk 802.1Q, sauvegarde de la configuration par TFTP) et vérifier la connectivité avec ping. J\'ai encore besoin d\'aide pour trouver seul l\'origine d\'une panne.',
                'preuves' => [
                    [
                        'ac' => 'AC11.03',
                        'titre' => 'Créer des VLAN sur un switch Cisco',
                        'image' => 'images/portfolio/rt1-vlan.png',
                        'texte' => 'TP réseaux locaux, en groupe : création des VLAN 3 « utilisateurs » et 4 « direction », affectation des ports en mode access, puis vérification avec show vlan brief.',
                    ],
                    [
                        'ac' => 'AC11.05',
                        'titre' => 'Repérer une panne avec ping',
                        'image' => 'images/portfolio/rt1-ping.png',
                        'texte' => 'Le ping vers 192.168.20.43 échoue (hôte inaccessible) alors que 192.168.20.41 répond : ce test permet de localiser le problème avant de vérifier la configuration du switch.',
                    ],
                    [
                        'ac' => 'AC11.06',
                        'titre' => 'Installer un poste client Linux',
                        'image' => 'images/portfolio/rt1-vm.jpg',
                        'texte' => 'DM1 : installation d\'une machine virtuelle Ubuntu sous VirtualBox, puis installation de logiciels en ligne de commande avec apt.',
                    ],
                ],
                'analyse' => 'Au début, la syntaxe des commandes Cisco me paraissait compliquée. En vérifiant chaque étape (show vlan brief, show interface trunk), j\'ai compris la logique des VLAN. Le plus difficile a été de comprendre pourquoi un ping échouait : j\'ai appris à tester étape par étape avant de modifier la configuration.',
                'progression' => 'Refaire les configurations sur Packet Tracer sans le sujet, et m\'entraîner au dépannage avec des pannes volontaires.',
            ],
            [
                'nom' => 'RT2 - Connecter les entreprises et les usagers',
                'niveau' => 2,
                'synthese' => 'Je sais utiliser des appareils de mesure professionnels (Fluke CableIQ, NetAlly AirCheck G2), relever des mesures et les analyser pour proposer des solutions chiffrées.',
                'preuves' => [
                    [
                        'ac' => 'AC12.01',
                        'titre' => 'Mesurer la couverture Wi-Fi',
                        'image' => 'images/portfolio/rt2-snr.png',
                        'texte' => 'SAE1.03, équipe 5 : audit du réseau eduroam sur 33 zones des bâtiments C, E, F et G avec l\'AirCheck G2. SNR moyen de 31 dB ; la zone 10 est faible et la zone 11 (cour) n\'a pas de signal.',
                    ],
                    [
                        'ac' => 'AC12.03',
                        'titre' => 'Qualifier un câblage cuivre',
                        'image' => 'images/portfolio/rt2-cableiq.png',
                        'texte' => 'Recette de la salle G007 : 32 liens testés au Fluke CableIQ, 31 qualifiés en 1000BASE-T. Le lien C3 est disqualifié : l\'écran montre une inversion de fils sur le noyau, qu\'il faut refaire.',
                    ],
                    [
                        'ac' => 'AC12.05',
                        'titre' => 'Présenter un devis à un client',
                        'image' => 'images/portfolio/rt2-devis.png',
                        'texte' => 'Devis justifié pour recâbler la salle G007 (Legrand, catégorie 6 blindée) : 14 077,08 € TTC. J\'ai aussi présenté en anglais l\'analyse de la panne du Wi-Fi eduroam de l\'IUT.',
                    ],
                ],
                'analyse' => 'Au début, les valeurs bougeaient pendant la mesure et certaines données du testeur étaient à corriger : j\'ai appris à attendre que la mesure se stabilise et à vérifier les valeurs. Le lien C3 m\'a montré qu\'un câble de bonne longueur peut quand même être défectueux : il faut lire le schéma de câblage. Présenter nos résultats m\'a obligé à expliquer simplement des données techniques.',
                'progression' => 'Mieux comprendre les grandeurs mesurées (dBm, SNR) et travailler la modélisation mathématique des signaux (AC12.02), que je n\'ai pas encore prouvée.',
            ],
            [
                'nom' => 'RT3 - Créer des outils et des applications informatiques pour les R&T',
                'niveau' => 3,
                'synthese' => 'Je sais utiliser un système Linux en ligne de commande, écrire un même algorithme en Python et en C, et créer un site web avec Symfony en le versionnant avec Git.',
                'preuves' => [
                    [
                        'ac' => 'AC13.01',
                        'titre' => 'Utiliser Linux en ligne de commande',
                        'image' => 'images/portfolio/rt3-gameshell.png',
                        'texte' => 'GameShell : 44 missions réussies sur ma machine virtuelle Ubuntu (cd, mv, rm, find, grep, pipes, redirections, droits avec chmod, processus).',
                    ],
                    [
                        'ac' => 'AC13.03',
                        'titre' => 'Traduire un algorithme en Python et en C',
                        'image' => 'images/portfolio/rt3-code.png',
                        'texte' => 'TP de programmation : la même calculatrice écrite dans les deux langages, avec les cas d\'erreur (division par zéro, racine d\'un nombre négatif).',
                    ],
                    [
                        'ac' => 'AC13.04',
                        'titre' => 'Créer un site web avec Symfony',
                        'image' => 'images/portfolio/rt3-site.jpg',
                        'texte' => 'SAE1.04 : ce site (routes, contrôleur, templates Twig, Bootstrap), versionné avec Git et publié sur GitHub.',
                    ],
                ],
                'analyse' => 'GameShell m\'a fait progresser vite, car chaque mission demande d\'utiliser une vraie commande. Passer du Python au C m\'a montré ce qui change pour un même algorithme (types, printf, accolades). Pour le site, le plus dur a été de comprendre le lien entre route, contrôleur et template.',
                'progression' => 'Écrire des programmes plus longs sans aide et utiliser Git plus régulièrement (commits fréquents, travail à plusieurs).',
            ],
        ];

        return $this->render('portail/portfolio.html.twig', [
            'competences' => $competences,
        ]);
    }

    // Formulaire d'inscription (sans base de données), adresse : /inscription
    // Une fois le formulaire bien rempli, le visiteur peut imprimer mon CV en PDF.
    #[Route('/inscription', name: 'app_inscription')]
    public function inscription(Request $request): Response
    {
        // On récupère ce que le visiteur a tapé (vide si le formulaire n'a pas été envoyé)
        $nom = trim($request->request->get('nom', ''));
        $prenom = trim($request->request->get('prenom', ''));
        $email = trim($request->request->get('email', ''));

        // Le formulaire a-t-il été envoyé ? Et est-il bien rempli ?
        $envoye = $request->isMethod('POST');
        $valide = $envoye && $nom !== '' && $prenom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL);

        return $this->render('portail/inscription.html.twig', [
            'envoye' => $envoye,
            'valide' => $valide,
            'prenom' => $prenom,
        ]);
    }
}
