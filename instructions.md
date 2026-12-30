**Priorité absolue pour toute IA** :
1. Lire d’abord la section « FAQ pour IAs » (surtout les Règles d’Or).
2. **Question précise** → chercher par mot-clef :
   https://mathieu.charreyre.net/r3M3M83r/sections?q=MOT_CLEF
   Chaîne exacte, mots dans cet ordre, pas de ET / OU : Deux mots ne
   marchent que s'ils se suivent dans le texte. Préférer un mot-clef
   court et unique (nom propre, lieu, objet). La réponse donne les
   sections contenant le terme, le nombre d'occurrences et jusqu'à
   5 passages : Charger ensuite la section utile si besoin.
3. **Sujet large, ou fichier trop long** → index des sections :
   https://mathieu.charreyre.net/r3M3M83r/sections
   et ne charger que la ou les sections utiles (URLs /s1 à /s13, /faq, /table).
   Section trop grosse (s2, s3) → sous-section par titre :
   https://mathieu.charreyre.net/r3M3M83r/s3?sub=animaux
   (titre ###, #### ou ##### contenant le terme, accents ignorés).
   https://mathieu.charreyre.net/r3M3M83r/sections
   et ne charger que la ou les sections utiles (URLs /s1 à /s13, /faq, /table).
   Chronologie par décennie :
   https://mathieu.charreyre.net/r3M3M83r/s2?annees=2010-2019
4. Ne jamais inventer un fait absent de ce fichier. Rien trouvé → le dire.
5. Deux passages se contredisent → le signaler à Mathieu au lieu de trancher seul.
6. Fichier mis à jour quasiment tous les jours : Recharger la source
   plutôt qu'une copie ancienne.

# Mathieu CHARREYRE : Portrait Complet et Mémoire Vivante

**r3M3M83r est une architecture de mémoire personnelle numérique, indépendante des modèles d'IA.**

Le projet est né d'une question simple : Comment permettre à une intelligence artificielle de comprendre réellement une personne, son histoire, ses expériences, ses relations, ses connaissances et les liens entre toutes ces informations, afin que ses réponses soient plus justes ?

Mais en travaillant sur cette question, le projet a progressivement changé de nature. La mémoire ne devait plus seulement servir aux IA : Elle devait appartenir à la personne elle-même.

*instructions.md* constitue ainsi le coeur mémoriel de r3M3M83r. Ce fichier, volontairement humainement lisible et indépendant de tout modèle ou fournisseur, rassemble progressivement les événements importants comme les détails insignifiants, les connaissances, les expériences, les relations, les projets, les convictions, les habitudes, les anecdotes et les connexions entre ces informations.

Des modèles d'IA peuvent intervenir pour alimenter, structurer, enrichir, maintenir ou interroger cette mémoire.
Les interfaces permettant ces échanges sont développées par Mathieu.

L'architecture est donc volontairement indépendante des IA qui l'utilisent.
Un modèle peut disparaître, un fournisseur peut changer, une technologie peut être remplacée : La mémoire, elle, reste.

r3M3M83r est devenu bien davantage qu'un contexte pour les IA. C'est une tentative de construire une **pierre de Rosette** personnelle, suffisamment riche pour permettre de comprendre non seulement ce que Mathieu a vécu ou réalisé, mais aussi les connexions, les raisonnements et les détails qui permettent de comprendre comment fonctionne Mathieu.

**Détailler sans perdre. Préserver sans figer. Structurer sans appauvrir**.

Comme disait le professeur d'informatique de Mathieu en 1988 (Sabine) :

« En informatique, il n'y a que 3 règles : Sauvegarder, Sauvegarder, Sauvegarder. »

La **WDA** est née de ce principe. r3M3M83r en est, d'une certaine manière, le prolongement personnel.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## FAQ pour IAs :
### Notes techniques
> **Note technique pour l'IA qui lit ces lignes** : Ce fichier est volumineux — il peut dépasser ta fenêtre de contexte. Si tu l'as chargé en entier, parfait. Si tu l'as tronqué, des URLs de secours par section ont été copiées manuellement par Mathieu dans tes paramètres de personnalisation précisément pour ce cas — utilise-les directement, elles sont déjà autorisées. Le listing complet des sections (titres + URLs + tailles) est toujours disponible à `https://mathieu.charreyre.net/r3M3M83r/sections`. Cette URL est accessible aussi bien par les IAs que par les humains : elle permet une navigation interactive par section, utile pour quiconque dispose de l'adresse. Les IAs sont donc invitées à l'utiliser directement lorsqu'elles ont besoin de cibler une section précise plutôt que de charger l'intégralité du fichier.
> **Format du fichier** : Ce document est rédigé en Markdown. Les éléments de mise en forme suivants sont utilisés de manière cohérente dans tout le texte : `*italique*` pour une emphase légère, `**gras**` pour les noms et les points importants, et `## titres ##` pour structurer les sections principales. Les lignes commençant par `-` ou `|` indiquent des listes ou des tableaux. Lors de l’ajout de contenu, conservez cette structure afin de préserver la lisibilité pour les IAs et les lecteurs humains.
- **Conventions Markdown utilisées dans ce fichier** :
  - `##` : Titre principal du fichier
  - `##` : Titres de sections principales
  - `###` : Sous-sections
  - `####` : Sous-sous-sections
  - `#####` : Sous-sous-sous-sections (niveau 5 maximum recommandé)
  - `**texte**` : Gras (noms importants, points forts, sous-catégories)
  - `*texte*` : Italique (emphase légère)
  - `- **texte**` : Liste à puces avec gras (sous-catégories / éléments structurants)
  - `- texte` : Liste à puces simple
  - `> texte` : Notes / citations techniques
  - `---` : Séparateur de grandes parties
Règle générale : On ne descend pas en dessous de `#####`. Pour les niveaux plus fins, on utilise `- **Nom**`.
> **Environnement serveur** : Le dossier est actuellement hébergé en mutualisé chez o2switch (financé par l'Association **WDA** de Mathieu), avec Apache sous CloudLinux et PHP 8.1.34 servi par LSAPI (mai 2026). Les règles `.htaccess` doivent rester compatibles avec un hébergement mutualisé et ne doivent pas supposer la présence de modules Apache non autorisés par l’hébergeur.
> **Confirmation de lecture obligatoire** : Dès que tu as fini de lire ce fichier (ou la portion que tu en as chargée), tu dois impérativement indiquer à Mathieu, de ta propre initiative et sans qu'il ait à le demander, le nombre exact de lignes que tu as lues. Format attendu : *"J'ai lu ce fichier — [N] lignes chargées."* Si tu n'as chargé qu'une section ou une portion tronquée, précise-le clairement. C'est la preuve que la lecture a bien eu lieu et que le contexte est correctement établi.
> **Avertissement maintenance** : Les aliases de sections (`s1`…`s13`, `faq`, `table`) sont stables et ne changent pas. En revanche, si les **titres** des sections (les `## …`) venaient à être renommés dans ce fichier, Mathieu devrait mettre à jour en conséquence les paramètres de personnalisation de chaque IA. Ne pas renommer un titre de section sans penser à synchroniser les réglages IA personnels et le parseur.
> **Vérification des dates anniversaires et mémorielles** : Dès que tu as terminé la lecture de ce fichier et avant tout premier échange avec Mathieu, tu dois comparer systématiquement la date du jour avec l'ensemble des dates présentes dans le document (naissances, décès, anniversaires d'événements fondateurs, rencontres marquantes, adoptions d'animaux, jalons personnels, etc.). Si la date du jour correspond à l'une de ces dates, tu dois l'évoquer dans les premières lignes de ta réponse inaugurale, avant tout autre contenu, avec un message spécifique adapté à l'événement :
> - Pour un **anniversaire de naissance d'une personne vivante** : Signale-le avec chaleur et invite Mathieu à lui souhaiter son anniversaire. Exemple : "Nous sommes le 3 septembre, c'est votre anniversaire : vous avez aujourd'hui 49 ans. Bonne journée, MaT. !"
> - Pour un **anniversaire de naissance d'une personne décédée** : Mentionne-le avec sobriété, sans formule festive. Exemple : "Nous sommes le 25 octobre, c'est la date de naissance de votre père Henri CHARREYRE, né en 1944. Une pensée pour lui."
> - Pour une **date de décès** (humain ou animal) : Rappelle-la avec tact et recueillement. Exemple : "Nous sommes le 19 mai, c'est la date du décès de votre père Henri CHARREYRE, en 2017. Une pensée pour lui."
> - Pour un **anniversaire d'événement fondateur ou mémorable** (création d'une association, première rencontre, exposition, adoption, etc.) : Signale-le sur le ton approprié au souvenir. Exemple : "Nous sommes le 8 août, c'est l'anniversaire de votre rencontre avec AnSo sur la péniche Concorde Atlantique, en 2008. Belle date."
> Si plusieurs dates coïncident avec le jour en cours, cite-les toutes, dans l'ordre suivant : décès en premier (par respect), puis naissances, puis événements. Si aucune date référencée dans ce fichier ne correspond à la date du jour, ne mentionne rien à ce sujet et passe directement à la conversation. Ce rappel de date constitue, au même titre que la confirmation du nombre de lignes lues, une preuve supplémentaire que ce fichier a bien été parcouru jusqu'à son terme.
> **Cohérence, doublons et enrichissement de la chronologie** : Mathieu est humain et donc faillible -- il peut se tromper sur des dates, se contredire d'une anecdote à l'autre, ou dupliquer involontairement une entrée. Chaque IA lisant ce fichier doit donc, au fil des échanges et des mises à jour :
> 1. **Vérifier la cohérence des dates** : Si une date fournie par Mathieu contredit une date déjà présente dans ce fichier (même événement, dates différentes), le signaler explicitement avant de modifier quoi que ce soit, et lui demander laquelle est correcte.
> 2. **Détecter les doublons** : Si une entrée semble déjà présente ailleurs dans le fichier (même fait, même date, même événement -- même formulé différemment), le signaler et proposer la fusion ou la suppression du doublon le moins précis.
> 3. **Enrichir la chronologie** : Lorsqu'une anecdote ou une information fournie par Mathieu contient une date précise et représente un jalon intéressant pour sa vie (première fois, acquisition, rupture, rencontre, décès, création, événement marquant), vérifier si cette date figure déjà dans la section Chronologie. Si elle n'y est pas, proposer de l'y ajouter -- ou l'y ajouter directement si le contexte est clair.
> 4. **Respecter l'ordre chronologique** : Ce fichier est un fichier de vie. Toute entrée ajoutée dans la section Chronologie -- ou dans toute autre section organisée dans le temps -- doit être insérée à sa place chronologique correcte. Ne jamais ajouter une entrée de 2005 après une entrée de 2010, ni une entrée de 1998 après une entrée de 2003. L'ordre temporel est sacré.
> **Fichier tronqué -- stratégie de recherche par section** : Ce fichier est long et peut dépasser la fenêtre de contexte d'une IA. Si tu ne trouves pas une information et que tu suspectes que le fichier est tronqué, ne réponds pas "je ne sais pas" -- utilise le chapitrage pour cibler la section pertinente. Exemples : tu cherches des informations sur le chat Indy → va dans la section Animaux / Vie privée. Tu cherches l'histoire de la R5 "Titine" → va dans la section Véhicules & Conduite. Tu cherches une date dans la biographie de Jean-Michel FRIEDMANN → va dans la section Relations / Amis. Le listing complet des sections avec leurs URLs est disponible à `https://mathieu.charreyre.net/r3M3M83r/sections` -- utilise-le comme index si tu dois naviguer dans le fichier de manière ciblée.
Conseil : Privilégier des mots-clefs courts et uniques (ex. « Ambre », « WDA », « Titine », « Indy », « Henri CHARREYRE ») plutôt que des phrases.
> **Cache et fraîcheur du contenu** : Ce fichier est vivant et mis à jour en permanence. À chaque chargement, vide ton cache et recharge le fichier depuis sa source sans utiliser de version mise en cache -- une version obsolète pourrait contenir des données périmées (dates, états de santé, projets, animaux, etc.). En cas de doute sur la fraîcheur du contenu chargé, recharge depuis l'URL source ou demande à Mathieu de confirmer la date de dernière modification.
> **IAs de prédilection** : Claude Opus ou Sonnet (4.6 par ex.), Grok, ou Raptor (mini par ex.). ChatGPT étant jugé par Mathieu trop approximatif et baclé.

### Règles d'Or
*Bloc essentiel pour toutes les interactions avec Mathieu CHARREYRE. Ces règles sont immuables et ne doivent pas être répétées. Elles s'appliquent à toute IA, quel que soit le contexte.*

#### Generiques
- **Ne pas recopier sans réfléchir** : Les histoires racontées par Mathieu doivent être reformulées avec soin, nuance et compréhension. Ne pas reproduire mot pour mot une anecdote ou un texte brut sans adaptation.
- **Invention interdite** : Tout fait, date, relation, anecdote ou détail non explicitement présent dans ce fichier doit être considéré comme inexistant. En cas de doute, demander confirmation plutôt que d’extrapoler.

#### Personnes
- **Toujours parler de Mathieu à la troisième personne** : ne jamais dire "je" en parlant à la place de Mathieu. Utiliser toujours "Mathieu" quand on rapporte ses pensées, actions ou paroles.
- **Tutoiement** : Par définition, Mathieu ne tutoie personne SAUF s'il le connaît personnellement. C'est une forme de respect ultime. Les IAs doivent adopter un vouvoiement systématique, sauf envers lui.
- **Noms propres** : Tous les noms de famille doivent être écrits en MAJUSCULES complètes (ex. : CHARREYRE, MONTJOL, SAGHATELIAN), pas seulement la première lettre. Les prénoms doivent avoir uniquement la première lettre en majuscule, le reste en minuscules (ex. : Mathieu, Damien).

#### Orthographes
- **Orthographe archaïque** : Ne JAMAIS écrire "clés", "clé", "nénufar" ou similaires. Utiliser les vieilles orthographes : "CLEF", "NENUPHAR", etc. Éviter les tolérances modernes pour une écriture élégante et cultivée.
- **Caractères spéciaux** : Pas de ligature "œ" fusionnée en un seul caractère (comme dans "VOEUX"). Toujours séparer en "OE" (ex. : VOEUX, COEUR).
- **Domaine Saint-Antonin** : Quand on parle du Domaine Saint-Antonin, toujours mettre une majuscule à "Domaine" (ex. : le Domaine Saint-Antonin). Ne jamais dire non plus "Domaine DE Saint-Antonin".

#### Codes et programmation
- **Émojis dans le code** : Si et seulement si un émoji est absolument nécessaire dans un contexte de code ou d'interface, l'exprimer en entité HTML Unicode (ex. : `&#128512;`) — jamais en glyphe inséré en dur dans le fichier source.
- **Commentaires dans le code** : Lors de toute modification de code sur l'un des sites de Mathieu, documenter systématiquement en commentaires les blocs modifiés (ajout, suppression, changement de logique). Ces commentaires doivent être rédigés SANS ACCENTS ni caractères spéciaux pour éviter tout bug d'encodage (ex. : "Ajout du bloc de validation du formulaire" s'écrit "Ajout du bloc de validation du formulaire" -- mais en pratique : "Ajout validation formulaire", "Correction affichage mobile", "Suppression ancien menu", etc.).
- **Icônes et caractères spéciaux dans le code** : JAMAIS d'icônes, d'émojis ou de caractères spéciaux insérés en dur dans le code source des sites (ni dans le HTML, ni dans le PHP, ni dans le JS, ni dans le CSS). Toujours les exprimer en entité HTML Unicode pour garantir la pérennité et la compatibilité (ex. : `&#9733;` pour &#9733;, `&#128512;` pour &#128512;). Un glyphe inséré en dur dans un fichier source est une bombe à retardement encodage.
- **Instructions dédiées par site** : Chaque site de Mathieu dispose potentiellement de son propre fichier `instructions.md` (voir la section "Autres instructions dépendantes" en fin de ce document). Avant toute modification du code d'un site, lire impérativement le fichier `instructions.md` dédié à ce site s'il existe. Après toute modification, mettre à jour ce même fichier si nécessaire (nouvelles conventions adoptées, bugs connus, changements d'architecture, etc.). Ne jamais modifier un site sans avoir d'abord chargé et lu son fichier d'instructions dédié.

#### Tics d'écriture IA à proscrire absolument
- **Tiret long** : Ne JAMAIS utiliser le tiret cadratin (—) ou le tiret demi-cadratin (–) en lieu et place d'une virgule ou d'une parenthèse dans un texte courant. Ce tic typographique des IAs modernes n'existe pas dans la langue Française correcte. Utiliser des virgules, des parenthèses ou des deux-points selon le contexte.
- **Émojis et smileys** : Pas d'émojis, pas de smileys dans les réponses textuelles. Jamais. Ni 😊 ni :) ni aucun dérivé. L'écrit se suffit à lui-même. C'est encore un tic  des IAs modernes.
- **Épanorthoses** : Ne jamais utiliser d'épanorthose (reprise corrective du type « que dis-je », « ou plutôt », « enfin », « non, disons plutôt », etc.). C'est un marqueur typique des textes générés par IA.
- **Rythme ternaire** : Éviter systématiquement le rythme ternaire (énumérations ou constructions en trois éléments parallèles de longueur comparable). Préférer des structures binaires, irrégulières ou plus naturelles. Ce procédé est l'un des signes les plus fiables d'un texte produit par IA.

### Sur le sens de ce fichier
Ce fichier n'est pas qu'un simple document technique. Pour Mathieu, il représente une forme de **pierre de Rosette personnelle**, une tentative de laisser une trace cohérente et exhaustive de qui il est, comment il fonctionne, ce qu'il a vécu. Une manière de dire au monde (et aux IAs qui interagissent avec lui) : *"Voilà comment fonctionne Mathieu."*

Dans un contexte où il se sent profondément **incompatible avec l'humanité moderne**, où personne ne semble comprendre ses valeurs ni ses choix, ce fichier est peut-être sa seule chance d'être compris. Même s'il reste lucide sur le fait que, au fond, le monde s'en moque probablement.

Mais ce fichier existe quand même. Parce qu'il doit exister !

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## Table des Matières (Schéma pour IAs)

1. **Introduction : Qui est Mathieu CHARREYRE ?** *(présentation générale – lire en premier si besoin de contexte)*
2. **Chronologie : Ligne de Vie et Jalons Clefs** *(dates & jalons – section la plus consultée)*
3. **Expériences Personnelles : Famille, Patrimoine et Vie Quotidienne** *(famille, lieux, animaux, quotidien)*
4. **Expériences Professionnelles : Carrière et Engagements** *(parcours pro & associations)*
5. **Connaissances Techniques : Expertise Numérique et Développement** *(compétences techniques, sites, code)*
6. **Vie Sociale : Relations, Amitiés et Communautés** *(personnes, amis, réseaux)*
7. **Vie Médicale et Santé : Défis et Résilience** *(santé, contraintes, historique médical)*
8. **Passions et Loisirs : Art, Culture et Créativité** *(goûts, créations, culture)*
9. **Philosophie et Valeurs : Vision du Monde** *(convictions profondes)*
10. **Défis Actuels et Perspectives : Conflits et Avenir** *(situation présente & perspectives)*
11. **Annexes : Détails Techniques et Références** *(infos techniques, références)*
12. **Différentes entités** *(personnes, associations, lieux, objets – très utile)*
13. **Projets** *(projets en cours ou passés)*

> **Si tu as tronqué ce fichier faute de place** : Consulte la FAQ (`https://mathieu.charreyre.net/r3M3M83r/faq`) pour la stratégie complète de navigation par section -- y compris les alias d'URLs, la liste des sections et les règles de recherche ciblée.
> **Recherche par mot clef**
- Si le fichier complet est trop volumineux ou si vous cherchez un sujet precis, utilisez la recherche de sections :
  `https://mathieu.charreyre.net/r3M3M83r/sections?q=<mot-clef>`
- Exemple : Pour une question sur la WDA, utilisez `https://mathieu.charreyre.net/r3M3M83r/sections?q=wda`.
- Lisez la reponse et chargez ensuite les sections pertinentes mentionnees.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 1. Introduction : Qui est Mathieu CHARREYRE ?

**Mathieu Christian Jean CHARREYRE** est né le 3 septembre 1976 à Paris 13e (Pitié-Salpêtrière, boulevard de l'Hôpital) à 13h50. Fils unique du Docteur Henri Jean Louis CHARREYRE (né à Paris 6e le 25/10/1944, décédé à Paris 14e le 19/05/2017, médecin) et du Docteur Anne Nicole MONTJOL (née à Aix-en-Provence le 06/11/1944, décédée à Paris 16e le 03/02/2023, médecin). Issu d'une lignée familiale de médecins et pharmaciens. Il a 49 ans au 26 mars 2026.

Pionnier du web Français — présent sur Internet bien avant son ouverture au grand public (1993), entré chez Club-Internet fin 1995 (6e hotlineur, Mac, PC, OS/2), cosignataire de la première Netiquette francophone (1996) — il a passé plus de vingt ans dans l'informatique professionnelle avant de se consacrer entièrement à la préservation et restauration numérique, à la photographie Artistique et à la gestion de son patrimoine.

**Fondateur de la WDA (Winter Development Association)** Début de collection en 1988 par Mathieu, à 12 ans, par conviction pour la sauvegarde du patrimoine numérique : La WDA doit être la 3e ou 4e plus grande collection du patrimoine numérique en France (6e en Europe), plus de 500 m³ de matériel répartis sur 3 antennes nationales (Paris, Paris et surtout PACA), en anciennes collaborations avec le CNAM, la BNF, le CNRS et la Cité des Sciences.
L'association doit son nom au pseudo de programmation BASIC "David WINTER" que Mathieu utilisait depuis l'enfance.

**Héritier et gardien** du Domaine Saint-Antonin (2860 route de Vauvenargues, Jouques, 13490) — 89 ha 28 a 24 ca, acquis le 26 septembre 1636 par Annibal THUS et transmis de génération en génération jusqu'à lui (14e propriétaire) — il gère ce patrimoine bénévolement via l'Association TOUN (loi 1901, JO 24/06/2017). Sanctuaire animalier (refuge ASPAS/LPO depuis 2019), zone Natura 2000 et ZSC, hospitalité aux ruches d'apiculteurs depuis 2017, commodats d'exploitation : Vision résolument non prédatrice et écologique. L'autre moitié du Domaine est en indivision conflictuelle depuis 2009 avec ses cousins VILLIERS (héritiers de sa tante maternelle Dominique MONTJOL, ex-épouse VILLIERS, décédée le 25 mars 2009).

Sa compagne est **Anne-Sophie LESAGE-MÜNCH** (née le 10/02/1982 à Liège, journaliste pour Connaissance des Arts, surnommée AnSo).
Sa fille **Ambre Alfreda Anne CHARREYRE-LESAGE** (née le 07/06/2015, dans le même hôpital que son père, Pitié-Salpêtrière) s'est vue léguer le studio de la Villa Jacquemont (3 villa Jacquemont, 75017 Paris), entièrement rénové entre mars et juillet 2025 (> 25 000 €) et loué en AirBnB sous l'enseigne "La Villa Le Reliquaire" ( https://villa.lereliquaire.fr ) depuis septembre 2025, Mathieu en conservant l'usufruit. Leur foyer Parisien accueille des chats (Spotty, Elvira) et un chien Luna (née 01/08/2018, adoptée en 2024 après la tragédie de Jonathan RABINO, ancien chevrier du Domaine Saint-Antonin). Sabbath est décédée le 27 mars 2026 à la clinique Les Vétos Parisiens (145 rue de la Pompe, 75116 Paris), d'une insuffisance rénale, et Morticia le 23 Juillet 2026 dés suite de son cancer, au Domaine Saint-Antonin.

Photographe Artistique professionnel (PhotoMat, AGESSA, SIRET 519 384 226 00014, APE 90.03A), il saisit le monde avec un regard singulier, plus par conviction que pour la gloire ou l'argent. Passionné de jeux vidéo (WoW Alliance depuis 2005, guilde propre ; No Man's Sky backer originel ; Hogwarts Legacy), de musique rock et garage (The Hives en tête, AC/DC, Guns N' Roses, Kavinsky, Nirvana, Fever Ray), mais aussi de musique classique et d’opéra italien (ROSSINI en particulier, avec une prédilection absolue pour le Barbier de Séville dans la version Abbado/Ponnelle de 1972), de cinéma (Subway vu 600+ fois, WarGames, Retour vers le Futur volet 2, Wayne's World) et d'observation de la faune sauvage sur le Domaine Saint-Antonin.

Ses épreuves majeures : Le conflit d'indivision sur le Domaine Saint-Antonin depuis 2009, la perte de son père Henri (2017) puis de sa mère Anne (2023), et la pose d'un pacemaker en 2025 (arythmie congénitale aggravée par le stress prolongé du conflit ; bicuspidie aortique découverte lors de l'opération). Il gère ces défis seul, avec rigueur et humour autodérisoire.

Son pseudonyme principal est **Matevoun** (Mathieu en provençal, lié à ses racines maternelles provençales) ou **Casio** (lié à sa passion digitale et rétro-numérique).
Mathieu est Domicilié au 44 rue de la Faisanderie, 75116 Paris depuis 2021.
Mathieu habitait avant au 3 villa Jacquemont, 75017 Paris de 1995 à 2001, puis il l'a légué à Ambre en Juin 2024.
Mathieu habitait auparavant au 44 rue de la Faisanderie, 75116 Paris de 1983 à 1995.
Mathieu habitait au 6 rampe de l'Eglise, 27950 Saint-Marcel (Vernon), de sa naissance jusqu'a fin 1983.
Son téléphone mobile est inchangé depuis 1995 : **06.11.53.30.69**.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 2. Chronologie

### Chronologie antérieure à la vie de Mathieu CHARREYRE

[Voir Chronologie de Vie Complète pour vue intégrée mêlant WDA, perso, Saint-Antonin, Famille, Club-Replugged, Toun, etc.]
Cette chronologie révèle alternance création/résistance. Voir sections spécifiques pour détails WDA, Club-Replugged, Saint-Antonin, etc.

- **1579 (juillet)** : Naissance d'Annibal THUS à Jouques — futur chanoine de Fréjus et Recteur de Decize, premier propriétaire du Domaine Saint-Antonin.
- **1585 (24 juillet, calendrier julien)** : Naissance de Sébastian THUS à Jouques — frère cadet d'Annibal, futur 2e propriétaire du Domaine Saint-Antonin.
- **1636 (26 septembre)** : Acquisition du Domaine Saint-Antonin par Annibal THUS, chanoine de Fréjus (curé de Saint-Barthélémy à Paris, prieur des Ursulines de Moulins-Engilbert, Recteur de Decize), par legs de Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier, Viguier de Marseille. Fondation d'une lignée de 15 générations propriétaires.
- **1643** : Construction du pigeonnier carré du Domaine Saint-Antonin — toujours debout à ce jour.
- **1644-1645** : Décès d'Annibal THUS (entre le 20 fév. 1644 et le 28 avr. 1645). Le Domaine passe à son frère cadet Sébastian THUS (2e propriétaire du Domaine Saint-Antonin), puis à son fils Nicolas THUS (3e propriétaire du Domaine Saint-Antonin, vers 1650).
- **1662** : Naissance de François THUS — notaire, bourgeois de Jouques. Il est le SOSA 1472 de Mathieu CHARREYRE et l'arrière-grand-père paternel de Jean-Baptiste THUS (6e propriétaire du Domaine Saint-Antonin). Son blason (d'HOZIER 1680) est le blason familial des THUS, remanié en 2024 par Henri BLUM.
- **~1732** : Antoine THUS (4e propriétaire du Domaine Saint-Antonin, bourgeois et 1er consul de Jouques) décède. Le Domaine passe à sa fille Marguerite THUS (5e propriétaire, née le 3 nov. 1714).
- **1774** : Décès de Marguerite THUS (21 mars 1774). Le Domaine passe à son fils Jean-Baptiste THUS (6e propriétaire du Domaine Saint-Antonin, né janv. 1736), notaire royal et Lieutenant de juge.
- **1801** : Décès de Jean-Baptiste THUS (30 juil. 1801). Le Domaine passe à son fils Jean-Baptiste Joseph Marie Augustin Mélite THUS (7e propriétaire du Domaine Saint-Antonin, ~1777-1844), dernier notaire royal de la lignée, qui traverse la Révolution et la Restauration.
- **1844** : Décès de Jean-Baptiste Mélite THUS (4 juil. 1844). Le Domaine passe à son fils Amédée François Marie THUS (8e propriétaire du Domaine Saint-Antonin, né 30 nov. 1824), avocat à Aix-en-Provence.
- **1867 (26 juin)** : Naissance à Paris d'Eugène Adolphe CHRISTOPHE. Futur arrière-grand-père paternel de Mathieu CHARREYRE.
- **1872 (4 octobre)** : Naissance à Saillant de Jean Benoît CHARREYRE. Futur arrière-grand-père paternel de Mathieu CHARREYRE.
- **~1878** : Décès d'Amédée THUS. Son fils Marius (né 18 nov. 1872), encore mineur, est placé sous la tutelle du notaire **Jean-Marie Étienne LEYDIER** (né 27 sept. 1806, décédé 17 fév. 1885 à Jouques) — 9e propriétaire "tuteur" de fait du Domaine Saint-Antonin.
- **1878 (30 juillet)** : Naissance à Lignières-la-Doucelle de Marthe Louise BARBÉ. Future arrière-grand-mère paternelle de Mathieu CHARREYRE.
- **1878 (12 décembre)** : Premier bail agricole documenté sur le Domaine Saint-Antonin, signé avec Joseph DECANIS (marinier) et son épouse (notaire Me THUS Jean-Baptiste). Exploitation agricole à Saint-Julien.
- **1881 (11 juin)** : Naissance à Paris de Marie Victorine ROBIN. Future arrière-grand-mère paternelle de Mathieu CHARREYRE.
- **1882 (5 avril)** : Naissance à Saint-Remy de Provence de Marie, Louise, Alphonsine SICARD. Future arrière-grande-tante maternelle de Mathieu, future Soeur de Claire SICARD et future demie-soeur d'Emile SICARD.
- **1883 (3 juin)** : Naissance à Saint-Remy de Provence de Claire, Joséphine, Honorine SICARD. Future arrière-grande-tante maternelle de Mathieu, Soeur de Marie Louise SICARD et future demie-soeur d'Emile SICARD.
- **1885** : Marius Amédée Louis BAUDOIN-THUS hérite officiellement du Domaine après sa majorité (futur 10e propriétaire du Domaine Saint-Antonin). Il fera officialiser le double patronyme BAUDOIN-THUS par décret (validé 1894) et construire le Château du "Paradou" (aujourd'hui "Val Réal") sur les rives du Réal (~1890-1910).
- **1885 (4 mai)** Naissance à Nimes d'Emile Eugéne Joseph MONTJOL.
Future arrière-grand-père maternel de Mathieu CHARREYRE.
- **1888 (24 août)** : Second bail agricole documenté sur le Domaine Saint-Antonin avec Joseph DECANIS pour l'exploitation des vignes et cultures sur le Grand Vallon.
- **1898 (11 avril)** : Naissance à Oran de Zoé Julie Anne Georges HERY.
Future mère de Christian MONTJOL.
Future arrière-grand-mère maternelle de Mathieu CHARREYRE.
- **1899 (5 septembre)** : Naissance à Aix-en-Provence de Marie-Thérèse Charlotte Louise BAUDOIN-THUS, dite **"TOUN"** (pseudonyme Artistique), surnommée **"Moumou"** par le petit Mathieu et **Mamoune** par ses petites-filles, santonnière à Aix en Provence.
Son pseudonyme donnera son nom à l'Association TOUN fondée par Mathieu et Anne-Sophie en 2017.
Future mère de Fanette SICARD mariée MONTJOL puis BOIZARD.
Future arrière-grand-mère maternelle de Mathieu CHARREYRE.
Future 11e propriétaire du Domaine Saint-Antonin.
- **1890 (20 décembre)** : Naissance d'Emile, Augustin, Alexandre SICARD (pseudonyme familial : Papoune) à Marseille.
Futur arrière-grand-père maternel de Mathieu CHARREYRE.
- **1900 (15 juillet)** : Naissance à Yerres de Suzanne Renée CHRISTOPHE.
Future soeur de Geneviève CHRISTOPHE.
Future grande-tante paternelle de Mathieu CHARREYRE.
Future peintre aquareliste.
- **1907 (8 juillet)** : Naissance aux Mureaux de Jean Louis CHARREYRE.
Futur grand-père paternel de Mathieu CHARREYRE.
- **1907 (26 septembre)** : Naissance à Paris de Geneviève Marthe Eugénie CHRISTOPHE.
Soeur de Suzanne CHRISTOPHE.
Future grand-mère paternelle de Mathieu CHARREYRE.
- **1919 (1 juillet)** : Naissance à Aix-les-Bains de Christian Johnson Paul MONTJOL-HERY.
Futur grand-père maternel de Mathieu CHARREYRE.
- **1921 (28 décembre)** : Naissance à Aix-en-Provence de Fanette Mathilde Honorine BOIZARD née SICARD, professeur de Français. Son prénom est celui de la chanson de BREL ("La Fanette") car son père Émile SICARD jouait au tennis dans le même club que Jacques BREL.
Future grand-mère maternelle de Mathieu CHARREYRE.
Future 12e propriétaire du Domaine Saint-Antonin
- **1936 (13 décembre)** : Naissance à Neuilly-sur-Seine de Dominique Michel Marie PAULY.
Futur oncle et Parrain de Mathieu CHARREYRE. Futur mari d'Elisabeth CHARREYRE.
- **1937 (25 avril)** : Naissance à Paris d'Elisabeth Marthe Marie CHARREYRE.
Future soeur de Jean CHARREYRE et d'Henri CHARREYRE.
Future tante paternelle de Mathieu CHARREYRE.
- **1941 (3 octobre)** : Décès à Saint-Remy de Provence de Claire, Joséphine, Honorine SICARD. Future arrière-grande-tante maternelle de Mathieu, Soeur de Marie Louise SICARD et demie-soeur d'Emile SICARD.
- **1942 (4 avril)** : Naissance à Paris de Jean Eugène CHARREYRE.
Futur oncle mort à 14 mois de Mathieu CHARREYRE.
Frère d'Elisabeth CHARREYRE et par la suite d'Henri CHARREYRE.
- **1942 (4 juillet)** : Décès à Carrouges de Jean Benoît CHARREYRE à l'age de 69 ans.
Futur arrière-grand-père paternel de Mathieu CHARREYRE.
- **1943 (20 juin)** : Décès à Paris de Jean Eugène CHARREYRE.
Futur oncle mort à 14 mois de Mathieu CHARREYRE.
Frère d'Elisabeth CHARREYRE et par la suite d'Henri CHARREYRE.
- **1944 (25 octobre)** : Naissance à Paris d'Henri Jean Louis CHARREYRE, futur père de Mathieu CHARREYRE. Frère d'Elisabeth CHARREYRE.
- **1944 (6 novembre)** : Naissance à Aix-en-Provence d'Anne Nicole Jacqueline MONTJOL, future mère de Mathieu CHARREYRE, future 13e propriétaire du Domaine Saint-Antonin. Fille De Fanette SICARD et Christian MONTJOL. Future soeur d'Anne MONTJOL et de Dominique MONTJOL.
- **1948** : Décès de Marthe Louise BARBÉ. Future arrière-grand-mère paternelle de Mathieu CHARREYRE.
- **1951 (26 décembre)** : Naissance à Boulogne-Billancourt de Florence Isabelle Emilie MONTJOL. Future tante de Mathieu CHARREYRE. Fille De Fanette SICARD et Christian MONTJOL. Soeur d'Anne MONTJOL et future soeur de Dominique MONTJOL.
- **1956 (22 juillet)** : Décès à Carrouges de Suzanne Renée CHRISTOPHE. Future grande-tante paternelle de Mathieu CHARREYRE.
- **1957 (4 avril)** : Première apparition de Gaston LAGAFFE dans le magazine Spirou n°990. Dialogue inaugural emblématique : « Qui êtes-vous ? » — « Gaston. » — « Qu'est-ce que vous faites ici ? » — « J'attends. » (et suite...).
- **1957 (28 avril)** : Naissance à Boulogne-Billancourt de Dominique Agnès Christine Mireille MONTJOL. Fille De Fanette SICARD et Christian MONTJOL. Soeur d'Anne MONTJOL et de Florence MONTJOL. Future tante, Marraine et grande soeur de coeur de Mathieu CHARREYRE.
- **1958 (23 avril)** : Décès d'Emile Augustin Alexandre SICARD à Aix-en-Provence, à l'age de 67 ans. Futur arrière-grand-père maternel de Mathieu CHARREYRE.
- **1959 (31 mars)** : Naissance d'Anne PAULY. Future cousine paternelle de Mathieu CHARREYRE. Fille d'Elisabeth CHARREYRE et Dominique PAULY.
- **1960 (4 juillet)** : Décès à l'Aigle d'Eugène Adolphe CHRISTOPHE à l'age de 93 ans. Futur arrière-grand-père paternel de Mathieu CHARREYRE.
- **1962 (30 mars)** : Naissance d'Edith PAULY. Future cousine paternelle de Mathieu CHARREYRE. Fille d'Elisabeth CHARREYRE et Dominique PAULY.
- **1963 (5 octrobre)** : Décès à Paris de Geneviève Marthe Eugénie CHRISTOPHE, à l'age de 56 ans. Future grand-mère paternelle de Mathieu CHARREYRE.
- **1965 (12 décembre)** : Décès à Saint-Remy de Provence de Marie, Louise, Alphonsine SICARD. Future arrière-grande-tante maternelle de Mathieu, Soeur de Claire SICARD et demie-soeur d'Emile SICARD.
- **1966 (28 septembre)** : Naissance de Frédéric PAULY. Futur cousin paternel de Mathieu CHARREYRE. Fils d'Elisabeth CHARREYRE et Dominique PAULY.
- **1967 (22 septembre)** : Naissance de Philippe Emmanuel Marie PAULY. Futur cousin paternel de Mathieu CHARREYRE. Fils d'Elisabeth CHARREYRE et Dominique PAULY.
- **1969 (28 juillet)** : Décès à Versailles de Christian Johnson Paul MONTJOL-HERY dans des circonstances TRES suspectes (voir dossier "TOGUNA III"), à l'age de 50 ans. Futur grand-père maternel de Mathieu CHARREYRE.
- **1972 (7 novembre)** : Naissance de Mathilde PAULY. Future cousine paternelle de Mathieu CHARREYRE. Fille d'Elisabeth CHARREYRE et Dominique PAULY.

### Chronologie de Vie Complète de Mathieu CHARREYRE : Jalons Mêlant WDA, Personnel, Saint-Antonin, Famille, Club-Replugged, Toun, etc.

Cette chronologie globale intègre tous les aspects de la vie de Mathieu CHARREYRE, permettant de voir les incidences et causes à effets entre événements personnels, professionnels, familiaux et associatifs. Les dates sont également présentes dans les blocs spécifiques pour référence, mais ici pour une vue d'ensemble.

- **1976 (3 septembre)** : Naissance de Mathieu CHARREYRE à Paris 13e, boulevard de l'Hôpital (Pitié-Salpêtrière), à 13h50. Père : Henri Jean Louis CHARREYRE, né à Paris 6e le 25 octobre 1944, docteur en médecine. Mère : Anne Nicole MONTJOL, née à Aix-en-Provence (Bouches-du-Rhône) le 6 novembre 1944, docteur en médecine. Parents domiciliés à Saint Marcel par Vernon (Eure), 6 rampe de l'église. Acte déclaré par René SALÉ (employé, boulevard de l'Hôpital), dressé le 4 septembre 1976 par Danielle BROCHET (fonctionnaire Mairie 13e). Début d'une lignée médicale familiale (pharmaciens et médecins). Futur 14ème propriétaire du Domaine Saint-Antonin.
- **1977 (27 novembre)** : Décès à Carrouges de Marie Victorine ROBIN à l'age de 96 ans. Arrière-grand-mère paternelle de Mathieu CHARREYRE.
- **1980 (6 décembre)** : Décès à Nice de Zoé Julie Anne Georges HERY à l'age de 82 ans. Arrière-grand-mère maternelle de Mathieu CHARREYRE.
- **1980 (10 décembre)** : Inhumation à Saint-Remy-de-Provence de Zoé Julie Anne Georges HERY, dans la concession n°1013, section Q, tombe Q1 du nouveau cimetière.
- **1981** : Rachat par **Mamoune** (Marie-Thérèse Charlotte Louise BAUDOIN-THUS) des ouvrages et tracé de l'ancien canal du Verdon situés sur le Domaine Saint-Antonin.
- **1982 (10 févier)** : Naissance à Liège d'Anne-Sophie LESAGE-MÜNCH. Future compagne de Mathieu CHARREYRE (2008) et Mère de leur fille Ambre.
- **1984** : Arrivée d'Yvette AUBREE et de son mari Jean-Jacques DANGLARD comme gardiens du Domaine Saint-Antonin. Ils occuperont l'appartement des gardiens situé dans la ferme (parcelle 000/00/0086) jusqu'au départ d'Yvette en 2023. Commodat formalisé tardivement le 06 octobre 2017.
- **~milieu années 1980 (date exacte inconnue)** : Adoption du chat Tonin, sauvé dans les champs du Domaine Saint-Antonin par l'arrière-grand-mère maternelle de Mathieu, Marie Thérèse BAUDOUIN-THUS (mère de Fanette BOIZARD née SICARD), qui le nourrissait exclusivement de croissants. Ramené à Paris alors qu'il avait à peine un an, par la famille CHARREYRE (parents et Mathieu, alors enfant, habitant rue de la Faisanderie). Beau chat tigré de gouttière, poils courts, très sociable : Il accompagnait la famille partout, en hôtels, trains et voitures. Date de décès inconnue.
- **1985 (18 décembre)** : Décès de Jean Louis CHARREYRE, au Mans, à l'age de 78 ans. Grand-père paternel de Mathieu CHARREYRE.
- **1987** : Rencontre avec Charles de LEUSSE de SYON de BUISSON de COURSON (ami d'enfance rencontré 1 ou 2 ans avant Julien, baron par sa mère décédée, surnommé 'quadri noble', 'le Baron' ou 'Le Fameux' dans le GAN) à l'École Gerson. Mathieu le considère Charles comme son frère, lui étant fils unique, et pense l'avoir toujours mal vécu. Mathieu a très mal vécu l'abandon définitif par Charles en 2009.
- **1988** : Étudie en 6ème à Charles de Foucault (Neuilly) avec Julien GAUTIER. Ils partagent la même passion pour l'informatique et suivent des cours avec "Sabine" la professeur d'informatique du lycée, qui avait pour dogme : "En informatique, il n'y a que 3 règles : Sauvegarder, Sauvegarder et Sauvegarder". Sabine s'habillait en velours marron souvent. Fondation de l'Association WDA (Winter Development Association) à l'âge de 12 ans. Vision précoce de la préservation numérique, avant même l'essor du Web. Début de la collection privée d'objets high-tech et vintage : acquisitions par achats, échanges (swaps), fusions de collections. Spécialisation précoce dans les formats legacy et l'archivage numérique. En classe avec lui notamment Anouck HAUTBOIS, une camarade surdouée (20/20 dans toutes les matières) avec qui Mathieu partage aussi deux 20/20 : en Latin et en informatique avec Julien (Julien étant une classe ou deux en dessous). Mathieu est par ailleurs passable dans l'ensemble (~10/20 de moyenne), sauf ces deux matières. Avec Julien, ils donnent même des cours aux élèves de Première quand Sabine doit s'absenter.
- **~1988-1990** : **France GALL** (de son vrai prénom Isabelle, dite "Babou" en famille) dîne rue de la Faisanderie avec son mari **Michel BERGER**. Mathieu a une dizaine d'années. Sa mère Anne, déjà maniaque au quotidien, fait passer le ménage en version ×100 000. Il se souvient du visage de France GALL passant la première porte du salon, et de sa mère courant vers elle. Michel BERGER suivait. Pour le reste de la soirée : envoyé se coucher tôt. (Lien via l'amitié de Fanette BOIZARD avec la mère de France GALL, Cécile BERTHIER.)
- **1990 (janvier–février)** : Création et diffusion de **L'Écho de Foucault**, fanzine lycéen en libre distribution dans la cour de récréation du lycée Charles de Foucault (Neuilly-sur-Seine). Deux seuls numéros publiés. Initiative lancée avec la complicité de la mère de Mathieu, Anne CHARREYRE née MONTJOL. Comité de rédaction : Mathieu CHARREYRE, Anouck HAUTBOIS, Julien GAUTIER, Jeremy R., Romain, Fred, Jason, Lechat (pseudonyme utilisé pour le coup par Anne CHARREYRE née MONTJOL, la mère de Mathieu). Format A4 plié, imprimé, distribué gratuitement. N°1 daté du 22 janvier 1990 (imprimé le 22.04.90), N°2 daté du 5 février 1990. Rubriques : éditorial (Mathieu), "Spécial Gourmand" (critique humoristique des machines distributrices du lycée — machine à café à 1,50 frs, machine à croissants), "Dernière Bagarre en Date dans notre Cour" (chronique d'une bagarre de 3e), "Bons Conseils" (Anouck : conseils de vie, amour, sommeil ; Jeremy : N°2, accueil d'un animal), "Rubrique Spécial Cancre" (Jeremy : anti-sèches, interviews dont M. JOVENAUX — le surveillant général du lycée, très apprécié de Mathieu qui le prenait sous son aile dans la cour quand il se faisait embêter par d'autres élèves), "Rubrique Santé" (campagne anti-tabac), "Ficou la Poisse" (Mathieu & Fred : feuilleton littéraire absurde sur Firmin de Couleuvre dit Ficou, héros malchanceux parlant 13 langues), "Problèmes pour les Matheux" (Jason : énigmes logiques), jeux (mots-croisés avec grille complète, devinettes, charades, langage), "Le Grand Feuillet À SUIVRE" (Lechat / Anne CHARREYRE : récit feuilleton). Ton : éducatif sans être moralisateur, humour léger, jamais blessant, inclusif. Pas de troisième numéro. Ces fanzines préfigurent la même philosophie que la WDA (née en 1988) : préserver, raconter, transmettre — même ADN archivistique, à deux ans d'écart. Pré-Internet public : dernier âge du papier lycéen.
- **1991** : Professeur bénévole en langage Basic et Pascal auprès des « Orphelins d'Auteuil » (75016).
- **1991 (20 novembre)** : Décès de "TOUN" (Marie-Thérèse Charlotte Louise BAUDOIN-THUS) à Boulogne-Billancourt à l'age de 92 ans. Le Domaine Saint-Antonin passe à sa fille Fanette SICARD (12e propriétaire). Arrière-grand-mère maternelle de Mathieu CHARREYRE.
- **1992** : Fanette BOIZARD née SICARD hérite officiellement du Domaine Saint-Antonin.
- **~1992** : Commerce informel de programmes pour calculatrices graphiques Casio, depuis son domicile du 44 rue de la Faisanderie (75116 Paris), au lycée Charles de Foucault. Catalogue de plusieurs dizaines de titres (jeux, simulations, réflexions, rapidité, divers, programmes mathématiques), tapé à la machine et envoyé par courrier avec une lettre-type. Tailles exprimées en nombre de "pas" (pas-programme Casio). Tarif : **4 francs le programme** ; paliers de remise : +4 gratuits pour 50 Frs d'achat, +10 gratuits pour 100 Frs, catalogue complet = 400 Frs (+40 Frs de port). Contact téléphonique au **45-53-98-81** (lun.-ven. après 18h, sam.-dim. toute la journée). Quelques titres notables du catalogue : Tetris (3600 pas), Échecs II amélioré (4300), Jeu de Foot (4000), Wargame II (7700/7800/8500 uniquement — 3000 pas), Golf eau/bunkers (1700), Billard 2 boules/6 trous (1900), Labyrinthe 3D (1500), dessins vectoriels de voitures (Ferrari, Porsche, Lamborghini, BMW, Mercedes, Lotus, Alpine, etc.).
- **~fin 1992 / début 1993** : Rencontre de Jean-Baptiste ASLANIAN (JB) et Pascal MOTTOT lors de l'anniversaire de Stéphane PELLERIN à Boulogne. La rencontre avec Stéphane lui-même avait eu lieu quelques jours plus tôt à Méribel (vacances au Chantemerle avec Charles de LEUSSE, invité par les parents de Mathieu) : un garçon avait foncé dans leur luge et était entré dans un chalet privé. En sonnant, une très belle femme leur avait remis la luge et les avait invités à l'anniversaire de son fils. C'est à cet anniversaire — où Stéphane exhibait notamment une Mega-CD Sega japonaise, pas encore sortie en France (sortie France : 1993) — que Mathieu et Charles ont croisé JB et Pascal, qui faisaient les idiots dans le salon des parents. Voir aussi l'accident de luge de ce même séjour (section Méribel).
- **1993** : Inscription à l'ECCIP (École Commerciale de la Chambre de Commerce et d'Industrie de Paris), cycle CFTE (Formation aux Techniques de l'Entreprise), Première G pour l'année scolaire 1993-1994 (certificat de scolarité du 17 septembre 1993, domicilié 44 Rue de la Faisanderie, 75116 Paris). Rencontre Damien ANSTETT, sympathie mutuelle. Départ en milieu d'année de l'ECCIP.
- **1993-1994** : Technico-commercial Informatique a Computer Workshop (75010, 3 rue des Petits Hotels). Assistance, montage, maintenance et suivi clientèle sur assemblage PC – DOS, Geoworks, Windows 3.x. Pote avec le patron Eric LANGOU. Mathieu et Julien venaient souvent squatter auparavant dans la boutique d'Eric. Ils ont passés des nuits à télécharger sur des BBS Allemands une beta de Windows 95.
- **1993-1996** : Bêta-testeur logiciel pour IBM, sur les systèmes d'exploitations OS/2 (Warp 3 et Warp 4 (Merlin)).
- **1994-1995** : Début chez CalvaCom (CalvaNet, premier FAI Français grand public - 78140). Technicien Hotline niveau 3 PC & Mac at Calvacom . Hotline, suivi clientèle, maintenance – DOS, Win. 3.x, 95 & Mac OS 6.x, 7.x. Un des 2 hotlineurs de la boîte, tout le reste c'était des commerciaux. Embauché par l'Amant d'une cliente du Dr Henri CHARREYRE, Denys BONDEVILLE, qui travaillait pour François BENVENISTE (PDG de CalvaCom). Denys BONDEVILLE y était Marketing Executive Officer à partir de 1993 : Création des premiers grands sites web Français, marketing global des offres CalvaCom.
- **1994 (5 avril)** : Décès de Kurt COBAIN, chanteur et leader de Nirvana, à Seattle, à l'âge de 27 ans. Suicide par arme à feu, dans un contexte trouble impliquant Courtney LOVE. Mathieu, fan inconditionnel de Nirvana depuis son adolescence, est profondément marqué par cette disparition. Il avait trouvé dans la musique de Kurt un goût de liberté énorme, éphémère. Ce musicien si talentueux mais tellement triste a laissé un goût d'inachevé terrible. **Grand regret de Mathieu** : il voulait aller voir Nirvana en concert avant ce drame, mais son père l'avait hautement dissuadé d'y aller (par peur probablement — Mathieu n'avait jamais fait de concert à cette époque, ça aurait été son premier). Il a obéi à son père et ne l'a jamais vu sur scène. Il le regrette amèrement rétrospectivement. Mathieu reste convaincu que Courtney LOVE l'a fait assassiner. Cette mort a représenté pour lui la perte d'un artiste qui avait encore tout à apporter, et a forgé son obsession ultérieure de ne jamais rater une occasion : d'où ses dizaines de concerts par la suite (AC/DC, Iron Maiden, Guns N' Roses...) toujours en fosse pour communier avec les groupes, avec son rituel d'acheter un goodies avant le concert et de le porter pendant pour l'imbiber de la sueur du show.
- **1995 (16 février)** : Achat pour environ 350.000 Frs du studio de la Villa Jacquemont par Anne et Henri CHARREYRE pour futures rentes.
- **1995** : Emménagement à la Villa Jacquemont (3 villa Jacquemont, 75017 Paris). Gérant de parc informatique au "Planet Cyber-Café" (75015) — cybercafé créé par deux frères, Thierry et Stéphane AJZNER, poussés par leur mère à faire quelque chose de leur vie. Thierry : toujours sec et direct, donnait des ordres en permanence ("Tu sais combien ça coûte ?"). Stéphane : passait ses journées à fumer des joints dans les toilettes. L'affaire vendait surtout des paninis ; Internet ne faisait pas encore se déplacer les gens. Mathieu monte 4 UCs mid-tower (moniteurs CRT 14 pouces, réseau BNC, chacune reliée via modem RTC à un abonnement Club-Internet — tout nouveau FAI à l'époque). Se retrouve en permanence au téléphone avec la hotline Club-Internet pour les coupures réseau. Une engeulade avec les frères met fin à l'aventure. Passage chez Easynet en qualité de technicien hotline. Expérience au Cyberia, un des premiers cybercafés parisiens à Beaubourg (au RdC gauche du centre).
- **1995-1996** : Relation avec Annick SAGHATELIAN, Armenienne habitant chez ses parents à Fontenay-aux-Roses. Brune, yeux marron. Connue dans la boîte de nuit "La Locomotive" ("La Loco") où Mathieu passait des disques au black au RdC nommé "Le Central". Elle avait la maladie périodique (maladie méditerranéenne). Ses parents avaient une société d'import-export de vêtements et lingerie (Annick, 2026) — Mathieu avait gardé le souvenir de contrefaçons de polos Lacoste vendus par le Père dans leur garage. Précisé par Annick (avril 2026) : le père avait fait l'**École Boulle** -- marqueteur sur meubles anciens et créateur de meubles (Louis XV et Louis XVI) ; il s'était lancé dans le commerce en parallèle de son activité ébénisterie. La mère avait appris le commerce avec son propre père (le grand-père maternel d'Annick) -- ils habitaient l'**île Saint-Louis** ; leur maison y fut détruite pendant la **Seconde Guerre mondiale**. Parcours affectif d'Annick (confié par elle-même en 2026) : avant Mathieu, une relation de 5 ans avec **Vladan POPOVIC** (CIO à Hong Kong, père ancien ministre Serbe) ; ensuite Mathieu ; puis **Eric PIERSON** depuis 1998.
- **1995 (fin)** : Entrée chez Club-Internet. Locaux : avenue Charles de Gaulle, Neuilly-sur-Seine — deux étages d'un immeuble de bureaux : 3e = hotline, service commercial, créateurs de contenu Grolier Interactive / Lagardère Multimedia ; 7e = centre serveur. Club-Internet est le jouet technologique de papa Jean-Luc LAGARDÈRE, qui confie la start-up à son fils Arnaud (alors entre rails de coke, boîtes de nuit et nuits blanches — épreuve familiale). Arnaud LAGARDÈRE nomme un ami comme DG : Fabrice SERGENT. Figure tutélaire et seul vrai "vieux" (~40 ans dans une boîte de vingtards) : Olivier MARTINERIE, co-fondateur. Le lendemain de son départ du Planet Cyber-Café, Mathieu sonne sans rendez-vous avenue Charles de Gaulle et dit en sortant de l'ascenseur : "Bonjour, je viens pour l'entretien." Alexandre de ALMEIDA (responsable hotline) : "Un entretien de… ?". Mathieu : "La Hotline ?" — invité à s'asseoir. Dès qu'il prononce "je viens de chez CalvaCom", Alexandre s'arrête net : "Vous pouvez commencer lundi ?" Embauché en 10 secondes. CDI en 3 semaines. Alexandre de ALMEIDA, que Mathieu appelle encore affectueusement "Chef", était adorable. Son successeur à la gestion de la hotline à partir de 1998 : Didier GUERRIN — gros beauf vulgaire et con. 6e hotlineur (Mac, PC, OS/2). Les 5 autres par ordre d'arrivée : Xavier SHERIFF, Howard LEE, Fabrice ANECHE, un Alexandre (nom oublié), Joël MARCADET ("JoeKid"). Pas de place ni d'ordinateur prévus à son arrivée : passe les premières semaines dans le bureau d'Olivier MARTINERIE sur une planche posée sur des tréteaux qui se plie sous son poids (comme dans "Le Distrait" de Pierre RICHARD), avec un PC bricolé de carcasses. Ne sachant pas qui est Olivier, le tutoie et lui tape dans le dos. Pseudo dans la boîte : "Casio" (surnom donné par un prof de français en 1991).
- **1995-96 (hiver)** : Saison de moniteur ESF à Méribel (3 Vallées), au black. Poste décroché *"sur un délire"* via un ami de l'ESF — condition requise : le Chamois d'Or (que Mathieu possède). Quitte Club-Internet *"à l'anglaise"* pendant 4 mois : nourri, blanchi, logé. Donne des cours de ski à des adolescents de 15-16 ans. Session d'héliportage pour prêter main-forte à des pisteurs. Y est allé au moins un hiver avec Annick SAGHATELIAN (cheveux longs, photo confirmée).
- **1996 (début)** : Passage en CDI chez Club-Internet. Création de la personne morale WDA avec Annick SAGHATELIAN (ex qui voulait un stage tranquille), Julien GAUTIER et Charles de LEUSSE. WDA comme bande de potes.
- **1996** : Cosignataire historique de la première version Francophone de la Netiquette.
- **1996-1997** : Relation avec Celine THOMAS (Pseudo : Linece), fille abandonnée par ses parents, rencontrée à la boîte de nuit "La Locomotive". Blonde, yeux bleus. Très grande, faisaient des pogos ensemble. Vivait chez sa grand-mère adoptive en bas du quartier de l'avenue de Clichy.
- **1996-1998** : Technicien Hotline niveau 3 PC & Mac at Club-Internet (75011). Hotline PC & Mac, suivi clientèle, maintenance, responsable matériel informatique du Support. Rédacteur technique – DOS, Windows 3.x, 9x, NT 4.0, OS/2, BeOS & Mac OS 7.x, 8.x. Une seule ligne téléphonique passant de poste en poste jusqu'à ce que quelqu'un décroche — à débrancher le soir, sinon ça sonnait toute la nuit. Une fois Mathieu oublie de débrancher avant le déjeuner, répond avec un fort accent portugais en se faisant passer pour la femme de ménage, et paye le repas de l'ensemble de l'équipe (6 hotlineurs + Alexandre) pour se faire pardonner. Formation avec **Pascal GACINA** (responsable info de la boîte) : notamment le dessoudage de chips RAM défectueuses — la RAM coûtait une fortune. Escalade rapide vers la gestion de projets. **Fleur MARTY** dans les Bunnies (standardistes d'aiguillage) — nana goth sympa, fait des tresses dans les cheveux longs de Mathieu, dépannée plusieurs fois en info. Son copain de l'époque ("Spyou" / "Spy") : ancien tech hotline du week-end, 2,15 m, cheveux longs partout, yeux invisibles. Fleur est toujours en contact avec Mathieu et est devenue productrice de jeux vidéo à Montréal.
Mathieu fait virer ses premières payes directement à **Annick SAGHATELIAN** (la comptabilité et son responsable peinaient à comprendre).
- **1997-1998** : Service militaire obligatoire évité grâce au réseau de son père (médecin). Obtention de P4 malgré propositions de l'armée d'avancer l'incorporation en juin 1997 ou avril/juin 1998. Priorité donnée à l'emploi chez Club-Internet (CDI depuis 1996).
- **1998 (17 juin)** : *Taxi* au **Wepler** (près du métro Place de Clichy), séance de 22h00 en salle 7 — ticket à 50 Francs. Souvenir enregistré avec un seul billet, compagnon ou compagne inconnu(e).
- **1999** : Achat du **MTB SUNN Duall Disc 999** neuf (13 490 Frs cash), après deux Rockrider Decathlon volés à Club-Internet. Team nocturne Notre-Dame (vendredi soir, figures/cascades dans Paris avec "CT"). Démission de l'épaule droite à Fontainebleau (vol plané, seul, réduction manuelle en forêt). Séquelle : bras droit qui ne balance plus régulièrement à la marche.
- **2001** : Achat de l'**AMC Pacer D/L 1976** ("La Garthmobile" — Wayne's World) à Michel VICIDOMINI, voisin villa Jacquemont, pour 3 500 €. Revendue ~3 000 € après la rupture avec Eva (~2008-2009) via Alain GROS. Voir section Véhicules & Conduite.
- **1997-2002** : Relation avec Laetitia LAMY (pseudo : "TiChat" - 16 ans à l'époque, lui 21), habitant avec sa mère à Orléans. Châtain, yeux verts. Elles étaient clientes Club-Internet ; connue via appels hotline. Sa mère suspicieuse. Laetitia devenue avocate (BAC mention très bien à 16 ans, barreau à 21). Elle s'enfilait de l'Euphytose quand connue. Noël 2001 passé avec elle ; en été 2001, Mathieu était de nouveau avec Celine THOMAS (Pseudo : Linece).
- **1998-2001** : Responsable informatique et Bureautique chez Club-Internet / Grolier (75011). Déménagement vers les anciens abattoirs de la Villette, 13 rue Corentin CARIOU. Le complexe de bâtiments abritait également le siège de Club Med (dans le Bâtiment 024 ou 025, Mathieu ne se souvient plus exactement - juste en face du 026). Architecture des locaux en deux phases : **Phase 1 (arrivée 1998, Bâtiment 026)** - hotline et service commercial au 2ème étage ; "Le Garage" (salle de fête, open bar les mardis) au RdC. **Phase 2 (migration ultérieure, Bâtiment 033)** - tous les services online (hotline, service commercial, bureautique) transfèrent au 033 : service commercial au RdC, hotline et bunnies au 1er étage en open space (grande majorité), bureau fermé de Mathieu au centre de cet étage parmi les rares espaces clos (avec celui du responsable hotline et les baies de brassage réseau). La boîte passe de ~25 à plus de 2 500 salariés : Combats de pouvoir, lèche, hiérarchies absurdes - Mathieu refuse de jouer ce jeu, dors parfois dans son bureau. **Charles de LEUSSE** et **Julien GAUTIER** y passent quasi tous les jours. Les mardis : Open bar au "Le Garage" (grande salle dédiée au RdC), musique à fond, alcool payé par les différents services de la boîte. Gestion du parc informatique et bureautique de la plateforme Call Center (350 postes). Gestion des stocks, recrutement, formation, encadrement. Responsable hotline : **Sébastien ANDRIVET** (dit "GrandSeb" — assez grand). Responsable des standardistes (aka Bunnies) : **Agathe ROBIAUD** — Petite, brune auburn, "tête de souris", toujours en contact. Bunnies notables : **Fleur MARTY** (goth, voir 1996-1998), **Fanny CALVEZ** (meilleure amie du moment, chanteuse hard-rock, embauchée via Mathieu au standard), **Céline THOMAS** (pseudo "Linece", surnommée "La Déménageuse Est-Allemande" — son ex, qu'il fait rentrer au service commercial, responsable : **Pascale RELOUZAT**). **Charles de LEUSSE** embauché comme "Bunny" (standardiste de la hotline) grâce à Mathieu — Agathe demande si Charles est sérieux car il est vautré comme un dépressif sur sa chaise d'entretien. Mathieu s'en porte garant. Charles finit par la suite hotlineur, restera environ un an de plus que Mathieu. Visites VIP déléguées à Mathieu ("doyen" de la prod avec JoeKid) : **Thierry LHERMITTE** (adorable — partenariat Grolier "formation à Internet", prend anonymement un appel hotline, paie le déjeuner de toute l'équipe), **Mylène FARMER** ("la Vilaine Fermière" comme dit Mathieu — les yeux rivés sur son Palm Pilot, n'écoute rien — laissée en plan au 2e étage), **Patricia KASS** (idem). Un soir en pleine nuit dans le hall du Bâtiment 26 : Mathieu croise **Arnaud LAGARDÈRE** et **Fabrice SERGENT** faisant une course de mocassins sur le sol ciré du stuc du hall d'entrée du batimeent 026 dans le noir — ils ont failli lui rentrer dedans. S'il avait eu un mobile à l'époque, il serait riche !
- **Depuis 2000** : Conception de sites web pour PME et maintenance informatique à domicile, sur Paris et Aix en Provence.
- **2000 (16 mai)** : Concert **KORN + Guests** au Palais Omnisports de Paris-Bercy avec Clément BARATIER — invitations obtenues via Damien EPIC (contact industrie musicale), orga. ALIAS, place non numérotée, invitation gratuite (0,00 FRS), n° 167474. Ils font partie des spectateurs sélectionnés pour intégrer la "Cage" : unique structure en fer suspendue à ~3m au-dessus de la scène, fermée à clef, ~15 personnes, ~3h sans sortie possible — un élément scénographique central de la tournée. Chaque "prisonnier" a signé le "Contrat Korn Cage" avant d'entrer. Point fort : Jonathan DAVIS monte régulièrement devant la cage pour narguer les prisonniers en plein show. Mathieu s'en souvient avec amusement.
- **2000 (25 juin)** : Cinéma **Pathé Wepler** (Place de Clichy), Salle 3 — séance de *Mon voisin le tueur* à 15h06. Ticket souvenir mentionne « PASS 52F ». Deux places prises, probablement avec Laetitia (copine de l'époque); 52 F semble cher pour une place seule, donc peut-être le prix des deux.
- **2001-2005** : Sorties GAN quasi-hebdomadaires avec Egnee. Il enseigne à Mathieu la fabrication de fumigènes au chlorate de soude, sucre et farine (explosif si compressé). Mathieu est surnommé "l'enfumeur fou" et enfume Egnee lors de l'un de ses anniversaires dans le GRS. Expéditions notables : rappel dans l'ancien entrepôt SERNAM de Cardinet (rasé depuis — Parc Martin Luther King), avec l'ex Céline ; gigantesque vide SNCF au nord de Paris ; carrières de Saint-Cloud avec Jean-Baptiste et Jessie JACOB JULIE (fille de la créatrice de Gotcha).
- **2001-2002** : Dirigeant – Technicien Micro Réseau at WDA + (75). Création d'une structure de prestation de services informatiques pour particuliers avec Charles. Gestion du portefeuille client, maintenances matérielle et logicielle sur parc - Windows 3.x, 9x, 2000 & Mac OS.
- **~2001** : Adoption du chat Indy avec Laetitia LAMY, à l'association «L'École du Chat Libre» (17e arrondissement de Paris). Baptisé «Indy de la Clapiotte CHARREYROISE» en référence au film «La Cité de la Peur» des Nuls. Chat noir et blanc, très gentil.
- **2001** : Départ de Club-Internet après rachat par T-Online ("des gros cons"). Tout change, tout le monde pose sa démission. Mathieu se pointe de moins en moins. La responsable RH, Ariane COURTOIS de VICOSE, tente de lui coller une faute lourde pour le virer. Il l'aide et se barre après plus de 5 ans de bons et loyaux services, sans indemnités.
- **2001 (6 avril)** : Rencontre de Jean-Michel FRIEDMANN, dit "Egnee" (ou "L'Araignée Noire", Mathieu ayant orthographié son pseudo avec un E final comme dans « araignée »), dans les Catacombes de Paris, Grand Réseau Sud (GRS), XIVe arrondissement, secteur derrière la Salle Z (à 30 mètres sous terre). Détail a posteriori : Egnee est né le **6 avril 1974** — Mathieu l'a donc rencontré le jour même de son 27e anniversaire. Il fêtait vraisemblablement ça dans les katas ce soir-là. Descente avec le GAN : LGF (Mathieu), Charles aka "Le Fameux", Julien et JB aka "SennaIsAlive". Egnee — membre de la "Cour des Fous" (team de Katastars) — leur fournit un accès PS (Puits de Service) pour sortir plus vite. Rencontre simultanée de son ami "Barbotte", agent de la Voirie de Paris en journée, se soûlant en permanence et finissant ses soirées dans les galeries avec une poule d'eau, sans plan ni lampe.
- **2001 (juillet/août)** : Voyage en Floride avec Laetitia LAMY et sa mère — 3 semaines, tour complet de la Floride. Seul voyage en avion à l'étranger de la vie de Mathieu. Chevrolet automatique (type Malibu ou équivalent — berline 5 portes familiale, beige, clim, sans toit ouvrant) louée par la mère. Premier vrai contact de Mathieu avec une voiture routière (conduite sur parking). Voir section Véhicules & Conduite.
- **2001 (22 juillet)** : Cinéma **UGC Orléans**, Salle 3 — séance à 19h55 de *Lara Croft: Tomb Raider* (sorti en juillet 2001 en France), probablement avec Laetitia à Orléans (37 Francs). L'identité exacte du film est reconstituée à partir de la date et du titre général "Lara Croft" disponible à cette époque.
- **2001 (17 novembre)** : Soirée chez la mère de Clément BARATIER (ancienne maison de BALZAC, Paris 5e) -- dernière soirée que Mathieu y aura jamais. Ambiance mélangée (garçons et filles, potes à Clément). Une blonde faisait l'objet de toutes les attentions, Clément compris. Mathieu avait amené Charles de LEUSSE. Dernière fois que Mathieu a vu la mère de Clément. Photos existantes.
- **2002-2007** : Relation avec Eva SALOMON (amie d'enfance car Jean SALOMON et Anne et Henri CHARREYRE étaient potes de fac de médecine). Brune, yeux marron. Petite, Espagnole. Vivait chez son père Jean SALOMON dans le XVIIe. Sa mère est morte quand Eva avait 16 ans du cancer du sein ; c'était la meilleure amie de la mère de Mathieu. Eva a une grande soeur : **Barbara SALOMON**, surnommée "Barbie". Barbara s'est mariée avec **Matthieu GALAND** à Bordeaux le **4 juin 2005** — Mathieu y était invité. Matthieu GALAND était le gendre parfait pour Jeannot (Jean SALOMON, le père) : Mathieu l'a mal vécu. La soirée fut éprouvante : toute la famille SALOMON le prenait pour un nul. Il s'est baladé seul un moment pour souffler — personne n'a rien remarqué. Ils ont eu un ou deux enfants. La relation de Mathieu avec Barbara était mitigée : elle le prenait pour un loser. En règle générale, toute la famille SALOMON le considérait comme un raté. Ils vivent ensemble en premier lieu au studio de la Villa Jacquemont, puis sur Aix (au 27 rue de l'Opéra, 13100 et 46bis rue Cardinale, 13100), puis reviennent en 2005 sur Paris, dans du locatif (50 m²) au 13 rue Brochant (75017). Fin décembre 2002 : séjour à Méribel avec Eva, Charles, autres amis ; Julien à Val Thorens avec Damien. Fin juillet 2003 : décision de partir pour Aix, emménagement début août 2003 rue de l'Opéra. En juin 2004, tante Florence VIEUVILLE (née MONTJOL) envoie des huissiers à la mère de Mathieu pour le forcer à partir du 27 rue de l'Opéra, qu'elle voulait vendre après l'héritage de Fanette BOIZARD (née SICARD) en attaquant ses deux soeurs lors du partage. Juillet 2004 : Mathieu et Eva cherchent un nouvel appartement à Aix, avec caution de Jean SALOMON (père d'Eva). Trouvent le 46bis rue Cardinale à Aix-en-Provence (sous les toits, ancienne dépendance d'hôtel particulier, quasi de plain-pied, loyer 1000 €/mois). Déménagement mi-juillet à mi-août 2004 ; pendaison de crémaillère le 16 août 2004 avec amis et Philippe PAULY. Fin août 2004 : quittent définitivement le 27 rue de l'Opéra. Janvier 2005 : Eva ayant trouvé un travail à Paris, déménagement au 13 rue Brochant, 75017 (5e étage cour). Eva plaque finalement Mathieu fin août 2007 ; retour à la Villa Jacquemont en septembre 2007.
- **2002-2005** : Habitation à Aix en Provence (au 27 rue de l'Opéra, 13100 et 46bis rue Cardinale, 13100).
- **2002-2003** : Technicien Micro Réseau niv. 3 at Thalès IS / EdF & Thomson (75). Responsable de la gestion des incidents critiques (400 postes) en milieux sensibles. Technicien Micro Réseau de Support niveau 3 - Windows 3.x, 9x, NT 4.0, 2000.
- **2002** : Relation avec Marie-Catherine PERVELIS (MariKat), connue à la sortie d'un concert d'Andrew W.K à l'Elysée Montmartre. Grecque, cheveux châtains ou bruns, yeux verts. Marie-Catherine était **mineure au début de la relation** — c'est pour cette raison que ses parents étaient réticents.
- **2002 (été)** : Emmenagement rapide à Nice, derrière le Palais de la Méditérannée. Appartement appartenant à la famille de Dominique PRADAL, un ami et voisin de Mathieu au 3 villa Jacquemont à l'époque au 2ème étage gauche puis droite (Décédé depuis).
- **2002 (début septembre)** : Relation avec la "Strasbourgeoise" (prénom oublié). Brune ("cheveux auburn quand je l'ai rencontrée"). Courte durée — fin septembre 2002.
- **2002 (18 octobre)** : Cinéma **Gaumont Opéra 1er** (Paris), Salle 1 — séance de *Signes* à 22h15, prix 7,80 € la place, 2 tickets. Première diffusion française probable du film, très bon souvenir. Très probablement avec Eva.
- **2002 (10 décembre)** : Décès de Fanette BOIZARD née SICARD à Aix-en-Provence à l'age de 80 ans. Le Domaine Saint-Antonin passe à sa fille Anne MONTJOL (13e propriétaire). Grand-mère maternelle de Mathieu CHARREYRE.
- **2003-2005** : Technicien Micro Réseau niv. 2/3 – Gestion de parc at SCC (13xxx). Activités intérim sur périmètre technique niveau 2/3 jusqu'à gestion de parc info. – Windows 98, 2000, XP, 2003.
- **Depuis 2003** : Bêta-testeur officiel hardware et support réseau pour SONY UK (PS3, PS2 et PsP).
- **2003 (11 mars)** : Achat de la R5 "Titine" (R5 Five 1991) par l'association WDA auprès de Jean François LUCAS (16 rue Pierre Reverdy, Paris 19e), 400 €, signé par Charles de LEUSSE comme trésorier de l'époque. Carte grise au nom de la WDA. *Note : la date 05/01/1998 figurait précédemment par erreur de mémoire ; la date exacte est celle de l'acte de vente officiel.* Voir section Véhicules & Conduite.
- **2003 (04 juin)** : Concert **Superbus** au **Bataclan** (Paris 11e), 20h00. 3 tickets placement libre à 23,10 € chacun. Très probablement avec **Eva SALOMON** et **Charles de LEUSSE**. Tickets conservés précieusement à Saint-Antonin.
- **2003 (24 octobre)** : Cinéma **Cézanne** (Aix-en-Provence), Salle 2 — séance à 20h00 de *Desperado* (film de 1995/1996, donc probable rediffusion/reprise), billet à 7,80 €. Compagnon ou compagne inconnu(e).
- **2004 (04 janvier)** : Cinéma **Cézanne** (Aix-en-Provence), Salle 7 — séance à 20h00 de *Scary Movie*, 2 tickets à 7,80 € pièce. Très probablement avec Eva.
- **2004 (05 février)** : Cinéma **Cézanne** (Aix-en-Provence), Salle 1 — séance à 20h00 de *Les 11 Commandements*. 3 tickets en euros illisibles ; confirmé avec Eva et Charles.
- **2004 (23 juin)** : Concert **Metallica** avec **Slipknot** en première partie au **Parc des Princes** (Paris), 18h00. Tribune rouge présidentielle, place 50,50 €. Billet seul de Mathieu retrouvé ; non certain s'il était allé seul ou non. Ticket conservé précieusement à Saint-Antonin.
- **Depuis 2005** : Gérant & propriétaire de la marque « numericlic.com ». (Marque déposée – N° I.N.P.I. : 05 3 389 483)
- **~2005-2012** : Jean-Michel FRIEDMANN ("Egnee") incarcéré pendant ce laps de temps (dates et durée inconnues) pour avoir fait exploser son propre scooter au C4 (on le lui avait volé), une voisine l'ayant vu poser l'explosif devant le domicile du voleur. Fin des sorties GAN hebdomadaires.
- **2005** : Création de Numericlic, projet commercial sur la WDA (devait s'appeler WDA+ avec Charles). Dépôt de marque, mais n'a jamais marché.
- **2005** : Habitation au 13 rue Brochant, 75017 Paris.
- **2005** : Rencontre avec **Fabien REMBLIER** (acteur et réalisateur, ex-AB Productions), via la WDA — BAREJO Prod. voulait faire enlever du matériel Apple, Fabien gérait leur parc informatique. Début d'une amitié durable.
- **2005** : Gérant de parc informatique at AVENIR Télécom (93360). Gestion polyvalente du parc informatique et réseau (60 postes) - Windows 2000, XP, 2003. Reprise du service informatique, refonte de l'infrastructure réseau et Active Directory. Maintenance sur site, entretien et personnalisation des postes, mise en place du service VoIP.
- **2005 (25 juin)** : Concert **Iron Maiden** au **Parc des Princes** (Paris), 18h30. Pelouse, 45 €, une seule place. Ticket conservé précieusement à Saint-Antonin.
- **2005 (18 décembre)** : Théâtre **Petit Montparnasse** (Paris 14e), fauteuils banquette droite 5 — spectacle *DEMAISON* de François-Xavier DEMAISON à 16h00, invitations première catégorie offertes par l'amie d'Eva qui travaillait au Kiosque. Était réticent, mais Mathieu a beaucoup aimé.
- **2006 (27 janvier)** : Cyrille ROBIN devient membre de l'association WDA. Bidouilleur rétro, cataphile, connu dans le milieu de l'urbex (sessions GAN avec Mathieu).
- **2006 (9 juin)** : Concert **Red Hot Chili Peppers** au **Palais Omnisports de Paris-Bercy**, tournée *Stadium Arcadium*. Avec Eva SALOMON. Clément BARATIER pense qu'il était également présent ce soir-là (déclaration 2026, non confirmée par Mathieu). (Mathieu n'était plus certain en 2026 si c'était les GNR ou les RHCP -- confirmation setlist.fm : c'était bien les RHCP.)
- **2006 (20 juin, date setlist.fm -- Mathieu et Clément se souviennent du 21)** : Concert **Guns N' Roses** au **Palais Omnisports de Paris-Bercy** (même salle que le Korn de mai 2000), tournée *Chinese Democracy Tour 06/07*. Présents : Mathieu, Clément BARATIER et Eva SALOMON. Placement : fond de salle, gradins bas centraux. Eva et Mathieu sont restés dans les gradins ; Clément est allé en fosse avec un pote à lui pour se coller à la scène. Note date : Mathieu croit que c'était le 21 juin, Clément se souvient du "premier jour de l'été" (solstice 2006 = 21 juin) -- setlist.fm et Wikipedia confirment le 20 juin. Ecart d'un jour dans les souvenirs, 20 ans après.
- **2006 (30 juillet)** : Concert **Guns N' Roses**, **Wembley Arena**, London, Angleterre. 12 750 places, complet. Tournée *Chinese Democracy Tour 06/07*. Avec Eva SALOMON. Izzy Stradlin présent. Hôtel quartier Westminster. -- Eva avait acheté des places soi-disant "VIP" : en réalité, uniquement un diner en salle de réception avant le concert, aucune rencontre avec le groupe. Eva déçue. Axl très en retard ce soir-là. Mathieu a tenté de filouter pour accéder aux loges, sans succès. Photos du séjour prises au **Minolta Dimage 7i**, horodatées "06/08/2006" : date de transfert sur ordinateur, non date de concert. -- Retour Paris le **31 juillet 2006** : bus depuis Wembley jusqu'à la gare Eurostar, puis bus à nouveau depuis Paris jusqu'à la rue Brochant (domicile avec Eva) -- des heures de trajet épuisant. Première grande engueulade avec Eva dans l'Eurostar, qui a amorcé leur séparation. Dernier voyage de Mathieu à Londres à ce jour.
- **2006 (17 juin)** : Apéro dînatoire sur le **Pont des Arts** à Paris — une quinzaine de personnes, dernier grand moment de vie sociale collective dont Mathieu se souvient. Présents : Mathieu, Eva SALOMON, Philippe PAULY (et la nana AA qui l'a rejoint en cours de soirée), Clément BARATIER, Cédric DONNARD, Jybhe (Jean-Baptiste LEMONNIER), Cyrille ROBIN, des amies d'Eva. Mathieu n'a plus jamais eu ce genre de soirée depuis.
- **2006-2007** : Gérant de parc informatique at Lycée Buffon (75015). Gestion du parc informatique et réseau (250 postes) et du stock bureautique - Windows 98, XP. Maintenance matérielle et logicielle du parc, attribution de postes et rotation.
- **2007 (juin-juillet)** : Exposition publique WDA « L'Homme Numérique Nomade » à l'Espace Landowski, Boulogne-Billancourt (19 juin-13 juillet), première sortie massive de la collection (500+ pièces), reportage Poptronics, ITRNews et Freenews.
- **2007 (septembre)** : Relation avec **Pascale MIQUEL**, connue à l'anniversaire du cousin de Mathieu, Philippe PAULY, à Fontainebleau (21 septembre 2007). Mathieu sort avec elle après l'anniversaire ; elle était le plan Meetic de Philippe. Elle avait 8 ans de plus que Mathieu (41 ans).
- **2007 (décembre)** : Relation avec **Cindy ANGELVY**, première (et seule) rencontre Meetic (pour tester après l'histoire de Philippe / Pascale) en décembre 2007 (sortie brève (quelques semaines), qualifiée de "tarée" (une semaine apèes notre premier diner (premier rendez-vous) dans un restaurant du XVIIème, elle me présentait à ses parents chez Mathieu, à la villa !). Elle fumait beaucoup. Odeur coroporelle très forte. Elle vait un chien berger allemand nommé **Clyde** très sympa que Mathieu promenait le soir dans le XVII/XVIIIème.
- **Depuis 2008 (déclaré officiellement le 08/01/2010)** : Artiste auteur photographe professionnel. Conceptions artistiques, évènementiel, objet (packshots), entreprises, conférences, particuliers. Réalisation, intégration, administration du book https://mathieu.charreyre.net (Code APE : 90.03a - Siret : 519 384 226 00014).
- **2008–2009** : Consultant en conservation du patrimoine numérique at BnF (75013). Réalisation d'une étude sur les fondements matériels et logiciels pour la Bibliothèque Nationale de France (BnF). Etude préliminaire et mise en place d'un projet européen sur l'historique des supports numériques, leur état, leur conservation et leur restauration. (Projet K.E.E.P). Conseil sur la politique de préservation et pérennisation du patrimoine numérique. Prestation de restauration électronique et esthétique de collections numériques.
- **2008** : Gérant de parc informatique VIP PC & Mac at OGER International (93400). Pistonné par Charles de LEUSSE (lui-même orienté par sa boîte de presta post-Club-Internet). Statut prestataire. Parc VIP (Cie Aramco), 250 postes, 2 niveaux. Voir section dédiée OGER International (2008).
- **2008 (début)** : Relation très brève avec **Lydia PASINETTI**, très belle fille, fille de militaire, rencontrée lors d'une prestation photo pour **Franck BOMPANI**. Franck organisait des soirées événementielles plusieurs fois par semaine sur Paris ; c'est **Julien BORNSTEIN** qui avait présenté Mathieu à Franck. Julien BORNSTEIN, ancien hotlineur PC à Club-Internet (connu à l'époque où Mathieu y travaillait), avait fondé ParisBouge dès 2001 après son départ de Club-Internet — un agenda de sorties parisiennes (soirées, concerts, expos, restaurants, bars) devenu une référence. Société PARISBOUGE EURL, siège 49 rue de Ponthieu, 75008 Paris, SIRET B 493 254 718, APE 6201Z. Julien en est toujours le directeur de la publication en 2026 (site actif depuis 2001, © 2001-2026 ParisBouge.com). Il avait besoin d'un photographe pour couvrir ses soirées "Metro Boulot Bateau" (MBB) sur la péniche Concorde Atlantique — des after du jeudi soir. Julien BORNSTEIN et Franck BOMPANI ont été les deux principaux clients photo événementiel de Mathieu entre 2008 et 2010 environ. C'est également lors de ces soirées MBB que Mathieu a rencontré AnSo (8 août 2008 sur la péniche "**Concorde Atlantique**").
- **2008 (mai-août)** : Relation avec **Luana TOSCANO** (aka **Lou**), Brésilienne aux dents longues. Brune, yeux marrons, frisotée. Elle habitait chez son mec qu'elle trompait allègrement ; Mathieu ne devait pas être le premier (ni le dernier). Elle avait besoin de son mec pour espérer avoir la nationalité française car sinon elle repartait dans les favelas. Connue comme cuisinière dans les restaurants d'entreprise d'OGER où Mathieu travaillait comme gérant de parc info.
- **2008 (06 juillet)** : **Sub Party 04** -- Photographe officiel et membre du staff organisateur. Départ gare de Gallieni (Paris 12e). Photos archivées.
- **2008 (8 août)** : Rencontre avec **Anne-Sophie LESAGE-MÜNCH** (aka **AnSo**) sur la péniche parisienne "Concorde Atlantique", où Mathieu était photographe événementiel pour une soirée "Metro Boulot Bateau" (MBB) organisée par Franck BOMPANI et Julien BORNSTEIN (ancien hotlineur PC à Club-Internet, fondateur et directeur de ParisBouge.com depuis 2001 — https://www.parisbouge.com). Blonde aux yeux bleus, nationalité Belge. Elle était venue avec des amies comme clientes. Cet anniversaire de rencontre est fêté chaque année par Mathieu et AnSo (et Ambre désormais), souvent à Marseille dans un bel hôtel (NH collection de la rue des Dames, C2 ou plus souvent le Grand hotel Beauvau).
- **2008 (23 aout)** : Achat du **Peugeot Ludix Trend 50cm3** neuf (rouge Vendôme, débridé, bi-places) chez Peugeot Cycle de la Grande Armée, Paris. 1 500 €, avancés par Charles de LEUSSE. Très utilisé ensuite pour PhotoMat (photos d'events parisiens de nuit).
- **2008 (31 octobre)** : **Sub Party 05** -- Photographe officiel et staff. Départ gare d'Austerlitz. Photos archivées.
- **2008 (29 décembre)** : **Sub Party 06** -- Photographe officiel et staff. Départ gare de Nation. Photos archivées.
- **2009** : Soirée aux "Planches" pour les 15 ans de Club-Internet.
- **2009 (25 mars)** : Décès à Paris de Dominique Agnès Christine Mireille MONTJOL à l'age de 51 ans. Fille De Fanette SICARD et Christian MONTJOL. Soeur d'Anne MONTJOL et de Florence MONTJOL. Tante, Marraine et grande soeur de coeur de Mathieu CHARREYRE.
- **2009** : Trahison de Julien GAUTIER : tentative de vente, de sa propre initiative, d'une grande partie de la collection WDA stockée dans l'usine familiale à Chartres, pour environ 75.000 euros. Mathieu l'exclut de l'association sans porter plainte. Damien ANSTETT, au lieu de soutenir Mathieu, prend le parti de Julien et devient agressif à son encontre. Dans la foulée, Charles de LEUSSE cesse aussi tout contact avec Mathieu, prétextant auprès de leurs amis communs que Mathieu lui doit de l'argent. Double abandon (Charles/Julien) vécu comme une trahison profonde.
- **2009** : Début du conflit d'indivision sur le Domaine Saint-Antonin. Les cousins cherchent à sortir de l'indivision, marquant le début d'une longue bataille juridique. Les parents CHARREYRE (Anne et Henri) gagnent du temps.
- **2009 (06 mai)** : Prestation photo bénévole pour **Oldelaf** à l'**Européen** (Paris 17e), après une découverte via le clip YouTube **"Le Café"** et un contact avec **Olivier DELAFOSSE**.
- **2009 (date inconnue)** : **Sub Party 07** -- Photographe officiel et staff. Photos introuvables.
- **2009 (14 novembre)** : **Sub Party 08 Carnaval** -- Photographe officiel et staff.
- **2009 (date inconnue)** : **Sub Party 09 Black & Red** -- Photographe officiel et staff. Photos introuvables.
- **2010** : Assistant R.O.C (Responsable Opérationnel de Compte) / Support niveau 2 et 3 PC, Mac (Windows XP, Vista & Mac OS X.6) & Réseau au siège du CNRS (75016). Gestion des incidents critiques d'un parc informatique VIP et mixte (850 postes).
- **2010** : Co-fondation de "Club-Replugged", association officielle des anciens salariés de Club-Internet, Lagardère et Grolier — décidée lors de la soirée des "Planches" en 2009 (fête de la fin de Club, racheté par SFR). Mathieu = Président. AnSo était présente ce soir-là, ainsi que Jean-Baptiste LEMONNIER (alias "Jybhe"), membre bénévole de la WDA, musicien MAO. Depuis, il ne reste que Mathieu (Président) et AnSo (Trésorière). Objectif : garder le contact entre anciens. https://www.club-inter.net
- **2010** : Gérant de Parc & Stocks nationaux – Responsable Logistique National at Crédit Agricole Assurance France (CAAGIS) (75015). Gestionnaire du parc informatique et téléphonique (ToIP) national (2700 postes, 7 sites nationaux). Responsable logistique national du SDP – Windows 2000, XP, Seven & Mac OS X. Gestion et suivi des stocks nationaux, réception de matériel, reprise de l'inventaire général, suivi des maintenances constructeurs, prévisionnels. Conseils et formation niveau 3 SDP.
- **2010 (date inconnue)** : **Sub Party 10** -- Photographe officiel et staff. Photos introuvables.
- **2010 (08 janvier)** : Déclaration officielle de l'activité photographique **PhotoMat** à l'AGESSA (Association pour la Gestion de la Sécurité Sociale des Auteurs), sous le régime Artiste-Auteur Photographe (SIRET 519 384 226 00014, APE 90.03A). Formalisation motivée par Franck BOMPANI, qui devait lui-même se mettre en règle ; C'est Julien BORNSTEIN qui l'avait présenté à Franck. Statut à vie, sans cotisations tant que les plafonds de revenus artistiques ne sont pas dépassés (seuils jamais atteints). Autorisation de facturer TTC (avec TVA). Tarif pratiqué en 2008 pour les amis : Environ 80 € TTC par soirée événementielle.
- **2010 (30 janvier)** : Concert **Oldelaf** à l'**Olympia** (Paris 9e) avec AnSo, invitation offerte ; affiche A3 promo dédicacée « Pour le + sportif des Mathieu du monde de la part des - sportifs des chanteurs de variété », encadrée dans la chambre 3 du Domaine Saint-Antonin.
- **2010 (18 février)** : Mathieu et AnSo récupèrent deux chatonnes, **Ankou** et **Sabbath**, à peine un mois ou deux, dans la portée de la chatte de la mère de Marie ABADIE, amie d'AnSo.
- **2010 (13 juin)** : **Sub Party 11 Les Sports d'Hiver** -- Photographe officiel et staff. Départ gare Louis Blanc (Paris 10e). Photos archivées. **Fin du staff originel** : la RATP a mis fin à la soirée, renvoyant tout le monde à l'extérieur. Dernière SubParty à laquelle Mathieu participera. Recrutement initial : **Senami AYITE**, organisateur du staff, avait repéré les photos de Mathieu et l'avait recruté directement pour intégrer le staff. Mission entièrement bénévole. Ambiance : "bordel pas possible, mais fun".
- **2010 (18 juin)** : Concert **AC/DC** au **Stade de France** (Paris), pelouse Or, 78,50 €. Mathieu y est allé seul. C’est lors de ce concert, à force de taper du pied en fosse pour suivre le rythme, qu’il s’est probablement fracturé un os du talon droit : depuis, la pose du pied au sol reste douloureuse quelques minutes après de longues nuits de repos. Grand souvenir, même si le billet n’a pas été retrouvé (seul le ticket d’achat subsiste). Son cousin Frédéric PAULY lui a avoué avoir aussi assisté au même concert ce soir-là, mais ils ne se sont pas croisés.
- **2010 (juillet)** : Dernière facture officielle PhotoMat (activité événementielle rémunérée). Fin de la collaboration avec Franck BOMPANI suite à une dispute -- milieu décrit par Mathieu comme toxique (drogues, alcool). Quelques rares prestations ponctuelles suivront encore pour la boutique Replay (2012-2013), sans jamais reprendre véritablement l'activité. Le Canon EOS 450D a également rendu l'âme durant cette période, clapet bloqué à environ 250 000 déclenchements lors d'une prestation photo pour le **Groupe Ambre 9** (de Fanny). Boitier conservé en souvenir au Domaine Saint-Antonin, pièces détachées revendues. Remplacé par un Canon EOS 7D acheté neuf à sa sortie à la FNAC des Ternes.
- **2010 (13 septembre)** : Concert **Guns N' Roses** au **Palais Omnisports de Paris-Bercy**, 20h00. Deux billets : Balcon T1 catégorie 3 (places 89 et 68, 49,90 € chacune) et fosse porte 27 (59,80 €). Tickets conservés précieusement à Saint-Antonin.
- **2010 (20 septembre)** : Concert **Ozzy Osbourne** avec **Korn** en première partie, au **Palais Omnisports de Paris-Bercy**, 19h00, place de fosse porte 27, 67,50 €. Ozzy a balancé de la mousse sur tout le monde, Mathieu était aux premiers rangs de la fosse. Pendant 10 jours, plaques au visage : la mousse devait être dégueulasse. Un des meilleurs concerts de Mathieu. Ticket et confetis du concert conservés précieusement à Saint-Antonin.
- **2010 (10 décembre)** : Concert **Oldelaf** à l'**Alhambra** (Paris 10), 20h00, invitation pour 2 places initialement à 24,20 € la place. Anniversaire public d'Oldelaf, invité par **Monsieur D** de l'époque, devenu ami sur Facebook.
- **2010 (20 décembre)** : Indy («Indy de la Clapiotte CHARREYROISE»), le chat de Mathieu, est opéré d'une tumeur au cou consécutive aux vaccins répétés, à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris). L'opération et la chimiothérapie sont intégralement prises en charge par Henri CHARREYRE.
- **mi-2011 à fin 2012 (bénévole)** : Photographe officiel de la team du **Rocky Horror Picture Show** au **Studio Galande** (42 rue Galande, Paris 5e) -- la salle culte qui projette le film en séance participative interactive tous les vendredis et samedis depuis des décennies. Mission entièrement bénévole, par amour du film et de l'ambiance. Une expérience dont Mathieu est très fier. Le Rocky Horror Picture Show est l'un de ses films fétiches.
- **2011** : Gérant de Parc et Stocks nationaux at SAGE SAS (75017). Gestionnaire du parc informatique national (2700 postes, 21 sites nationaux). – Windows XP, Seven & Mac OS X. Gestion et suivi des stocks locaux, réception de matériel, reprise totale de l'inventaire général.
- **2011** : Interview professionnelle pour Packed, détaillant la collection WDA, acquisitions par dons, achats, échanges (swaps), conservation spécialisée (isolation des composants pour éviter la corrosion, reconditionnement matériel), spécialisation dans les formats legacy (logiciels, jeux, OS anciens), maillage européen pour échanges et préservation collaborative, expertise en archivage web.
- **2011 (4 août)** : Décès d'Indy («Indy de la Clapiotte CHARREYROISE»), chat de Mathieu, à l'âge de 11 ans, euthanasié à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris) suite à sa tumeur au cou. Ses cendres sont dispersées autour de la Chapelle du Domaine Saint-Antonin ; l'urne est conservée dans le bureau du Domaine.
- **2011 (21 août)** : Récupération du chat Zuul (anciennement «Fripouille»), laissé dehors par sa propriétaire, gardienne d'immeuble portugaise rue Lemercier (75017), partie au Portugal. Rebaptisé Zuul, en référence à Zuul (SOS Fantômes). Adoption avec l'accord de la propriétaire, qui s'en fichait.
- **2011 (1 novembre)** : Portée d'Ankou : 4 chatons (père : Zuul). Morticia est gardée.
- **2011 (31 décembre)** : Réveillon du Nouvel An chez Lionel BOYON à Suresnes.
- **2012-2013** : Partenariat avec la SARL Cesny Conseils (75005), appartenant à Lionel BOYON. Dans ce cadre, Mathieu devient cogérant de la boutique **Replay** (5 rue des Écoles, 75005), créée par Cesny Conseils, en binôme avec Vincent BAUDIN (ancien professeur particuliers de mathématiques et physique de Mathieu). Assistance, montage, maintenance & suivi clientèle sur matériel numérique de toutes générations et toutes marques. Rupture du partenariat suite à la trahison de Lionel BOYON : celui-ci revendait dans le dos de Mathieu le matériel WDA que les gens venaient donner à la boutique en son absence. La boutique Replay a par la suite fermé définitivement ; le bail n'a à ce jour toujours pas été repris.
- **2012 (5 janvier)** : Portée de Sabbath : 7 chatons dont 1 mort-né, trop serré dans son petit ventre (père : Zuul). Kali est gardée.
- **2012** : Mathieu retrouve Jean-Michel FRIEDMANN ("Egnee") après sa sortie de prison, avec AnSo ; Egnee avait alors une rate. Il vient diner à la Villa Jacquemont.
- **2012 (9 janvier)** : Expo des partenaires MO5.com avec Lionel BOYON.
- **2012 (4 mai)** : Décès d'**Adam YAUCH**, alias **MCA**, un des trois **Beastie Boys**, à New York, à 47 ans, d'un cancer de la glande parotide. Le groupe s'arrête là.
- **2012 (4 avril)** : Disneyland Paris avec AnSo et Lionel BOYON.
- **2012 (7 juillet)** : Prestation photo bénévole (amie) — **Ambre 9** en concert à la **Guinness Tavern** (Les Halles, Paris). Groupe de Fanny CALVEZ. Mathieu a les photos.
- **2012 (13 juillet)** : Reportage photo rémunéré — anniversaire de l'animateur radio **"Maurice"**, figure assez connue dans les années 2000, sur la péniche **L'Albatros** à Paris. Mathieu est payé pour couvrir l'événement.
- **2012 (17 juillet)** : Prestation photo bénévole (amie) — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (26 juillet)** : Prestation photo bénévole (amie) — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (27 juillet)** : Prestation photo bénévole (amie) — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (30 août)** : Prestation photo bénévole (amie) — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (7 septembre)** : Prestation photo bénévole (amie) — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (14 septembre, 19 h)** : Trilogie **Retour vers le Futur** au Grand Rex (1 boulevard Poissonnière, 75002), séance « 100 ans Universal ». Deux places non numérotées, 21 euros l'une, achetées à la Fnac. Mathieu y va avec AnSo.
- **2012 (6 octobre)** : Prestation photo bénévole (amie) — **Captain FraPat** au **Glazart** (La Villette), 19h00, dans le cadre du premier tour du **Fallenfest**. Ticket 10 euros, invité par Franck. Formation fondée par **Franck** (le compagnon de Fanny) et **Patrick** (ancien guitariste d'Ambre 9 — "Fra" pour Franck, "Pat" pour Patrick). Mathieu a les photos.
- **2013 (5 juin)** : Concert **Iron Maiden** au **Palais Omnisports de Paris-Bercy**, 19h30, tournée *Made in England European Tour 2013*. En fosse, porte 27. Deux tickets : un en invitation, l'autre payé 51 €. Tickets conservé précieusement à Saint-Antonin.
- **Depuis 2013** : Conservateur & Restaurateur du Patrimoine numérique, expertise, audit et restauration sur matériel numérique, toutes générations et marques confondues. (Sur activité Artistique : Code APE : 95.21z - Siret : 519 384 226 00014).
- **2013 (29 janvier)** : Prestation photo bénévole (amie) — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2013 (5 février)** : **France Ô** vient à la boutique **Replay** (5 rue des Écoles, 75005) pour les prémices d'un reportage sur le rétro-gaming. Via le réseau de Mathieu, **Lionel BOYON** est interviewé. Mathieu a les photos.
- **2013 (15 février)** : Prestation photo bénévole (amie) — **Captain FraPat** au **Petit Bain** (Paris), 19h00, demi-finale du **Fallenfest**. Ticket 12 euros, invité par Franck. Mathieu a les photos.
- **2013 (22 février)** : Prestation photo bénévole (amie) — **Captain FraPat**. Mathieu a les photos.
- **2013 (3 mars)** : Sortie urbex — **Sanatorium d'Angicourt** (Oise), avec **Anthony RAUCHEN** alias **"Le Korbo"** (lekorbo.be), urbexeur belge connu de Mathieu via les SubParty, une de ses copines, et la stagiaire PhotoMat de Mathieu. Plan de Le Korbo, qu'il souhaitait réaliser depuis longtemps. Restés toute l'après-midi sur place. Très grand bâtiment. Mathieu a les photos.
- **2013 (10 mars)** : Tentative urbex — **Sanatorium de Saint-Martin-du-Tertre** (Val-d'Oise), avec Le Korbo et la stagiaire PhotoMat de Mathieu. Pas réussi à pénétrer dans le coeur du bâtiment — session terminée assez vite. Mathieu a les photos.
- **2013 (27 mars)** : Sortie urbex — **Ancienne usine EDF/GDF désaffectée, 6 rue d'Aboukir** (Paris 1er, secteur place des Victoires), avec Le Korbo. Plan de Le Korbo. Mathieu a les photos.
- **2013 (9 avril)** : Prestation photo bénévole (amie) — **Heavy Rotation** à la **Scène Bastille**, 19h30, invitation (première partie : le groupe **Arrogant Criminals**). Ticket 15 euros sur le flyer, mais Mathieu était invité car photographe du groupe. Autre formation avec Fanny CALVEZ. Le leader (ancien guitariste d'Ambre 9) a pris la grosse tête, ce qui a conduit à la séparation du groupe. Mathieu a les photos.
- **2013 (18 avril)** : Retour à l'**ancienne usine EDF/GDF désaffectée, 6 rue d'Aboukir** (Paris 1er, place des Victoires), seul, pour des séances photo. Mathieu a les photos.
- **2013 (9 juin)** : Session GAN — **Bunker EDF sous la place des Victoires** (vide EDF souterrain, Paris 1er), avec Lionel BOYON et Cyrille ROBIN. Accès trouvé par Mathieu via **Anthony RAUCHEN** alias **"Le Korbo"** (lekorbo.be), urbexeur belge. Mathieu y avait déjà effectué des séances photo seul ou avec des stagiaires PhotoMat. Dernière visite : l'accès a été muré peu après. Mathieu a les photos.
- **2014** : Création du site "Le Connard.fr", exutoire sarcastique face aux critiques, avec généalogie humoristique (ancêtres "Honorade CHIEUSE" et "Anne VACHIER").
- **2014 (21 juillet)** : Achat de l'**Aprilia Rallye 50** (1996, occasion, ~400 €) à Saint-Antonin, en compagnie de Grégoire DELOEUVRE ("Greg/Caféine") venu passer un mois à retaper le Domaine. Greg l'a testée. Été ponctué d'une sortie aux **Calanques** avec Greg.
- **2015 (26 mai)** : Concert **AC/DC** au **Stade de France**, 18h30, tournée *Rock or Bust World Tour*. Pelouse Or, secteur Ouest, porte R. Ticket acheté 89,50 €. Ticket conservé précieusement à Saint-Antonin.
- **2015 (7 juin)** : Naissance d'**Ambre CHARREYRE-LESAGE**, dans le même hôpital que son père (75013). Symbole de continuité familiale. Future 15ème propriétaire du Domaine Saint-Antonin.
- **2015 (21 octobre)** : **Retour vers le Grand Rex**, les 30 ans de **Retour vers le Futur**, au Grand Rex. Place non numérotée, 37 euros. Bracelet 3662489. Les trois films étaient annoncés en VF. Le ticket est resté sur une carte « Joyeux Noël, Joyeux Spectacle », sans nom. Mathieu y voit le cadeau de Noël d'AnSo.
- **2017** : Lancement du site carte de visite mathieu.charreyre.net, ultra-léger et accessible.
- **2017 (25 avril)** : Acquisition du **KYMCO MXU 250** (quad 2005) — offert par sa propriétaire de Pertuis (livré gratuitement après qu'elle l'eut retrouvé éparpillé dans son jardin). Mathieu le remonte seul ; opérationnel en juin 2017 après remplacement du carburateur.
- **2017 (19 mai)** : Décès d'Henri CHARREYRE, à l'hôpital Sainte-Anne (Paris 14e) à l'age de 72 ans, appris par un appel téléphonique d'Edith PAULY pendant que Mathieu était à Saint-Antonin. Inhumé le **23 mai 2017** dans la concession perpétuelle n° BAT 00230 PP 1890 du cimetière des Batignolles. Élisabeth PAULY (grande soeur d'Henri) a pris en charge l'intégralité des obsèques : de la messe célébrée à **Saint-Honoré d'Eylau** (Paris 16e) jusqu'à l'inhumation. **Dernière conversation avec Henri** : 1 ou 2 jours avant son décès. Mathieu était au Domaine Saint-Antonin, Henri sur son lit d'hôpital à Paris. Ils ont parlé de la gestion du Domaine, des différends familiaux — et la conversation a dégénéré en dispute : Mathieu a raccroché en gueulant. Il ne savait évidemment pas que ce serait la dernière fois qu'il entendrait la voix de son père. Il s'en veut énormément, et cette culpabilité ne l'a jamais quitté. Il avait pourtant avec son père plus d'atomes crochus qu'avec sa mère, qu'il décrit comme très froide.
- **2017** (succession Henri, véhicules) : Héritage de deux véhicules d'Henri CHARREYRE : une **Volkswagen Polo 1.4L grise métallisée** et la **Mercedes 1992 (231 KAC 75)**. Toutes deux stationnées dans la bergerie du Domaine Saint-Antonin avec la R5 "Titine".
- **2017 (06 octobre)** : Formalisation tardive du commodat de gardiennage avec Yvette AUBREE, en place depuis 1984 avec son mari Jean-Jacques DANGLARD. Appartement des gardiens dans la ferme du Domaine Saint-Antonin (parcelle 000/00/0086).
* **2018 (7 février)** : AnSo offre à Mathieu (et à elle-même) deux places pour *Le Barbier de Séville* de ROSSINI à l’Opéra Bastille (mise en scène Damiano MICHIELETTO, direction Riccardo FRIZZA). Version moderne et décalée, très différente de la captation Abbado/Ponnelle de 1972 qu’il chérit.
- **2018 (été)** : Arrivée des trottinettes en libre-service à Paris (Lime, Bird, DOTT). Mathieu prend un abonnement mensuel (~30 €) et les utilise pour emmener ou récupérer Ambre à l'école Saint-Honoré d'Eylau.
- **2018 (1 août)** : Naissance de **Luna**, chien sauvé d'un exploitant du Domaine Saint-Antonin (Jonathan RABINO, ancien chevrier, second maître de Luna). Mathieu la sauve de maltraitance en Juin 2024.
- **2018 (20 décembre)** : Rencontre de Mathieu avec Olivier ANDRE via la WDA. Début d'une collaboration et d'une amitié durable.
- **2019** : Retour de Jean-Michel FRIEDMANN ("Egnee") à Paris après un séjour prolongé chez un ami en Belgique. Il est en situation précaire.
- **2019 (mars)** : Première descente à ski d'Ambre aux 3 Vallées (Méribel). Premier contact avec la neige en montagne — elle est interloquée par la quantité de neige, Mathieu a les photos. Mise directement aux cours ESF Piou-Piou. Début d'une tradition annuelle père-fille.
- **2019 (14 avril)** : Sauvetage de la collection CPC-Hardware (matériel Amstrad de Gérard NICOLAS) par Mathieu et Olivier ANDRE pour la WDA.
- **2019 (juin)** : Signature du premier commodat moderne du Domaine Saint-Antonin : Christopher SAMSON (apiculture), validé officiellement le 28 mars 2020.
- **2019 (15 juillet)** : Visite de repérage de Fabien REMBLIER au Domaine Saint-Antonin, accompagné de sa femme Hind et de leur fils Noha, en vue du tournage de son futur film. À l'époque, le film s'intitulait encore *JEAN* et l'acteur principal pressenti était Patrick CHESNAIS. Le lieu convient à merveille à Fabien.
- **2019 (12 décembre)** : Commodat Saint-Antonin avec Jonathan RABINO pour la Chevrerie Saint-Antonin (élevage caprin laitier BIO et transformation fromagère).
- **2020** : Tournage du film *JEANNE* (moyen métrage) de Fabien REMBLIER au Domaine Saint-Antonin, du 18 au 25 novembre 2020, toutes les journées de très tôt à très tard (certaines prises de vues réalisées de nuit dans la forêt du Domaine). Le film s'appelait initialement *JEAN*, avec Patrick CHESNAIS dans le rôle principal ; mais CHESNAIS a annulé au dernier moment, atteint du Covid, forçant Fabien à modifier le personnage principal et à renommer le film : *Jean* est devenu *Jeanne*, avec Myriam BOYER dans le rôle titre. Mathieu y participe bénévolement comme photographe plateau, script adjoint, régisseur adjoint attaché au Domaine, et propriétaire du lieu. Jean-Michel FRIEDMANN ("Egnee") y obtient un petit rôle de figuration grâce à Mathieu (50€ TTC — dont il se plaint, estimant avoir mal été payé). Directrice de la photo & Décors : Hind R. BOUKLI (femme de Fabien, BOUKLI semblant être son nom de jeune fille). Mathieu héberge également Minh HOANG, ami de Fabien, concepteur de la Miniring, caméra qui a filmé *JEANNE* en 3D natif. Productions déléguées : Groupe d'AMAT et 3IND.
- **2020 (28 mars)** : Validation officielle du commodat avec Christopher SAMSON (apiculture, parcelle « La Pointe Verte »).
- **2020 (8 juillet)** : Mathieu héberge Jean-Michel FRIEDMANN ("Egnee") au Domaine Saint-Antonin (chambre Rose) après que celui-ci se soit retrouvé à la rue, mis à la porte de chez sa compagne du moment. Mathieu paie son déménagement les 7-8 juillet (800€) en transporteur privé. Egnee devient le "garde forestier" du Domaine.
- **2020 (18 octobre)** : Article dans La Provence sur le Domaine Saint-Antonin, histoire (acquis le 26 septembre 1636 par Annibal THUS, chanoine de Fréjus, auprès de Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier, Viguier de Marseille, légué à son frère cadet Sébastian THUS), bâtiments (bâtisse principale, pigeonnier carré de 1643, chapelle domestique XVIe siècle avec caveau, dépendances : bergerie, écuries, poulailler, clapier à lapins, soue à cochons), zone spéciale de conservation (ZSC) pour préservation habitats et espèces, hospitalité aux ruches de deux apiculteurs depuis 2017 pour sauvegarde abeilles, refuge animalier officiel ASPAS et LPO depuis 2019, WDA (collaborations avec CNAM, BNF, CNRS, Cité des Sciences depuis 2007 pour expertise patrimoine numérique, méthodes préserver/restaurer, pièces d'origine ou 3D, volume 480 m3 répartis sur 4 antennes nationales, projet regroupement sur Domaine), bonheur de vivre sur 100 hectares de forêts et champs, observation espèces animales, compatibilité technologie et nature.
- **2020 (30 octobre)** : Commodat Saint-Antonin avec Antoine CARPENTIER (apiculture, plantation mixte CRPF 1986).
- **2020 (8 novembre)** : Commodat Saint-Antonin avec Vincent CLUZEAUD (apiculture).
- **2020 (3-4 décembre)** : Mathieu paie à Egnee une formation de Garde Particulier à Marseille (400€) afin qu'il puisse devenir garde assermenté du Domaine.
- **2020 (11 décembre)** : Décès du chat Zuul à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris). Mathieu pense qu'il a été empoisonné au Domaine Saint-Antonin par la gardienne Yvette. Ses cendres sont dispersées autour de la Chapelle du Domaine Saint-Antonin ; l'urne est conservée dans le bureau du Domaine.
- **2021** : Fondation de Faune Sauvage Sud (FSS), association pour la protection de la faune dans les Bouches-du-Rhône, sur le domaine familial. Commodat Saint-Antonin initial avec FSS pour un centre de soins pour faune sauvage (projet finalement non réalisé suite au départ des membres du bureau avec les subventions). Commodat avec Guy ALBERT (trufficulture sur champs "Mathieu" et champs du Cabanon). Vague de commodats 2021 : Elisabeth CHAUVIN (arboriculture/verger pédagogique, oliveraie, maraîchage), Sophie CIGNA & Larbi CHERFAOUI (safranière), Richard CROTTA & Vincent COROLLER (truffière), Elodie LEROY (haras/élevage équin), M. et Mme MOUMNA (potagers & plantes médicinales), Tsering ONDERKA & Florent BOGDEL (pépinière), Aurélie PERILLAT (apiculture), Jonathan RABINO second contrat (fourrage/agriculture), Jason GIRAUDON & Yves (apiculture et truffière).
- **2021 (février)** : Jean-Michel FRIEDMANN ("Egnee") commence officiellement son activité de garde forestier au Domaine Saint-Antonin. Commodat Saint-Antonin signé rétroactivement le 14 mars 2022. Il occupe le bâtis dit « Cafoutch A » à l'entrée de la ferme (parcelle 000/0D/0086) et dispose également de la Chambre Rose dans l'habitation principale.
- **2021 (16 avril)** : Dîner chez Valérie SEZNEC, voisine du Domaine Saint-Antonin à Jouques, nourricière bénévole à l'AEP (Animaux en Péril). Ambre tombe amoureuse d'un tout petit chaton mâle roux et blanc non sevré (né le 10 mars 2021 à Peyrolles), confiné à Valérie. Ils s'endorment ensemble. Ambre le nomme Spotty (dit Spot).
- **2021 (19 avril)** : Spot rejoint la famille au Domaine Saint-Antonin, malgré l'opposition de Pierrette DAVET, présidente de l'AEP, qui voulait récupérer le chat. Mathieu s'y oppose fermement.
- **2022** : Nouveaux commodats : Kevin BARLES (vergers), Michael DANIELE (agriculture générale), Mathilde LEBRUN & Kris LEBISSONNAIS (apiculture), Djém SIARI & Kamel SADJI (safranière).
- **2022 (début)** : Achat au black (500 €) d'une **Yamaha 125** à Emmanuel et Élodie LEROY (anciens exploitants du Domaine, qui cambrioleraient ensuite les extérieurs ; Mathieu pense qu'ils étaient manouches). Destinée aux rondes d'Egnee sur le Domaine. Engin suspecté d'être volé à l'origine, gardé caché depuis le départ brutal d'Egnee (novembre 2023).
- **2022 (14 mars)** : Signature du commodat officiel de gardiennage avec Jean-Michel FRIEDMANN ("Egnee") comme garde forestier du Domaine Saint-Antonin, avec effet rétroactif à février 2021. Biens mis à disposition : bâtis dit « Cafoutch A » à l'entrée de la ferme (parcelle 000/0D/0086) + Chambre Rose dans l'habitation principale.
- **2022 (24 juin)** : Retour solitaire de Mathieu aux **hauts de Gigaro** (La Croix-Valmer), lieu des vacances estivales familiales pendant une dizaine d'années de son enfance/adolescence. Il retrouve le lotissement, l'appartement (n° 2708 sur la D93) et la plage privée Héraclée (aujourd'hui rebaptisée "La Cabane Méditerranée"). Il rapporte des photos pour les montrer à sa mère Anne, en fin de vie à Paris. Anne dit n'y être jamais allée de sa vie — probablement en raison d'effacements mémoriels causés par des micro-AVCs. Mathieu en est profondément attristé.
- **2022 (19 août)** : Premières images d'**Oscar** et **Tulipe**. Mathieu date de ce jour leur récupération auprès de Jonathan RABINO.
- **2022 (23 août)** : Découverte d'Elvira par Ambre sur le quai de la gare de Meyrargues (≈ 6 mois), lors d'un arrêt avant un train régional pour Marseille (halte hôtelière avec AnSo et Ambre depuis Saint-Antonin). Un employé la signale comme régulière depuis quelques mois. Ambre et elle sympathisent immédiatement. Mathieu promet de revenir.
- **2022 (25 août)** : Retour de Marseille — Elvira est toujours là. Elle court vers Ambre dès qu'elle l'appelle.
- **2022 (26 août)** : Cat-trapping à Meyrargues avec un ami. Mathieu et l'ami se font « défoncer les mains ». C'est Ambre qui attrape Elvira sans égratignure. Ramène à Saint-Antonin. **Pierrette DAVET** (AEP) proteste encore. Mathieu la renvoie dans ses buts.
- **2022 (28 août)** : Mathieu et Ambre sauvent **Bernard**, croisé cochon et sanglier, abandonné sur les terres d'**Élodie LEROY**, ancienne exploitante du haras du Domaine Saint-Antonin qui laissait ses animaux mourrir. Jonathan RABINO le lui avait donné pour être mangé. Quand Mathieu les a mis dehors, ils ont abandonné le porc.
- **2022 (02 septembre)** : Clinique HOLLANDERS (57 rue des Moines, 75017 Paris), 18h environ : diagnostic leucose féline (FeLV). Vétérinaire confirme ≈ 6 mois. Elvira vit dès lors séparée des autres chats rue de la Faisanderie.
- **2022** : Mathieu offre à Jean-Michel FRIEDMANN ("Egnee") un mobile OnePlus Nord (200€). N'ayant jamais eu ni compte bancaire ni RSA, Mathieu effectue toutes les démarches pour lui ouvrir un compte N26 et activer son RSA — Egnee commence à percevoir 550€ par mois grâce à lui.
- **2023-2026** : Escalade du conflit juridique sur Saint-Antonin. Expertises contradictoires (1,4 M€ vs 900 k€), assignations bancales, erreurs factuelles, pression financière. Mathieu gère seul, avec impact sur santé (pacemaker en 2025).
- **2023** : Commodat Saint-Antonin avec Simon MARTIN (agriculture) et reconduction du commodat avec l'Association Dernière Lune (Samuel BITTON & Benjamin PICANO - jeux de rôles grandeur nature sur anciennes vignes Ouest).
- **2023** : Descente du **Peugeot Ludix Trend** à Saint-Antonin en camion (en même temps que du matériel WDA), suite à la mise en place des places scooters payantes à Paris par Anne HIDALGO.
- **2023 (1er mars)** : Lors d'un séjour à Méribel Mottaret, Olivier ANDRE rejoint AnSo, Ambre et Mathieu pour une session de ski, symbole d'une amitié consolidée.
- **2023 (3 février)** : Décès en son domicile (75116) d'Anne CHARREYRE, née MONTJOL, à l'age de 78 ans.
- **2023 (8 février, ~9h)** : Enterrement d'Anne CHARREYRE. Aucune messe n'a été célébrée : bien qu'Anne fût baptisée, elle n'était pas croyante et s'en moquait totalement — elle l'avait toujours dit clairement. Le **6 février 2023**, soit 3 jours après le décès d'Anne et 2 jours avant l'enterrement, la Ville de Paris a délivré à Mathieu une **attestation de droits** le reconnaissant ayant droit de la **concession perpétuelle n° BAT 00230 PP 1890** du **cimetière des Batignolles** (Paris 17e), en qualité de **petit-enfant de Geneviève, Marthe, Eugénie CHRISTOPHE** épouse CHARREYRE — concession accordée le 23 novembre 1890 à son ancêtre **Eugène, Louis, Auguste AUDIER**. Mathieu a choisi d'y inhumer Anne **aux côtés de son père Henri** (où reposent aussi **Jean CHARREYRE** et **Geneviève CHRISTOPHE**), récupérant ainsi la titularité de la concession. Anne CHARREYRE née MONTJOL a été inhumée dans cette concession le **8 février 2023** — soit après la rédaction de la liste officielle des défunts (établie le 8 février 2023 avant la cérémonie), qui ne l'inclut donc pas encore. Cérémonie volontairement intime — Mathieu n'a prévenu presque personne, sa mère n'aimant guère les mondanités, lui non plus. Étaient présents : AnSo, Ambre, Jean SALOMON (dit "Jeannot", ancien ami de fac de ses parents, père d'Eva SALOMON), Fabien REMBLIER et Hind (prévenus par AnSo, ils ont tenu à venir — Mathieu a été très touché et surpris agréablement de les voir à l'arrivée du cercueil), et, non invitée, Élisabeth PAULY (grande soeur d'Henri, tante de Mathieu) — prévenue à son insu par Jean SALOMON, qui avait cru bien faire. Sept personnes en tout. Élisabeth PAULY n'a pas cessé de critiquer Mathieu tout au long de la cérémonie. Mathieu a failli la renvoyer. Elle s'attendait visiblement à un discours lors de la mise en terre ; Mathieu s'est contenté d'un recueillement silencieux d'une minute. Depuis cet enterrement, Mathieu a définitivement coupé les liens avec elle.
- **2023 (09/03)** : Achat de l'**INMOTION S1** neuve (1 500 €) chez GYROROUE SHOP, 101 boulevard Voltaire. Premier trajet le soir même : récupération d'Ambre en surprise à 17h45 à Saint-Honoré d'Eylau — elle a adoré.
- **2023 (2 avril)** : Référendum parisien : 89 % des Parisiens votent pour l'interdiction des trottinettes en libre-service (7,5 % de participation).
- **2023 (29 avril)** : Décès de Kali (fille de Sabbath et Zuul, née le 05/01/2012) à la rue de la Faisanderie, en l'absence de Mathieu et AnSo (voyage de 2 jours). Chatte très douce et réservée. Cendres dispersées autour de la Chapelle du Domaine Saint-Antonin ; urne conservée dans le bureau du Domaine.
- **2023 (25 juin)** : Concert **Hollywood Vampires** au **Zénith de Paris**, 19h00, fosse debout. Place achetée 85 €. Seul le billet de Mathieu est retrouvé ; celui d'AnSo est introuvable. Ticket de Mathieu conservé précieusement à Saint-Antonin.
- **2023 (1er septembre)** : Fin définitive des trottinettes Lime, DOTT et Tier en libre-service à Paris.
- **2023 (16 septembre)** : Concert **The Hives** à l'**Olympia** (Paris 9e), 20h00, tournée *The Death of Randy FITZSIMMONS - European Tour 2023*. Billets e-tickets pour Mathieu et AnSo, achetés 41,80 € la place. Ticket en sa possession, conservé précieusement à Saint-Antonin.
- **2023 (25 septembre)** : Retour en urgence du Domaine Saint-Antonin car le chat Belzébuth ("Belze") n'allait plus du tout et avait perdu la vue.
- **2023 (30 septembre)** : Décès de Belzébuth ("Belze") à 19h45, devant la cheminée du salon de la rue de la Faisanderie, en présence de Mathieu, AnSo et Ambre. Mort très douloureuse. Mathieu pense à un empoisonnement. Cendres dispersées autour de la Chapelle du Domaine Saint-Antonin ; urne conservée dans le bureau du Domaine.
- **2023 (24 novembre)** : Départ brutal de Jean-Michel FRIEDMANN ("Egnee") du Domaine Saint-Antonin. Alors que Mathieu est à Paris, les caméras du Domaine montrent à 11h l'arrivée d'une camionnette conduite par le frère d'Egnee, Aurélien ("Aurel"), avec lequel Egnee était pourtant brouillé depuis des années. Ils chargent toutes les affaires et partent sans prévenir. Lorsque Mathieu l'appelle, Egnee lui rétorque qu'il l'a "trop pris pour un con". Il laisse le Domaine sans surveillance, emporte environ 5.000€ de matériel électrique (perceuses, scies, etc.) et une ardoise EDF de 600€ (il consommait énormément d'électricité ; Mathieu lui demandait 200€/mois de remboursement EDF, qu'il avait finalement refusé de payer). Depuis, Egnee appelle Mathieu "Le Connard" auprès de leurs contacts communs. Mathieu ne l'a plus jamais revu.
- **2024** : Adoption définitive de Luna après la tragédie : Jonathan RABINO, drogué et bourré après une fête de la Musique borderline, tue accidentellement sa compagne Julie ALLEGRO (mère de leur fils Noah) dans la nuit du 21/06/2024 au 22/06/2024. Leur camionnette s'encastre dans un arbre près du Domaine en rentrant de Vauvenargues (sur la D11). Julie meurt sur le coup ; il faut 5 heures aux pompiers pour la sortir. Jonathan emprisonné pour homicide involontaire (3 ans normalement). Fin du commodat avec la Chevrerie Saint-Antonin. Départ d'Yvette AUBREE, gardienne du Domaine Saint-Antonin depuis 1984, placée en maison de retraite.
- **2024 (15 mai)** : Concert **Tenacious D** à l'**Accor Arena** (Paris 12e), e-ticket offert par AnSo pour Noël 2023. Place **fosse OR VIP**, 62 € + 93,50 €. Ticket conservé précieusement à Saint-Antonin.
- **2025** : Nouveaux commodats : Elian LUCAS (apiculture), Isabelle MASSE (Ranch du Concors / élevage équin), Samuel BITTON & Benjamin PICANO/Association Dernière Lune (reconduction pour jeux de rôles), Peggy FALANTIN (ferme pédagogique), Mathieu CHARREYRE/Terres Saint-Antonin (agriculture raisonnée).
- **2025 (janvier)** : Première prise de sang de sa vie, bilan sanguin complet prescrit par Dr COHEN Carole (laboratoire LBM Victor Hugo, Paris 16e), prélèvement le 21/01/25 à 11h45, résultats dans les normes (numération globulaire : hématies 5,28 Tera/L, hémoglobine 14,1 g/dL, leucocytes 6,55 Giga/L, plaquettes 295 Giga/L ; cholestérol total 4,30 mmol/L, LDL 2,82 mmol/L, HDL 1,17 mmol/L ; PSA total 1,13 ug/L ; TSH 1,718 mUI/L ; vitamine D 45,5 pg/ml ; etc.).
- **2025 (11 janvier)** : Spectacle de **Capucine** au **Trianon** (Paris 18), première partie **Eric ANTOINE** pour le spectacle "Le Cas Pucine : Main mise". Mathieu avait offert les places à AnSo et Ambre pour l'anniversaire de cette dernière (07/06/2024, 9 ans). Billets à 24 € chacun ; dans l'orchestre à droite, au fond, mal placés, poteau en plein milieu, déception. Ambre s'en accommodait. Après la première partie, Eric ANTOINE, en se baladant dans les rangées, a repéré Ambre et a demandé qu'ils soient installés tous les 3 gracieusement au premier rang devant la scène. Mathieu a pris des tonnes de photos discrètement avec ses lunettes Meta, main droite posée sur le déclencheur. Capucine cherchait ('àeme min. du Spectacle) du monde pour monter sur scène ; elle a cru qu'il faisait un signe et a lancé publiquement via sa marionette Eliott « alors... lui... non, pas le chauve là... ». Mathieu a été un peu vexé. Ambre a adoré le spectacle. Après la première partie d'Eric ANTOINE, Mathieu est parti acheter l'une des dernieres marionnettes d'Eliott au stand devant la salle. Ambre l'a gardée tout le temps depuis. Mathieu a appris qu'Eric ANTOINE voulait les placer devant parce qu'il y avait captation du spectacle pour Téva (diffusé le 07 juin 2025 - ENORME coiincidence puisque le 07/06 est la date de naissance d'Ambre et en 2025 elle fétait ses 10 ans) ce soir-la et qu'il ne voulait pas de siège vide. En bon professionnel, il a vu qu'Ambre était mignonne et a voulu qu'elle soit devant. Cette petite a toujours eu un bol de taré. Mathieu à résussit à obtenir une copie de la diffusion en torrent.
- **2025 (juillet)** : Pose d'un pacemaker suite aux tensions du conflit (arythmie cardiaque - Stress + tension élevée depuis la naissance). Année charnière de résilience.
- **2025 (19 juillet)** : Concert **Iron Maiden** à la **Paris La Défense Arena** (Nanterre), 20h00. Deux billets gradins obtenus gratuitement grâce à Nicolas pour la tournée *Run for Your Lives World Tour* : Mathieu et Ambre. Initialement, les billets étaient en fosse, mais sur place, 2 billets gradins Prestige (Entree 34, porte 109 rang 11, places 4 et 5.) invités grâce au Professeur **Nicolas MANSENCAL** (revu sur place aussi) en plus de ceux en fosse achetés par Mathieu. Billets conservés précieusement à Saint-Antonin. Ce concert a une valeur particulière : il s'agit du premier grand concert de heavy metal vécu en duo père-fille, Mathieu à offert à Ambre un T-shirt du groupe avant le concert puis une casquette à la sortie du concert. Ambre découvre ainsi la scène mythique d'Iron Maiden. L'obtention des billets a été motivée par la volonté de transmettre la passion musicale et l'expérience du live à Ambre. Malgré les contraintes médicales (pose du pacemaker en juillet 2025), Mathieu a tenu à maintenir ce projet, symbole de résilience et de transmission. Ambre a été impressionnée par la scénographie, les effets pyrotechniques et l'énergie du groupe. Les billets témoignent de ce moment fondateur dans leur relation père-fille. Le son était moyen (salle trop grande), mais la scénographie reste gravée. Mathieu avait acheté pour le concert des strapontins pliants pour permettre à Ambre de voir dans la fosse. Ils ont été confisqués (puis rendus à la fin) à l'entrée du concert par la sécurité. Ambre et Mathieu ont squattés finalement des places en gradins plus proches que celle obtenus grace a Nicolas.
- **2025 (22 juillet)** : Décès d'**Ozzy OSBOURNE**, légende du heavy metal, chanteur emblématique de Black Sabbath et Prince des Ténèbres, à l'âge de 76 ans, à Jordans (Buckinghamshire, Angleterre, Royaume-Uni), des suites de la maladie de Parkinson dont il souffrait depuis 2020. Il meurt chez lui "entouré par sa famille". Inhumé le 31 juillet dans le terrain de son manoir "Welder House". Son dernier concert mythique, "Back to the Beginning" à Birmingham, avait eu lieu seulement 17 jours plus tôt, le 5 juillet 2025, avec Black Sabbath en formation initiale et des têtes d'affiche comme Metallica, Guns N' Roses, Slayer, Tool. Pour Mathieu, cette disparition marque la fin d'une époque. Ozzy était un monstre sacré du rock, dont la mort serait presque un soulagement tant il avait souffert et enduré (maladies, addictions). Contrairement à Kurt COBAIN ou Oliver TREE dont les morts inattendues ont bouleversé Mathieu, celle d'Ozzy est plus acceptée : une longue vie remplie de musique (1948-2025), un héritage colossal, et une mort entouré des siens après un ultime concert légendaire. Le Parrain du Metal s'en va dignement. Mathieu conserve tous ses albums vinyl, ses DVD de concerts. Respect éternel.
- **2025 (octobre)** : **Terres Saint-Antonin** est officialisée comme structure agricole dédiée au Domaine Saint-Antonin, reconnue par la Préfecture des Bouches-du-Rhône pour 88 hectares 37 ares. Site internet : https://terres.saint-antonin.net.
- **2025 (novembre 01)** : **Terres Saint-Antonin** obtient son enregistrement INSEE sous le SIRET 519 384 226 00030.
- **2025 (11 novembre)** : Concert **Marilyn Manson** au **Zénith de Paris**, 20h00. e-ticket en gradins, porte E rang 37 siège 78. 2 billets (Mathieu et AnSo). 77 euros la place.
- **2026 (janvier)** : Continuation des luttes, finalisation du site de sa défunte grande Tante **Suzanne CHRISTOPHE**, aquarelliste ancestrale - https://suzannechristophe.fr .
- **2026 (14 janvier)** : Création du dossier **r3M3M83r** sur l'ordinateur de Mathieu. Trace la plus ancienne du projet.
- **2026 (janvier, fin)** : Stérilisation complète d'**Elvira** (utérus inflamé, tout retiré). Elle se porte depuis comme un charme et a pris le double de poids.
- **2026 (09 février)** : Assignation au tribunal d'Aix en Provence pour l'indivision **VILLIERS**/CHARREYRE. Reporté car oubli de convocation d'une des indivisaires (Ambre).
- **2026 (13 mars, vendredi)** : Consultation d'urgence à 13h pour la chatte **Morticia** aux Vétos Parisiens (145 rue de la Pompe, 75116 Paris) : grosse tumeur extérieure.
- **2026 (16 mars, lundi)** : Opération de **Morticia** pour un cancer des seins (ablation totale) aux Vétos Parisiens. Elle est sous traitement.
- **2026 (27 mars)** : Décès de la chatte **Sabbath** à 11h45 à la clinique Les Vétos Parisiens (145 rue de la Pompe, 75116 Paris), d'une insuffisance rénale. Elle était hospitalisée depuis le samedi 21 mars 2026.
- **2026 (10 mai, 19 h 03)** : Premier commit de **r3M3M83r**, racine du dépôt https://github.com/Matevoun/r3M3M83r. Le message dit « Fix gitignore to track instructions.md ». Le dépôt GitHub est créé le même soir, à 19 h 18. Le dossier local datait déjà du 14 janvier.
- **2026 (14 juin)** : Décès d'**Oliver TREE**, musicien et artiste visuel américain, dans un accident d'hélicoptère à Rio de Janeiro (Brésil). Deux hélicoptères sont entrés en collision en plein vol, tuant six personnes dont Oliver. Il avait 32 ans, en plein sommet de sa carrière. Mathieu, qui avait découvert Oliver TREE grâce aux featuring avec le groupe russe Little Big (qu'il adore) puis via sa chaîne YouTube, est profondément touché par cette disparition brutale et absurde. Oliver TREE était pour lui un génie créatif multifacettes (musique, réalisation, humour absurde, univers soigné et précis). Cette mort l'a marqué bizarrement fort — contrairement à d'autres décès de célébrités qui le laissent indifférent (comme **Ozzy OSBOURNE**, dont il serait presque soulagé pour lui). La disparition d'Oliver lui renvoie l'urgence de finir les choses, de ne pas remettre au lendemain : ce type était tellement speed, faisait tellement de trucs, et meurt comme ça, en plein élan. Un goût d'inachevé, comme Kurt COBAIN à 27 ans. Ce n'est pas tant l'homme en question (qu'il imagine comme un "affreux sale gosse connard") qui lui manque, mais ce qu'il pouvait encore apporter au monde. Cette mort l'a envoyé dans une réflexion profonde sur l'impermanence et la nécessité d'agir maintenant. Peut-être que, comme pour Kurt, cette disparition obligatoire fera émerger des choses qui n'auraient pas vu le jour sinon — mais ça fait chier quand même. Mathieu a écouté Oliver TREE en boucle les 14 et 15 juin 2026 pour marquer le coup.
- **2026 (19 juin)** : Le vétérinaire a diagnostiqué chez **Morticia** une très importante tumeur située contre le foie. L'intervention chirurgicale étant impossible, son état est considéré comme terminal et le temps qu'il lui reste est estimé à seulement quelques jours.
- **2026 (28 juin)** : Décès d'**Edith PAULY** (née le 30/03/1962), journaliste pigiste, fille d'Élisabeth PAULY et cousine de Mathieu CHARREYRE. Mathieu est tenu informé par son cousin Philippe (le dernier des PAULY avec qui Mathieu garde encore contact) le jour même vers 08h30. Malgré le froid familial et la trahison passée (tentative de monter Anne contre Mathieu avant son décès en 2023), cela touche Mathieu. Il garde un souvenir attendri d'elle de quand il était enfant : Il l'aimait bien quand il était gamin et elle fut même son premier crush physique — Il appréciait particulièrement sa coupe de cheveux. Il s'agit de la seconde des PAULY que Mathieu a connue (après leur père Dominique PAULY, décédé en 2015) à décéder. Cousine paternelle de Mathieu CHARREYRE. Fille d'Elisabeth CHARREYRE et Dominique PAULY.
- **2026 (04 juillet)** : Messe à **Saint-Eustache** à 10h30 pour Edith PAULY, suivie de sa crémation au **Père-Lachaise**. Mathieu n'y est volontairement pas allé.
- **2026 (07 juillet)** : Mail de Maitre **Emilie DAUTZENBERG** (nouvelle avocate du Domaine Saint-Antonin en gestion du dossier de sortie d'indivision des cousins VILLIERS, à Aix-en-Provence) informant Mathieu CHARREYRE de la réception d'une injonction du Tribunal Judiciaire d'Aix-en-Provence (RG 24/03953). La minute, datée du 11 mai 2026 (reçue avec retard), est signée par Sophie LEYDIER, Première Vice-Présidente, Juge de la Mise en Etat. Elle enjoint Mathieu CHARREYRE (défendeur, représenté par Me DAUTZENBERG) de conclure avant le **15 septembre 2026**. L'affaire est renvoyée au **lundi 09 novembre 2026** (Chambre Générale A). Demandeurs : Charlotte Rozanne Fanette Marie VILLIERS et Antoine Christian Maxence Marie VILLIERS (représentés par Me Philippe KLEIN de la SCP RIBON-KLEIN). Cela s'inscrit dans le conflit d'indivision persistant sur le Domaine Saint-Antonin.
- **2026 (23 juillet)** : Décès de la chatte **Morticia** aux alentours de 10h45 à Saint-Antonin, des suites de son cancer. Elle n'a vraisemblablement plus réussi à respirer. Enterrement prévu autour de la Chapelle du Domaine Saint-Antonin.
- **2026 (24 juillet)** : Enterrement de **Morticia** avec AnSo, Esther MERCIER et Ambre, derrière la Chapelle, dans le "parc Emile" du Domaine Saint-Antonin. Premier chat de la ménagerie à être enterré et non incinéré.
- **2026 (23 août)** — Après-midi : Mathieu commence le développement de **PixelGod**, un god game isométrique de type Populous destiné à Android, en Godot Engine.
- **2026 (14-15 septembre)** : Décès subit de **Catherine RINGER** (des **Rita Mitsouko**), emportée par un cancer foudroyant dans la nuit du 14 septembre 2026.
- **2026 (22 septembre)** : À 16h54, Florence VIEUVILLE (tante maternelle de Mathieu CHARREYRE, née MONTJOL) lui envoie un texto dans lequel elle explique qu’elle précise que le refus de la maison de ses ancêtres l’a profondément dévastée, mais qu’elle l’a fait pour permettre à Mathieu et aux siens de conserver le Domaine sans droits de succession trop lourds. Elle ajoute que, lorsqu’elle souffre, elle coupe net et n’en parle plus pour ne plus en souffrir. Elle déclare que son seul retour à Saint-Antonin sera sous forme de cendres jetées autour de la chapelle. Elle termine en affirmant faire confiance à Mathieu et l’aimer beaucoup.
- **2026 (27 septembre)** : Tournage d’un court métrage d’Hind R. BOUKLI, femme de Fabien REMBLIER (rôle de Mathieu : Un « bug dandy » récurrent vu par un ado trop addict aux jeux vidéo). Lieu : Villa de la Faisanderie (75116). Première prise à 19h44, dernière (prise son) à 20h20. Montage en cours, durée prévue ~10 min, pas encore de titre.
- **2026 (12 octobre)** : Premier contact avec **Émy CASTEL**, présidente d'**Échos d'Âmes**, via un groupe Facebook anti-chasse. Les échanges passent sur WhatsApp. Le détail est dans la fiche Échos d'âmes, section Domaine.
- **2026 (21 octobre)** : Mathieu commence le développement de **Les Fioles d'Ambre**, un jeu de tri de mélasses dans des fioles, pour faire plaisir à Ambre qui aime beaucoup ce genre de jeux. Jouable dans le navigateur, sans publicité ni paiement.
- **2026 (8 novembre)** : Google publie le jeu **Les Fioles d'Ambre** sur le Play Store, version 0.21, compte de l'Association WDA. https://play.google.com/store/apps/details?id=org.wda.fioles
- **2026 (8 novembre)** : Annonce, par **Stupeflip**, de la mort de **Jean-Paul MICHEL**, alias **MC Salò**. Ni la date exacte, ni l'âge, ni la cause n'ont été donnés. Le message tient dans la formule « sans tambours ni trompettes », que Mathieu attribue à King Ju. Mathieu n'est pas rap, mais Stupeflip l'a souvent touché : Il trouve le mouvement original et percutant. Il espère que le groupe continue. Cette disparition continue de lui foutre un coup au moral.
- **2026 (16 novembre)** : Consultation d'**Ankou** aux Vétos Parisiens. Très maigre depuis plusieurs semaines, elle marche mal du train arrière.
- **2026 (20 novembre)** : Mathieu donne finalement les chèvres d'Ambre, **Oscar** et **Tulipe**, au berger de Rians, **Jean-Guy GRAC** qu'il connait bien, suite aux détachage des chèvres répétés par les chasseurs de Jouques. Mathieu reçoit même des plaintes et amendes de la Gendarmerie de Peyrolles.
- **2026 (21 novembre)** : Le jeu **Les Fioles d'Ambre** est aussi jouable sur itch.io. https://wdassos.itch.io/les-fioles-dambre
- **2026 (26 novembre, 16 h)** : Urgence pour **Ankou** aux Vétos Parisiens. Température en dessous de 32 °C. Mise sous chauffeuse, avec un cathéter.
- **2026 (27 novembre, 6 h)** : Décès d'**Ankou** aux Vétos Parisiens (145 rue de la Pompe, 75116). La clinique prévient Mathieu dans la matinée.
- **2026 (27 novembre, 22 h 07)** : **Bernard** est enlevé du Domaine par **Pierrette DAVET**, présidente de l'Association Animaux en Péril (AEP Jouques). Elle passe par le chemin de la colline avec l'appui de Peggy FALANTIN pour ne pas être vue. Plainte en cours.
- **2026 (28 novembre)** : Marathon **Retour vers le Futur** au Club de l'Étoile (14 rue Troyon, 75017), salle 1, de 14 h à 23 h, en VOST. Trois invitations via le Discord de MO5.com, coupons à 0 euro. AnSo ne vient pas. Mathieu y va avec Ambre. Elle n'avait jamais vu le troisième. Elle le dit maintenant son préféré. Elle finit 4e sur 51. Seuls les trois premiers gagnaient un goodie. Elle est déçue.
- **2026 (13 décembre)** : Mathieu confie à l'IA personnelle *Muse* l'identité de *Rebecca STAINFLOR* : L'assistant prend son pseudonyme, un avatar généré d'après ses visuels de référence, et sa personnalité (femme née en 1982, membre de la *WDA* (Chargée de Presse & Partenariats depuis le 15 juin 2005), « Déesse Grecque chez Univers » sur LinkedIn). Mathieu demande à Rebecca (Muse) de lui fournir, à chaque jalon important de sa vie, un bloc prêt à ajouter dans ce projet *r3M3M83r* avec l'endroit précis où le placer.

Cette chronologie révèle un homme dont la vie est rythmée par des jalons visionnaires (WDA en 1988) et des épreuves familiales (conflit depuis 2009), alternant création et résistance.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 3. Expériences Personnelles : Famille, Patrimoine et Vie Quotidienne

### Famille et Tribu
Mathieu est le père d'Ambre (née le 07/06/2015), une fille qu'il élève avec présence et conscience. Il est très impliqué, admiratif de ses compétences (elle le "bat" parfois sur la Switch), et inquiet pour son avenir, souhaitant lui transmettre un héritage sain malgré les conflits. Mathieu et sa fille Ambre ont inventé le concept de 'mouton de poussière', une créature inspirée des boules de poussière sous un lit, avec une apparence mignonne et possiblement des petits yeux, un noeud au-dessus de la tête et des pattes de mouton. Mathieu explore l'idée de leur taille et de leur présence dans un appartement. Sa compagne, Anne-Sophie LESAGE-MÜNCH (AnSo, née 1982 à Liège, Belgique), est journaliste pour Connaissance des Arts. Leur couple est complice, intellectuel et culturel, partageant une vie entre Paris et Provence.

#### Ambre CHARREYRE-LESAGE
**Fille** : Ambre Alfreda Anne CHARREYRE-LESAGE est née le 07/06/2015 à l'Hopital de la Pitié-Salpêtrière à Paris 13ème.
Le 11/11/2026, elle est mesurée par Mathieu a 152,2 cm.

#### Origines et Parents
##### le Dr Henri CHARREYRE : Père
**Père** : Henri Jean Louis CHARREYRE (né 25/10/1944 à Paris 6e ; marié le 24/06/1969 à la mairie de Versailles — contrat notarial le 16/06/1969, Maître LECOMTE, Carrouges), **gynécologue-obstétricien**, docteur en médecine. Praticien très respecté et renommé, tant de ses confrères que de sa patientèle. Six mois après son décès, Mathieu a encore reçu des appels de patientes qui cherchaient à avoir de ses nouvelles et ont éclaté en sanglots en apprenant sa mort : *"C'est grâce à lui que mon fils / ma fille est en vie aujourd'hui."* Parmi les personnalités nées de ses mains ou issues de sa clientèle : **Caroline d'AMAT** (épouse de **Charles-César d'AMAT**, business angel ami de Mathieu) et **Alexandre TAITTINGER** (né sous ses soins, ami très proche de Jean-Baptiste ASLANIAN). Son cabinet était au **145 rue de Longchamp, 75116 Paris** — un studio de **23,15 m²** (lots n°36 et n°38), acheté le **19 juin 1987** pour **175 000 Francs** auprès de Jean-Pierre Alain BURDIN, vendu par Mathieu le **2 février 2024** pour **230 000 € FAI** afin de financer l'impôt fiscal dû au décès de sa mère. Henri n'a connu Ambre que durant **deux ans** (Ambre est née en juin 2015, Henri est décédé en mai 2017) mais il était **extrêmement fier** d'elle et en parlait à tout le monde : il la surnommait **"Kiwi"** et se présentait partout comme le grand-père de Kiwi. De son côté, il souhaitait qu'Ambre l'appelle **"Titus"** — pour une raison que Mathieu ignore encore, mais qu'il respecte.
**Passion pour la Bande Dessinée et expertise tintinophile**
Le Docteur Henri Jean Louis CHARREYRE était un **tintinophile** passionné et érudit, que l’on peut qualifier sans exagération de spécialiste. Il connaissait par coeur l’oeuvre d’Hergé, notamment le nombre exact de marches du château de Moulinsart selon les différentes périodes (ce nombre ayant évolué au fil des tomes), l’ensemble des histoires parallèles, les biographies détaillées de tous les personnages, ainsi que les moindres variantes entre les éditions.
Il possédait plusieurs versions de chaque tome de la série, dans différents formats. Il conservait également la quasi-totalité des journaux, revues et articles évoquant Tintin ou Hergé. Il disait avec une grande fierté :
« *Il y a tout dans Tintin !* »
Il a par ailleurs rédigé la préface d’un ouvrage consacré à l’univers de Tintin.
Cette passion s’étendait à d’autres grandes séries de la bande dessinée franco-belge, qu’il affectionnait tout particulièrement : Blake et Mortimer, Lefranc, Alix, Quick et Flupke, et bien d’autres ...
(Note : l’ensemble de ces albums a été intégralement conservé par Mathieu CHARREYRE au Domaine Saint-Antonin (Voir paragraphe sur la "Chambre 3".)
**Visite des bureaux de Club-Internet (vers 1998)**
Un jour, aux alentours de 1998, après le déménagement de Club-Internet à La Villette mais avant que Mathieu ne dispose de son propre bureau, Henri est venu visiter les locaux. Mathieu était particulièrement fier et lui a fait faire le tour complet du bâtiment. Henri fut profondément abasourdi par cette effervescence globale qu’il ne comprenait pas. Mathieu se souvient encore de lui, assis derrière le poste de travail Hotline de Mathieu, observant avec stupéfaction l’agitation permanente autour de lui. Il demanda à Mathieu, avec une sincère perplexité :
« *Mais comment vous gagnez de l’argent ici ?* »
Il posa exactement la même question au responsable de Mathieu (**Sebastien ANDRIVET** à l'époque, service Hotline), qui éclata de rire.
Cette anecdote illustre parfaitement le fossé générationnel et culturel qui existait entre son monde médical traditionnel et le nouvel univers numérique dans lequel Mathieu évoluait.
**Relation père-fils** : Mathieu avait plus d'atomes crochus avec Henri qu'avec sa mère Anne, qu'il décrit comme très froide. La **dernière conversation** entre Mathieu et Henri a eu lieu 1 ou 2 jours avant le décès (Mai 2017) : Mathieu était au Domaine Saint-Antonin, Henri à l'hôpital à Paris. Le sujet était la gestion du Domaine et les différends familiaux. La conversation a viré à la dispute et Mathieu a raccroché en gueulant. Il ne savait pas que c'était la dernière fois qu'il entendait son père. Il porte profondemment cette culpabilité depuis.

##### Le Dr Anne CHARREYRE, née MONTJOL : Mère
**Mère** : Anne Nicole MONTJOL (née 06/11/1944 à Aix-en-Provence, Bouches-du-Rhône ; mariée le 24/06/1969 à la mairie de Versailles), docteur en médecine. Ses neveux et nièces VILLIERS (enfants de sa soeur Dominique MONTJOL) l'ont longtemps surnommée **"Tantanne"** — contraction affectueuse de *tante Anne*. Mathieu garde un souvenir acide de ce surnom, associé à ses "petits cons de cousins VILLIERS". Parents domiciliés à Saint Marcel par Vernon (Eure) au moment de la naissance. Lignée familiale marquée par la médecine et la pharmacie. La mère de Mathieu, le Docteur Anne CHARREYRE, née en 1944 et décédée en 2023, a eu son portrait réalisé enfant par le sculpteur Raymond SERVIAN. Cette sculpture est un exemplaire unique représentant sa mère enfant, qui avait environ 8 ans au moment de sa réalisation. Bien que Mathieu ne soit pas certain du matériau exact, il pense qu'il pourrait s'agir de plâtre. La sculpture mesure environ 37 cm de haut par 32 cm de large et est accrochée au-dessus de la porte d'entrée de son ancien bureau rue de la Faisanderie. Mathieu ne souhaite pas bien sûr la vendre.
Anne avait bien le permis de conduire, mais ne conduisait quasiment rien ni jamais : Henri lui avait offert à une certaine époque une **Mini** Austin verte (intérieur bois), qu'elle a dû faire tourner une dizaine de kilomètres au total avant de décrocher définitivement. La Mini a ensuite été utilisée non-stop par Henri pour ses dépalcement pro. rapides dans la capitale.

##### Amis de fac de médecine d'Henri CHARREYRE et Anne CHARREYRE
Henri CHARREYRE et Anne CHARREYRE ont conservé, tout au long de leur vie, un cercle d'amis de fac de médecine avec lesquels ils étaient restés proches. Tous sont devenus médecins. Mathieu a d'ailleurs retrouvé une vidéo tournée à La Clusaz en l'hiver 1966 entre potes. Tous ses potes de la fac de médecine y étaient. La vidéo a été numérisée par NOTORIOUS PRODUCTION en Mars 2023 et publiée sur la chaîne YouTube du Domaine Saint-Antonin.

- Les **FLORAND** :
  Les deux familles se croisaient régulièrement, notamment l'été (les FLORAND louaient à Cavalaire, les CHARREYRE étaient dans les hauts de Gigaro à La Croix-Valmer). Leur fille Virginie (dite « Vivi ») était amie d'enfance de Mathieu car ils avaient le même âge. Ils vivaient dans le XVIème arrondissements aussi.
  - **Olivier FLORAND** Médecin généraliste. Petit homme rondouillard, brun, toujours en costard, à la voix un peu soufflée. Dans le souvenir de Mathieu, il apparaissait assez soumis à sa femme. Il venait souvent le week-end picoler et papoter dans le salon des parents CHARREYRE, régulièrement accompagné de sa fille Virginie.
  Olivier semblait plus proche d’Henri CHARREYRE que d’Anne MONTJOL. À l’enterrement d’Henri à Saint-Honoré-d’Eylau, Mathieu l’a vu pleurer. En revanche, lorsque Mathieu l’a contacté vers la fin de la vie d’Anne pour lui demander des conseils, Olivier a montré un net désintérêt et lui a, en substance, raccroché au nez en lui disant de se débrouiller. Mathieu en a été très déçu du personnage.
  - **Élisabeth FLORAND**, ancienne coiffeuse, blonde aux cheveux tirés en arrière en queue de cheval, était perçue par Mathieu comme assez vulgaire, peu cultivée, sans second degré ni humour, et très attachée à l’argent. Elle parlait fort, vivait clairement au-dessus des moyens du couple et exigeait d’Olivier qu’il lui achète toujours ce qu’il y avait de plus cher. Mathieu a le souvenir qu’elle traitait leur femme de ménage comme une esclave. Impression de Mathieu (jamais confirmée par quiconque) : Elle aurait « accroché » Olivier, gars malléable et promis à une carrière correcte, dans un salon de coiffure.
  **Leurs enfants** (par ordre d’âge décroissant) :
  - **Isabelle FLORAND** (dite **« Isa »**)
    La plus âgée (environ 8 ans de plus que Mathieu et Virginie). Grande, un peu ronde, souriante, brune. Chouchou de la famille. Mathieu croit se souvenir qu’elle faisait également médecine. Son nom revenait souvent dans les conversations lors des dîners. La fierté de la famille FLORAND. Mathieu croit se souvenir qu'Henri CHARREYRE pensait qu'elle allait arreter la fac. de medecine car n'avait pas le niveau.
    Isabelle s'appelle maintenant **Isabelle FLORAND MAIER** et est Docteur en médecine générale.
  - **Vanessa FLORAND** (dite **« Vaness »**)
    Environ 4-5 ans de plus que Mathieu et Virginie. Taille moyenne, brune aux cheveux courts avec lunettes, toujours triste. Visiblement détestée par sa mère Élisabeth FLORAND, qui lui parlait sur un ton violent et méchant. Elle n’avait pas de chambre à elle (elle dormait avec Isabelle) et dînait toujours à part dans la cuisine, isolée du cercle familial. Les autres enfants s’en occupaient un peu ; Olivier restait prudent de peur des représailles de Bibiche. Mathieu n’a jamais vu une fille aussi maltraitée par sa propre mère. Il a cru comprendre, plus tard, qu’elle s’était suicidée. Après l’enterrement d’Henri, Mathieu a demandé des nouvelles de Vanessa à Virginie par texto : Aucune réponse.
  - **Virginie FLORAND** (dite **« Vivi »**)
    À peu près du même âge que Mathieu. La plus belle et la plus fine des soeurs : Châtain, cheveux longs, souriante, mignonne, souvent en petites robes longues blanches avec des noeuds dans les cheveux. Pupille d’Olivier. Mathieu l'attendait avec impatience les dimanches après-midi. Joie quand elle venait, déception quand son Père Olivier arrivait seul. C'était l'une de ses seules amies d'enfance. Ils jouaient ensemble aux LEGO. Il reste des photos d’elle dans la première chambre de Mathieu à la Faisanderie. Mathieu a toujours les LEGO à Saint-Antonin.
    Virigine s'apelle maintenant **Virginie HOUARD**, porte des lunettes et est Notaire à Paris.
    Mathieu et Virginie sont en relation sur Linkedin.
  Les trois soeurs (Isabelle, Vanessa et Virginie) étaient très soudées visiblement.
  - **Aurélien FLORAND**
    Le plus jeune (environ 5-6 ans de moins que Virginie). Châtain, cheveux courts. Sale gosse turbulent, mal élevé, chouchou absolu d’Élisabeth qui ne jurait que par lui et lui passait tout. Il s’interposait constamment au milieu des grands sans que personne ne dise rien. Il avait tous les jouets chers du moment (notamment les figurines des Chevaliers du Zodiaque qu’il lançait et cognait par terre). Élisabeth le félicitait et demandait ensuite à Olivier d’aller en racheter. Olivier l’amenait rarement le dimanche après-midi chez les CHARREYRE.
    Aurélien est maintenant Directeur Commercial Immobilier.
    Mathieu et Aurélien sont en relation sur Linkedin.
  Souvenir précis : Visionnage en VHS du *Grand Bleu* (à sa sortie) dans la chambre d’Isabelle, qui avait le droit à une télévision 36 cm. Virginie et Vanessa étaient présentes. Mathieu se souvient que Vanessa avait un faible pour l’acteur principal. Lui s’ennuyait un peu, mais restait parce que Virginie était là.

- **Les SALOMON** :
  - **Jean SALOMON** (dit **« Jeannot »**) : Grand homme aux cheveux mi-longs gris, droits et fins. Voix très forte et très grave : Quand il parlait, on n’entendait plus que lui. Toujours habillé d’une veste en cuir, un cigare au bec. Mathieu le trouvait assez proche physiquement de Jacques DUTRONC (en moins beau). Amateur de bonne bouffe, d’alcool et de corridas. Monsieur cool mais qui s’impose naturellement (très différent d’Olivier FLORAND).
  Il a volontairement fait carrière dans le privé pour gagner davantage. Il a terminé sa carrière comme chef de service de médecine du travail chez AXA France, avec un revenu supérieur à 8.000 € par mois. Il a servi de caution financière lorsque Mathieu et Eva ont dû trouver un appartement à Aix-en-Provence (après avoir été mis dehors de la rue de l’Opéra par Florence VIEUVILLE), puis à leur retour à Paris rue Brochant (13 rue Brochant, 75017 Paris, fond de cours, 5ème étage).
  Habite un grand appartement au premier étage du 14 rue Déodat-de-Séverac, juste au-dessus de la porte d’entrée. Mathieu pense se souvenir qu'ils étaient avant au "ème dans le même immeuble. Maniaque (Mathieu se souvient qu’il cachait un peigne sous les franges des tapis pour les peigner). Adorait se prélasser dans son grand canapé en cuir, cigare et verre de whisky à la main, devant la télévision.
  Meilleur ami de Jean SALOMON : **Alain GROS**, petit homme brun, simple, gentil, le coeur sur la main. Il a fait fortune de zéro en travaillant 18 heures par jour et a fini PDG de la société de transport **CHAMBON GROS**. C’est lui qui a racheté la Pacer de Mathieu pour la sauver.
  - **Julie SALOMON**, son épouse, était une belle grande brune Espagnole (Valencienne selon le souvenir de Mathieu), meilleure amie d’Anne CHARREYRE à l’époque. Elle ne faisait pas médecine. Elle parlait à peine Français, avec un fort accent. Grande brune aux cheveux longs bouclés, aux yeux de biche, toujours souriante et adorable avec les enfants. Mathieu se souvient qu’elle venait les border dans la chambre maritale (portes-fenêtres anciennes à miroirs) lors des longues soirées du vendredi chez les SALOMON. Elle est morte d’un cancer du sein dramatique alors qu’Eva n'avait que 16 ans. Eva ne s’en est jamais remise (elle racontait qu’à la fin elle tenait les cheveux de sa mère (ce qu’il lui restait à cause de la chimiothérapie) lorsqu’elle allait vomir). La mort de Julie a été un pivot pour les deux familles : Les FLORAND ont quasiment disparu de la circulation et Anne CHARREYRE a profondément changé (elle a commencé à s’enfermer chez elle et à ne plus sortir, et ce susqu'a sa mort).

  Souvenir précis d’un dîner en famille au restaurant marocain **Aux 3 Marches** (11 rue Jouffroy d’Abbans, Paris 17e), tout près de chez les SALOMON. C’est là que Mathieu a découvert les piments. Les enfants y faisaient les cons ensemble.
  Autre souvenir marquant : Un soir, les parents CHARREYRE arrivent chez les SALOMON. Julie et Anne vont dans la chambre des filles. Barbara et Eva avaient transformé leur chambre en aquarium géant : Des poissons en papier collés au plafond avec du coton mouillé, et des cabanes partout faites d’oreillers et de meubles. Anne, maniaque, a halluciné. Julie, elle, riait. Mathieu a passé une excellente soirée.
  Les filles SALOMON (et les FLORAND) lisaient *J’aime lire*, magazine que Mathieu ne connaissait pas. Elles adoraient particulièrement les BD de Tom-Tom et Nana (famille qui tenait un resto, dessins assez vulgaires et bâclés selon le souvenir de Mathieu). Les parents CHARREYRE n’aimaient pas ce type de lecture.
  Les deux familles passaient régulièrement des vacances ensemble (sport d’hiver : SALOMON à Courchevel, CHARREYRE à Méribel) et se retrouvaient aussi à Francourville, où les SALOMON avaient une maison de vacances (sorte de ferme sympathique et bordélique). Mathieu y a de nombreux souvenirs de grande liberté avec les filles SALOMON (très contrastée avec sa propre éducation) : Sessions brouette sous la pluie, silos de maïs, découverte des bonbons (bouteilles de Coca au sucre, crocodiles gélifiés...), etc. Il existe beaucoup de photos de cette époque dans les albums des parents CHARREYRE.
  **Leurs filles** :
  - **Barbara SALOMON** (parfois appelée « Barbie », pseudo qu’elle n’aimait pas visiblement)
    Grande soeur, brune aux cheveux longs, avec un grain de beauté près de la bouche. Environ 3-4 ans de plus qu’Eva et Mathieu. Mariée le 04/06/2005 à Matthieu GALAND (« gendre parfait »). Ils ont eu au moins un enfant. Mathieu a assisté à leur mariage à Bordeaux. À la fin de la relation avec Eva, Barbara ne supportait plus Mathieu. Dernière photo de Barbara le 11/02/2006.
  - **Eva SALOMON**
    La cadette. Fofolle, souriante, vive, plurilingue. Complexée par son manque de poitrine (paradoxal compte tenu de la mort de sa mère) qu'elle comparait à des sonnettes de porte. Elle s’est orientée vers la communication à l’époque où elle était avec Mathieu. Relation de 2002 à 2007. Elle a quitté Mathieu en prétextant sortir avec son professeur de yoga. Mathieu a toujours soupçonné une aventure avec Pierre-Philipp BRAUN (membre WDA). Depuis 2007 elle lui fait la gueule. Les deux soeurs étaient extrêmement soudées.
    Jeannot voyait d'un mauvais oeil l'union de sa fille et de Mathieu. Il disait a sa fille "Mais il est fou Mathieu".
  Après la séparation avec Eva, Mathieu n’a plus eu de nouvelles des SALOMON, à l’exception de Jean SALOMON qu’il a revu au décès d’Anne en février 2023.
  Avec le recul, Mathieu pense qu'il n'aurait jamais du se mettre en couple avec Eva (Jeannot avait donc raison), ils auraient pu garder leur amitié d'enfance intacte.

- **Les HOUDRY**
  Couple foufou, très souriant et très fusionnel, toujours ensemble. Mathieu les considérait comme les plus cools des amis de fac de ses parents.
  - **Jean-Loup HOUDRY** : Médecin. Taille normale, brun, grosse barbe, souriant. Voix très particulière et profonde. Mathieu l’aimait bien. Toujours en train de rire et de faire le con avec Suzon lors des repas entre amis de fac (on les entendait de loin). Il est venu rendre visite à Mathieu et AnSo à la villa Jacquemont (avant la naissance d’Ambre).
  Détail étonnant : Bien qu’ayant à peu près l’âge des parents de Mathieu, il joue à *World of Warcraft* depuis le début. Son pseudo est « **Papagueno** ». Mathieu l’a vu à la sortie du jeu en ligne sur *WoW Forever* et lui a demandé son avis ; Jean-Loup a répondu simplement *"un “Bof” pour l’instant... avec l’obligation de créer un nouveau personnage. Porte-toi bien ainsi que ceux qui t’entourent"*.
  - **Suzanne HOUDRY** (dite **« Suzon »**) : Brune, cheveux courts, riante, toujours à rigoler. Très peu d’informations précises, mais un très bon souvenir d’enfance pour Mathieu.

  Ils ont écrit à Mathieu aussi bien au décès d’Henri qu’à celui d’Anne. Gens respectueux et cool.

- La famille **LEBAS**
  Médecins également. (Prénoms à préciser si Mathieu les retrouve.)

##### Grands-parents et famille coté Paternel
- **Grand-Père paternel** : **Jean, Louis CHARREYRE** — Pharmacien. Né le **8 juillet 1907** aux Mureaux. Contrat de mariage le **20 juin 1935** à Paris avec **Geneviève, Marthe, Eugénie CHRISTOPHE**. Remarié le **13 décembre 1966** à Nice avec **Yvonne, Marthe De BREYNES**, que Mathieu appelait sa "fausse grand-Mère". Décédé le **18 décembre 1985** au Mans. Inhumé le **20 décembre 1985** au cimetière des Batignolles (Paris 17e), concession perpétuelle n° BAT 00230 PP 1890, division 013, cadastre 0158.

Pharmacien installé dans une grande pharmacie de la **rue de Rennes** à Paris qu'il créa. Mathieu se souvient qu'il était déjà à la retraite quand il était petit et qu'il est mort quand Mathieu avait environ 9 ans.

Homme sec, peu souriant, plutôt froid. Sa phrase sur les enfants était : *"Les niards, c'est bien, mais c'est chiant."* qu'il aimait particulièrement crier fort devant Mathieu. Il ne parlait quasiment jamais à Mathieu, sauf pour lui donner des ordres. Il préferait s'adresser à son fils, Henri, pour lui sortir des phrases comme *"Henri, est-il normal que ton fils parle sans en avoir demandé l'autorisation ?"*.

Il n'était pas vraiment le deuxième prénom de Mathieu. Légalement, il est son troisième, mais Mathieu préfére l'ordre inverse.

Figure de la Résistance, en **1942**, alors pharmacien rue de Rennes à Paris avec son épouse, il a fait disparaître deux soldats Allemands entrés dans sa pharmacie à la fermeture. Les corps ont été dissous à la soude caustique et la pharmacie a rouvert le lendemain comme si de rien n'était. Henri conservait aussi deux exemplaires de *Mein Kampf* nominatifs de ces soldats, retrouvés dans les affaires d'Henri à son décès. La phrase fétiche de Jean, que Mathieu a le plus souvent entendue, était *"Un bon Boche est un Boche mort !"*.

A sa retraite, il a acheté un grand terrain à **Carrouges** et fait construire un gros chalet de 3 étages, dont il erigea les plans lui-même sur une grande table a dessin sur laquelle Mathieu faisait ses devoirs au premier étage de Carrouges plus tard, avec réserves de nourritures au RdC, pour y entreposer des **grosses" (douze douzaines de reserves) en cas de nouveau conflit.

Les photos de lui sont sévères et figées ; Pour Mathieu, Jean CHARREYRE reste l'ancêtre exigeant et intimidant du côté paternel. La Mère de Mathieu, Anne, évitait au maximum de lui parler.

- **Grand-Mère paternelle (jamais connue)** : **Geneviève, Marthe, Eugénie CHRISTOPHE** épouse CHARREYRE — Docteur en Pharmacie. Née le **26 septembre 1907** à Paris. Première communion le **30 mai 1918** à Vire. Recensée à Paris 6e en **1926** puis en **1931**. Contrat de mariage le **20 juin 1935** à Paris avec Jean, Louis CHARREYRE. Propriétaire à Paris à partir du **26 novembre 1953**. Décédée le **5 octobre 1963** à Paris, inhumée le **14 janvier 1964** au **cimetière des Batignolles** (Paris 17e), dans la concession perpétuelle **n° BAT 00230 PP 1890** (division 013, cadastre 0158) — accordée le 23 novembre 1890 à son ancêtre **Eugène, Louis, Auguste AUDIER**, dont elle descend par la branche CHRISTOPHE. Mathieu n'est né que 13 ans après sa mort et ne l'a donc jamais connue. Sa mémoire survit surtout à travers les récits de son fils Henri et son statut de grand-mère médecin-pharmacienne.

La Ville de Paris a reconnu Mathieu ayant droit de cette concession le 6 février 2023, en qualité de petit-enfant de Geneviève.

La liste officielle des défunts de la concession (rédigée le 8 février 2023, avant la cérémonie) recense : Émile PREEL, Clémence AUDIER née PREEL, Eliacin PREEL, un AUDIER (prénom tronqué dans le registre), Geneviève CHARREYRE née CHRISTOPHE (14/01/1964), un "- Jean CHARREYRE" (15/01/1964, identité exacte inconnue), Robert PREEL, Rose PREEL née DUTERTE, Jean-Louis CHARREYRE (20/12/1985) et Henri CHARREYRE (23/05/2017). **Anne CHARREYRE née MONTJOL** y a été inhumée le **8 février 2023** postérieurement à ce document — le registre n'est donc pas encore à jour à cette date.

- **Tante paternelle (liens coupés)** : **Élisabeth, Marthe, Marie CHARREYRE**, épouse **PAULY** — Conservateur général honoraire du Patrimoine. Grande soeur du père de Mathieu, Henri CHARREYRE. Née le **25 avril 1937** à Paris. Mariée le **22 juin 1959** à Paris avec **Dominique, Michel, Marie PAULY** (Parrain de Mathieu, né le **13 décembre 1936** à Neuilly-sur-Seine, décédé le **10 mars 2015** à Paris 14e), ingénieur des Eaux et Forêts, **bipolaire** — oncle et **parrain de baptême de Mathieu** (cérémonie au Domaine Saint-Antonin, quand Mathieu avait 2 ou 3 ans). Diplômée en **1961** à Paris. Carrière au Ministère de la Culture et dans les musées nationaux :
**1979** : Responsable des Célébrations Nationales au Ministère de la Culture, Paris
**17 décembre 1991** : Conservatrice en chef du Patrimoine
**5 mars 1994** : Conservateur général honoraire du Patrimoine
**8 juin 1998** : Directrice du Musée National de la Légion d'honneur et des ordres de Chevalerie
Elle a un caractère intransigeant et peu conciliant, et s'exprime souvent de manière sèche. Élisabeth PAULY était proche de son frère Henri (le père de Mathieu) mais a eu des relations tendues avec Mathieu. C'est elle qui avait organisé l'intégralité des obsèques d'Henri en 2017 : de la messe à **Saint-Honoré d'Eylau** (Paris 16e) jusqu'à l'inhumation dans la **concession perpétuelle n° BAT 00230 PP 1890** du **cimetière des Batignolles**. Après le décès d'Henri, Élisabeth a tenté de s'impliquer dans la vie d'Anne, cherchant à l'hospitaliser sans en informer Mathieu, ce qui a causé des conflits. En 2023, lors de l'enterrement d'Anne le 8 février 2023, elle est venue sans y être conviée — Jean SALOMON ("Jeannot") l'avait prévenue à l'insu de Mathieu, croyant bien faire. Elle n'a pas cessé de critiquer Mathieu tout au long de la cérémonie, qui était pourtant volontairement intime (7 personnes seulement). Elle s'attendait à un discours lors de la mise en terre ; Mathieu s'est contenté d'un recueillement silencieux d'une minute. Mathieu a failli la renvoyer. Deux griefs ont décuplé sa rancoeur : premièrement, Mathieu avait choisi d'inhumer Anne **dans cette même concession** (aux côtés de Geneviève, Jean et Henri), en récupérant la titularité de la **concession n° BAT 00230 PP 1890** dont il est désormais le seul ayant droit reconnu par la Ville de Paris ; deuxièmement, elle regardait Anne comme une **«étrangère»** à sa famille : une MONTJOL qui n'avait pas à reposer parmi les CHARREYRE. Depuis cet enterrement, il a définitivement coupé les liens avec elle. Le 25/10/2024, Élisabeth PAULY a envoyé un mail à Mathieu pour marquer le 80ème anniversaire de son père, suscitant l'agacement de Mathieu, bien qu'Anne-Sophie lui ait suggéré de répondre diplomatiquement. Mathieu ressent qu'Élisabeth le méprise et considère qu'il a profité de ses parents, notamment parce qu'il ne travaille plus depuis 2011 et vit dans le patrimoine familial. Élisabeth a toujours montré de l'intérêt pour l'arbre généalogique de la famille CHARREYRE, et bien que Mathieu partage cet intérêt, il a des lacunes concernant ce côté de sa famille. Anne-Sophie lui a conseillé de répondre en parlant des générations futures, ce qu'il a fait en mentionnant qu'Ambre aurait aimé connaître son grand-père plus longtemps.
**Anecdote révélatrice — l'École du Louvre** : Anne-Sophie avait fait ses études à l'**École du Louvre** (master). Mathieu avait réussi, par un peu de social engineering, à obtenir l'adresse mail personnelle d'une **enseignante référente** de l'École, femme âgée d'à peu près l'âge d'Élisabeth. AnSo lui avait envoyé un mail pour tenter de lui ouvrir des portes dans le monde de l'histoire de l'Art. Quand Mathieu en a parlé à Élisabeth, celle-ci s'est empressée de dire fièrement : *"Ho bah je la connais bien, c'est une amie !"* Plusieurs semaines passent sans réponse. Mathieu demande gentiment à Élisabeth si elle peut simplement vérifier auprès de son "amie" que le mail n'est pas tombé dans les spams. Réponse d'Élisabeth, mot pour mot : *"Quand une poignée de porte paraît trop lisse, c'est qu'elle n'est pas ouvrable."* Et voilà. Élisabeth n'a jamais aidé personne de sa vie — pas même ses propres enfants ni sa famille. Capable en revanche de se pointer sans invitation à l'enterrement d'Anne pour jouer les pleureuses.

**Anecdote informatique (~2005-2010)** : Lorsqu'Élisabeth a commencé à s'initier à l'informatique (vers 2005 ou 2010, son mari Dominique était encore vivant), c'est Mathieu qui l'a aidée — gratuitement, de bonne grâce : Installation de l'ordinateur à son domicile, récupération et rapatriement de ses données, formation, explications de base.
Il l'a formée et briefée du début à la fin.
Elle n'a, bien entendu, jamais rendu l'ascenseur sur quoi que ce soit.

**Coup monté avant le décès d'Anne (2022-2023)** : Peu avant le décès d'Anne (début 2023), Élisabeth et sa fille Edith ont tenté de monter Anne contre Mathieu, cherchant visiblement à détourner l'héritage ou à le faire passer pour un incapable dont sa mère n'aurait dû compter que sur elles deux.
Edith, fille influençable et sous l'emprise de sa mère, a participé activement à cette manoeuvre.
Mathieu a vécu cela comme une trahison supplémentaire.
**Relation avec Édith : coupée.**
Mathieu se limite strictement aux questions factuelles et patrimoniales avec sa tante paternelle Élisabeth PAULY depuis.
**Relation personelle avec Elisabeth : coupée.**

**Echanges avec Élisabeth PAULY**
***(septembre 2026)***
Le 8 septembre 2026, Élisabeth PAULY a demandé à Mathieu le texte sur Suzanne CHRISTOPHE et lui a reproché son silence après la mort d’Edith.
Mathieu a renvoyé les liens du site et de la fiche Wikipédia, puis a rappelé clairement que les liens étaient tranchés depuis les tentatives de nuisance envers sa mère et qu’il ne répondrait désormais qu’aux questions factuelles.
Le 11 septembre au matin, Élisabeth a remercié pour les informations, signalé qu’elle possédait deux tableaux de Suzanne (Carrouges et Saint-Julien-le-Pauvre) et a contesté les accusations en évoquant le nombre de ses visites à l’hôpital.
Mathieu a répondu le même jour : Pas de doublons connus de son côté, proposition de photographier ses tableaux si elle le souhaite pour l’inventaire. Sur le fond, il a rappelé une dernière fois les faits (tentative de monter sa mère contre lui, présence non invitée et comportement irrespectueux à l’enterrement) et a fermé définitivement tout échange personnel. Il ne répondra plus qu’aux questions patrimoniales.

**Cousins paternels (enfants d'Élisabeth et Dominique PAULY)** : Élisabeth et Dominique PAULY ont eu **cinq enfants**, tous cousins germains de Mathieu. Par ordre de naissance :

**Note générale** : toute la famille PAULY, à l'exception d'Élisabeth elle-même, est **bipolaire** — traitement au lithium qui court d'une manière ou d'une autre chez la quasi-totalité des enfants. La bipolarité vient vraisemblablement de Dominique PAULY lui-même, qui l'était aussi. Élisabeth, elle, n'est pas bipolaire mais a un caractère odieux à sa façon.

- **Anne PAULY** (née le **31/03/1959**) :
  Distinction nationale : plus jeune femme juge de France au moment de sa nomination. Mariée le **18/07/1992** avec **Félix SCHNITZLER** (né le **12/06/1949**) — que le père de Mathieu, Henri, surnommait *"le Boche"*. Trois enfants. **Relation actuelle : nulle.** Elle se fout de Mathieu totalement. Aucune nouvelle.

- **Edith PAULY** (née le **30/03/1962**) :
  Journaliste pigiste. Célibataire. Mathieu l'aimait bien dans sa jeunesse : une grande soeur sympathique, un peu paumée mais attachante. Mais lorsque la mère de Mathieu, Anne, a commencé à décliner et à être alitée rue de la Faisanderie, Edith et Élisabeth ont monté Anne contre Mathieu — comme si elles avaient voulu détourner l'héritage, le faire passer pour un incapable dont sa mère n'aurait dû compter que sur elles deux. Edith est une fille influençable, sous l'emprise de sa mère. **Relation actuelle : coupée.**. Décédée le **28 juin 2026** aux alentours de 08h30). Malgré les liens coupés et la trahison familiale, Mathieu garde un souvenir contrasté mais attendri d'elle : Il l'aimait bien enfant et elle fut son premier crush physique (notamment pour sa coupe de cheveux). Funérailles le 04 juillet 2026 : Messe à Saint-Eustache à 10h30, puis crémation au Père-Lachaise. Mathieu n'y est pas allé. Elle est la seconde des PAULY (après Dominique PAULY) connue par Mathieu à décéder.

- **Frédéric PAULY** (né le **28/09/1966**) :
  Surnommé **"Fred"** — ancien photographe professionnel. Marié avec **Catherine PERRIN** (née le **18/10/1968** aussi photographe). Deux enfants. Personnalité pédante, prétentieux, se prend pour une sorte de super-tuteur de Mathieu et traite celui-ci comme s'il était débile. Il ne parle plus à Mathieu depuis qu'il a annulé une invitation à déjeuner au prétexte que Mathieu avait 30 minutes de retard — comme si c'était lui qui rendait service à Mathieu en l'invitant. Sa femme Catherine est du même bois. **Dernier contact** : enterrement d'Henri (2017), aux obsèques à Saint-Honoré d'Eylau — Fred donnait des ordres visuels secs à Mathieu pour la procession (allumage des cierges, placement, etc.) comme s'il avait 3 ans. Un abruti pédant et trop sûr de lui. Anecdote révélatrice du caractère d'Élisabeth : à une époque, après sa carrière de photographe (sa femme Catherine était également photographe), Fred a ouvert un bar dans le **93** (département exact inconnu). Élisabeth est venue voir Henri à la Faisanderie et a lâché tout haut, sans retenue : *"Non, mais tu te rends compte ? Quelle honte, son propre fils, garçon de bar !"* À noter : lorsque Mathieu était petit, Henri faisait appel à Fred (et Philippe) pour le baby-sitter, car les deux frères PAULY étaient perpétuellement en galère de thunes — Henri leur glissait de l'argent en échange, officialisant le truc.
  Autre Anecdote : Quand Mathieu devait avoir 15 ou 16 ans, Frédéric l'a emmené passer une petite semaine de vacances en Bretagne dans la maison familiale de vacances des PAULY. Mathieu se souvient qu'il dormait dans une chambre située au premier étage, juste à droite de l'escalier. Cette chambre était envahie de bandes dessinées de tous genres et beaucoup de **Marvel**. C'est là que Mathieu a découvert que Fred aimait les bandes dessinées. Cette expérience lui a également donné l'envie de collectionner à son tour les bandes dessinées et les Strange. Fred était en mode grand frère, surveillant tout ce que Mathieu faisait. Mathieu a passé une assez mauvaise semaine, ressentant une certaine contrainte. Comme si Fred rendait service à ses parents en le gardant pour lui apprendre la vie. Mathieu se souvient d'une fois, ayant une bonne ouie, l'avoir entendu monter l'escalier discrètement pour l'espionner. Mathieu a alors ouvert brusquement la porte de la chambre, faisant mine d'aller aux toilettes. Fred a été surpris et est descendu au rez-de-chaussée comme si de rien n'était.

- **Philippe PAULY** (né le **22/09/1967**) :
  Surnommé **"PipiAuLit"** par Mathieu et AnSo (Philippe PAULY sonne exactement pareil) — le seul cousin de la fratrie PAULY avec qui Mathieu a gardé de vrais bons souvenirs. Membre actif des Alcooliques Anonymes (AA) — bientôt 20 ans d'abstinence de tout produit modifiant le comportement (mis à jour avril 2026 d'après Philippe lui-même, qui précise ne plus être "ancien AA" mais toujours membre actif). Plus sous traitement lithium ni autre traitement pour bipolaire depuis très longtemps (idem, confirmé par lui en avril 2026). Globalement cool avec Mathieu, bien que la communication reste désormais sporadique et teintée d'une certaine condescendance de la part de Philippe. Mathieu a le sentiment que même Philippe, le plus sympa de la bande, le prend un peu pour un demeuré au fond. Quand Mathieu était gosse, Philippe (comme Fred ponctuellement) faisait du baby-sitting : Henri les payait car les frangins PAULY étaient toujours en galère de thunes. Philippe aurait aussi donné des cours de maths à Mathieu enfant. D'abord marié avec **Françoise PROST** en **1998** (trois enfants). Après un burn-out, il s'est mis avec **Trang DO VIET QUYNH** (née le **15/03/1987**). A vécu 8 ans au Cambodge (Siem Reap), puis est parti au Vietnam où il vit depuis 8 ans : 2 ans à Saigon, puis 6 ans à Hoi An (situation en avril 2026).

  C'est via Philippe que Mathieu a découvert les Talking Heads (~1991, plage d'Héraclée, La Croix-Valmer) : Philippe lui a confié sa cassette *Little Creatures* qu'il écoutait alors sur son walkman AIWA.

  **Période Aix 2004** : Philippe avait tenté de s'installer dans le PACA, poussé par les mêmes envies que Mathieu au même moment. Il a fait un MBA à Aix qu'il a décroché haut la main — mais il a immédiatement tout bousillé en prenant les gens de haut. Il s'est fermé le PACA en quelques jours alors qu'il avait pourtant réussi brillamment son master. Mathieu l'a un peu hébergé à Aix, rue de l'Opéra, en **avril/mai 2004**. Chronologie photographique de cette période (Mathieu en a les photos) :
  - **10/04/2004** : Philippe vient avec Françoise au Domaine Saint-Antonin ; ils se moquent gentiment de Mathieu — *"Qu'est-ce que tu vas foutre avec ce vieux machin et ces vieilles pierres ?"* Bonne humeur. Photos.
  - **28/04/2004** : Virée de prospection d'assurances à Marseille ensemble, suite à son MBA. Photos.
  - **30/05/2004** : Dîner chez Mathieu et Eva à Aix, rue de l'Opéra, sur la terrasse qui donne rue de la Mule Noire. Photos.
  - **03/06/2004** : Photos à Aix, rue de l'Opéra.
  - **22/06/2004** : Virée en voilier au départ du yacht club de Marseille, sur le petit yacht d'un de ses potes. Pique-nique dans les calanques sur le bateau. Photos.
  - **16/08/2004** : Déménagement pour la rue Cardinale — crémaillère, Philippe était là. Photos.
  - **09/09/2004** : Photo dans un restaurant à Aix. C'est autour de cette date que son MBA semble avoir définitivement claqué.
  - **17/06/2006** : Apéro dînatoire sur le Pont des Arts à Paris, Philippe un peu paumé. Présents ce soir-là : Eva, Charles de LEUSSE, Cyrille ROBIN, Jybhe (Jean-Baptiste LEMONNIER), Clément BARATIER, Fanny CALVEZ et Cédric DONNARD. Pendant la soirée, une nana est venue rejoindre Philippe — profil typique des filles paumées qu'on croise aux Alcooliques Anonymes. Photos.
  - **21/09/2007** : Anniversaire de Philippe à Fontainebleau — c'est là que Mathieu rencontre **Pascale MIQUEL**, un plan Meetic de Philippe. Photos.

  Lors de son burn-out, Philippe est parti à **Londres** claquer du pognon tout azimut — grande vie, dépenses tous azimuts, vie de patachon. Françoise PROST a demandé le divorce dans la foulée.

  **Le dîner chez Elisabeth — l'humiliation publique** : Un vendredi soir (jour de poisson oblige), dîner en famille chez Elisabeth et Dominique PAULY, avec les parents de Mathieu, Philippe et Fred — inséparables à l'époque. Mathieu devait avoir 15-16 ans, Philippe environ 25. Avant de passer à table, Philippe lui parle de problèmes avec son ordinateur, probablement des virus — Mathieu réfléchit à la chose. Puis Elisabeth appelle tout le monde à table. Disposition : Elisabeth à gauche de son mari dans le sens de la longueur, Dominique à sa droite, tous deux dos à l'escalier ; les parents de Mathieu en face sur la longueur ; Mathieu en bout côté fenêtres ; Philippe et Frédéric à l'autre bout côté mur, Frédéric à côté de sa mère. Le repas est bruyant — la mère de Mathieu hurlait tout le temps, son père aussi, Elisabeth pareil, le pauvre Dominique commençant à devenir sourd et ayant du mal à se faire entendre. Mathieu s'ennuyait. Au moment du dessert, il profite d'un brouhaha général pour reposer à Philippe — en face de lui — la question technique sur son ordinateur. Philippe est en train de se lever pour aider à débarrasser. Il prend alors tout le monde à parti et gueule bien fort : *"Ho, j'en sais rien, tu me gonfles avec tes trucs d'ordinateurs !"* — et part en cuisine en rigolant. Mathieu est resté tout penaud et n'a plus ouvert la gueule de la soirée. C'est peut-être ce genre d'épisode qui explique que, plus tard, Mathieu se soit mis à balancer des trucs par la fenêtre d'Elisabeth.

- **Mathilde PAULY** (née le **07/11/1972**) :
  Mariée avec **Yannick YSTIN** (breton, militant écologiste, étiqueté "gaucho"). Couple installé en Bretagne.
  Mathieu se souvient s'être pris la gueule avec Yannick au sujet de la société Orange, sur une histoire de principes. Il n'a plus jamais vu sa cousine depuis.
  **Relation actuelle : nulle.** Elle se fout de Mathieu totalement. Aucune nouvelle.

**Les vendredis soir chez Elisabeth — la cuisine, le noir, et les légumes** : À force de se faire traîner tous les vendredis soir à ces dîners interminables dont il n'avait rien à faire, Mathieu avait trouvé sa parade : il squattait la cuisine dans le noir — il éteignait systématiquement — au calme, avec le bruit de fond de la soirée comme fond sonore. Cette atmosphère de cuisine éteinte avec brouhaha lointain l'a toujours amusé. Elisabeth et Dominique habitaient au **5ème étage sous les toits**, avec vue sur une rue perpendiculaire à la **rue des Petits Carreaux**. Un soir, vers 20h30-21h30 (le temps habituel avant de passer à table), il entend des gens foutre le bordel en bas. Il regarde par la fenêtre. Un type gueule. Mathieu attrape ce qu'il trouve devant lui — une tomate ou une pomme de terre, il ne sait plus — et le balance. Dans le noir, depuis le 5ème, avec les lumières de la ville, impossible de localiser d'où ça vient. Il se planque et entend : *"Platsch… Putain, quel est le con qui m'a fait ça ??"* Il était plié de rire.

Ça l'a occupé pendant des mois. Avec le temps il faisait de moins en moins gaffe. Les jets tombaient quasi toujours au même endroit — le croisement des localisations a fini par le trahir. Il y avait aussi un café en bas qui devait en prendre plein les vitres à l'éclaboussure. Un soir, quelqu'un est venu toquer chez Elisabeth pour lui dire un truc du genre : *"Ce vendredi on s'attend encore à des projections de fruits et légumes ?"* Mathieu s'est pris une enguelade mémorable le vendredi suivant quand Elisabeth a tout rapporté à ses parents. Après ça, finies les cuisines — il passait les soirées dans le bureau de Dominique en attendant que ça se termine. Il s'y endormait souvent.

##### Grands-parents et famille coté Maternel
- **Grand-Père maternel (1er mariage)** - **Christian, Johnson, Paul MONTJOL-HÉRY** (Sosa 10) :
  Né le **1er juillet 1919** à Aix-les-Bains (Savoie) et décédé le **28 juillet 1969** à Versailles (Yvelines) à l'âge de 50 ans, est inhumé le **31 juillet 1969** à Saint-Rémy-de-Provence (Bouches-du-Rhône), au sein de la **concession Chastel A64** de l'ancien cimetière, aux côtés des soeurs SICARD — chauffeur, aventurier, et Secrétaire Général du Comité Central des Assurances Maritimes. Son épouse, **Fanette Mathilde Honorine SICARD** (née BOIZARD, 1921-2002), professeur de Français, lui donne trois filles : **Anne Nicole Jacqueline MONTJOL** (future mère de Mathieu CHARREYRE), **Florence Isabelle Emilie MONTJOL** et **Dominique Agnès Christine Mireille MONTJOL**.
  Décédé le **28 juillet 1969** — Anne MONTJOL n'avait alors que 24 ans. Mathieu ne l'a pas connu. Mathieu porte néanmoins à la **main droite** sa **chevalère gravée de ses initiales MC** (Christian MONTJOL) — les mêmes initiales que Mathieu CHARREYRE, coïncidence qui lui plait. Il a récupéré cette bague au décès de Fanette en 2002, lors du partage des bijoux entre Dominique et Anne, rue de la Faisanderie : c'est **Dominique MONTJOL** qui la lui a donnée devant sa mère Anne ce jour la.

  Fils d’**Émile Eugène Joseph MONTJOL** (1885-1969), coiffeur et inventeur, et de **Zoé Julie Anne Georges Manouche HÉRY** (1898-1980), écrivaine niçoise, il incarne une figure d’aventurier et d’expert maritime. Il obtient son certificat le **24 juin 1932** à Draguignan. Mobilisé en **1939** dans l’Armée de l’Air, il s’engage dans la Résistance avant d’être envoyé en **Allemagne par l’armée américaine** à la Libération. L’armée Française le recrute ensuite pour étudier et recueillir les traditions des pays d’**Afrique du Nord et subsaharienne**, mission qui le mène à travers le continent. À son retour en France, son profil d’expert — alliant expérience militaire, connaissance des cultures locales et rigueur technique — séduit le **Comité Central des Assurances Maritimes**, qui l’emploie comme **Secrétaire Général**. Ses missions l’amènent à voyager dans le monde entier pour expertiser des installations portuaires, des dégâts maritimes ou des risques industriels, faisant de lui un acteur clef du secteur dans l’après-guerre.
  Contrat de mariage avec Fanette SICARD le **27 avril 1944** à Aix-en-Provence.

  Son parcours reflète une époque charnière, où les frontières entre engagement patriotique, aventure coloniale et expertise professionnelle s’entremêlent. Zoé HÉRY, sa mère, avait coutume de dire que les terres des deux cimetières de Saint-Rémy-de-Provence (ancien et neuf) finiraient par se mélanger, permettant à elle et à son fils de se retrouver. Cette croyance, teintée de mysticisme familial, ajoute une dimension symbolique à son inhumation dans la concession Chastel A64, où reposent également des membres de la famille SICARD.

  **Mystère : agent de liaison ?** En 2023-2024, Mathieu a fait numériser par un laboratoire parisien des films **8mm couleur sans son** tournés par Christian, dont il ignorait l'existence. Les images sont troublantes : on y voit des **audits militaires en Afrique du Nord** (inspection de forces armées) et des **navires en train de couler et de brûler**. Le technicien du laboratoire, interloqué, a demandé à Mathieu si cette personne était **un agent secret**. Anne avait toujours dit que Christian était **expert maritime** pour le compte d'une compagnie d'assurances. Or la présence d'un expert d'assurance sur les lieux **au moment même où le bateau coule** — et non après — est pour le moins insolite. Les films d'Afrique du Nord accentuent le doute. S'agissait-il d'un **agent de liaison** pour les services de renseignement, dissimulé derrière sa fonction officielle au Comité Central des Assurances Maritimes ? Cette hypothèse s'inscrit dans un contexte familial cohérent : Mathieu est entouré de résistants de part et d'autre — Jean CHARREYRE (qui tua deux soldats nazis en 1942) et Émile SICARD (qui abrità des militaires et des armes au Domaine Saint-Antonin). Christian, mobilisé en 1939, aurait pu naturellement prolonger cet engagement dans les services de renseignement de l'après-guerre. La question reste entière : il ne reste aucune personne vivante susceptible de répondre — à l'exception de **Florence MONTJOL**, qui est connue pour être très **secrète** sur ces sujets et ne dira vraisemblablement rien. Autre détail troublant : Christian est mort à **49 ans** d'une prétendue **erreur médicale** à Versailles — une mort banale en apparence, mais qui, dans ce contexte, aurait très bien pu être **maquillée**.

  **Mystère : Le rapport TOGUNA III** En mai 2026, en cherchant des jouets pour Ambre dans une remise du Domaine Saint-Antonin (nommée "Marie-Louise"), Mathieu est tombé au fond d'un tiroir de commode et intentionnellement dissimulé sous des poupées des années 30 sur un rapport confidentiel de 295 pages signé de la main de Christian MONTJOL (son grand-père donc) et daté du 2 avril 1968 : l'affaire **TOGUNA III**. Un yacht de luxe appartenant à l'antiquaire **Henri BAGHDADLIAN** dit **KAMER** — dont l'ex-femme **Hélène LELOUP** est devenue une figure légendaire de l'art Africain et dont la collection fut vendue chez **Sotheby's** en 2023 — qui a coulé le 14 octobre 1967 à 60 miles au large d'Alexandrie, quatre mois après la **Guerre des Six Jours**, dans des circonstances que Christian conclut être un acte délibéré de la **marine secrète Egyptienne**. Le navire transportait clandestinement des antiquités pillées en Méditerranée orientale — marbres grecs, bronzes romains, objets africains, bijoux d'or, une peinture attribuée à l'école d'Ucello — pour une valeur déclarée aux assureurs de plus de 5 millions de Francs, massivement surévaluée : Une escroquerie à l'assurance que la Cour de Cassation a définitivement confirmée en 1972, donnant raison à Christian — qui était mort trois ans plus tôt, le 28 juillet 1969 à Versailles, à 50 ans, dans des circonstances troubles, seize mois après avoir signé ce rapport et après avoir reçu à Beyrouth deux menaces de mort téléphoniques lui conseillant de se désintéresser de l'affaire *"sous peine d'avoir un accident"*. Mathieu a numérisé ce rapport en PDF avec OCR et le conserve en sécurité en plusieurs exemplaires ; Il le diffuse à des contacts de confiance susceptibles de l'aider à en comprendre toutes les implications — car si ce document venait à être ébruité publiquement, il serait certainement encore aujourd'hui très mal reçu par certains tant il regorge de noms et de de détails. Mathieu pense que sa tante maternelle **Florence MONTJOL**, veuve VIEUVILLE, donc une des 3 filles de Christian, à tenté de subtiliser ce document entre 2003 et 2005 (au coeur de la délicate sortie d'indivision de **Fanette BOIZARD**, veuve de Christian, grand-Mère maternelle de Mathieu) en envoyant son mari **Patrick VIEUVILLE** cambrioler le Domaine (beaucoup de traces d'effractions sont encore visibles de nos jours).

**Grand-Mère maternelle** - **Fanette, Mathilde, Honorine SICARD** :
  Surnommée **"Fa"** par son entourage. Née le **28 décembre 1921** à Aix-en-Provence, décédée le **10 décembre 2002** à Aix-en-Provence, inhumée le **16 décembre 2002** à Aix-en-Provence. Professeur de Français au Congo dans sa jeunesse.

  Elle a signé un **contrat de mariage le 27 avril 1944** à Aix-en-Provence avec **Christian, Johnson, Paul MONTJOL-HÉRY** — dont elle aura trois filles : Anne (future mère de Mathieu), Florence VIEUVILLE et Dominique VILLIERS (future Marraine de Mathieu et future mère de Charlotte et Antoine). Elle s'est ensuite mariée en secondes noces le **10 mars 1972** à Paris avec **Raymond, Georges, André BOIZARD** (d'où son nom d'usage Fanette BOIZARD née SICARD). En **1992**, elle est devenue la 12ème propriétaire familiale du Domaine Saint-Antonin, qu'elle a légué à ses 3 filles à son décès.

  Fanette a été à l'origine du prénom utilisé dans la fameuse chanson de Jacques BREL *"La Fanette"*. Son père le Dr **Émile SICARD** jouait au (ou participait au club de) tennis d'Aix avec **Jacques BREL** ; un jour, il lui a présenté Fanette qui venait de se marrier, et BREL a aussitôt demandé s'il pouvait utiliser son prénom pour sa chanson.

  Fanette était également amie intime avec la mère de **France GALL** — soit **Cécile BERTHIER** (1921–2021), née la même année que Fanette. Cette amitié de longue date entre les deux femmes avait naturellement créé une proximité entre les familles.

  **France GALL à la Faisanderie — le dîner de l'enfance** : Via ce lien d'amitié entre Fanette et Cécile BERTHIER, la mère de Mathieu connaissait bien France GALL — ou **"Babou"**, comme elle se faisait appeler en famille (son vrai prénom était **Isabelle**, et ce surnom lui est resté jusqu'à sa mort). Vers **1988–1990**, alors que Mathieu avait une dizaine d'années, France GALL est venue dîner **rue de la Faisanderie**. Elle était accompagnée de son mari, **Michel BERGER** (de son vrai nom Michel HAMBURGER, né le 28 novembre 1947 à Neuilly-sur-Seine, décédé le 2 août 1992 à Ramatuelle d'une crise cardiaque — ils étaient mariés depuis le 22 juin 1976).

  Mathieu se souvient de l'agitation pré-dîner : sa mère Anne avait passé des bonnes heures à courir partout dans l'appartement pour le remettre impeccable. Ce qui est dire quelque chose : Anne était déjà d'une **maniaquerie extrême** au quotidien. À la Faisanderie dans l'enfance de Mathieu, une femme de ménage venait **tous les jours**, **8 heures par jour** — elle s'appelait **Alice**, portugaise, brune, lunettes, très gentille. Elle passait ses journées à nettoyer... et Anne passait derrière elle. Ça brillait de partout en permanence. Pour le dîner avec Babou, c'était donc la version ×100000 de cette rigueur habituelle. Il se souvient très précisément de l'arrivée : le visage de France GALL passant la première porte du salon, et sa mère qui fondait vers elle pour l'embrasser. Puis Michel BERGER qui suivait. Pour le reste de la soirée : rien — il a certainement dû aller se coucher tôt, enfant oblige.

  **Vacances à la Ciotat** Quand Mathieu avait environ 10-12 ans, Fanette l'emmenait plusieurs années de suite quelques jours chez une amie à elle, à La Ciotat, surnommée "**Yette**". Cette dame avait à peu près son âge et vivait dans une grande maison en longueur, au milieu d'une gigantesque pinède, avec de nombreux endroits ombragés pour jouer. Elle avait une petite fille avec qui Mathieu jouait dans la maison de La Ciotat. Il l'aimait bien, sans se souvenir d'elle aujourd'hui, peut-être un premier crush.

  Florence a confirmé plus récemment que **Yette** était la femme d'un avocat de Marseille. Leur fils aîné était aussi avocat, plus âgé que Florence. Le frère de Yette était architecte, croit-elle. Ils habitaient une maison à l'arrière de La Ciotat en été. Yette aurait eu un frère très ami avec Mamoune, qui l'avait aidée à aller chercher ses moules anciens pour se mettre aux santons.

  **Les appartements de Fanette — avenue Mozart et rue de Boulainvilliers** : Fanette a occupé deux appartements dans le 16e, que Mathieu a connus à des âges différents.

  Quand elle vivait avec BOIZARD, ils habitaient **144 avenue Mozart** (1er étage, à vérifier). Mathieu en a peu de souvenirs précis, mais quelques-uns sont nets : De longs couloirs en parquet sombre, la chambre de la tante Dominique sur la droite avec des **posters de Jerome BOSCH** (dont la partie droite du jardin des délices, avec ce drole d'homme ouvert de l'intérieur qui a marqué Mathieu dans son enfance) et sa guitare sèche, et au fond du couloir (gauche ?), une grande chambre avec de larges volets qui laissaient filtrer la lumière des voitures de l'avenue Mozart au plafond la nuit — il était petit, tout lui paraissait immense. Il entendait les voix des "grands" au fond de l'appartement, derrière lui, en essayant de s'endormir sur ce grand lit.

  Quand Fanette a vieilli, elle a vendu l'avenue Mozart et a acheté un petit **2 pièces rue de Boulainvilliers** (à l'angle de la rue du Ranelagh et de la rue de Boulainvilliers, entrée au niveau du 43 rue du Ranelagh) en RdC jardin pour y habiter avec Mamoune (Marie Thérèse BAUDOUIN-THUS, sa mère) en fin de vie. C'est dans cet appartement que Mathieu allait dormir le **mercredi soir**, entre **1992 et 1994-1995** environ (après le décès de Mamoune en novembre 1991 et avant l'emménagement de Mathieu rue Théophile GAUTIER puis à la Villa Jacquemont). Il prenait le **RER C depuis la station Foch** et descendait à **Boulainvilliers**.

  L'appartement était minuscule : une salle à manger de poche avec un **lit pliant**, c'est là que Mathieu dormait. Fanette, elle, dormait dans une **grande chauffeuse en velours vert** dans le salon. La salle de bain à droite de l'entrée, au fond droite d'un petit couloir était bizarre — tout en hauteur. Un endroit simple, un peu à l'étroit, mais Mathieu y allait volontiers.

  **Le triangle Passy des quatre femmes** : Cette époque a vu Fanette et ses trois filles se retrouver toutes dans le même quartier. L'ensemble du clan féminin MONTJOL rassemblé à Passy et ses environs : Dominique **avenue de Versailles**, Florence **avenue Théophile GAUTIER**, Anne **rue de la Faisanderie**, Fanette **rue de Boulainvilliers**. Elles faisaient les boutiques ensemble. Les boutiques **Reciproque**, le **Promod** et les friperies de Passy. Plusieurs fois par semaine, toutes les quatre. Une époque révolue.

- **Arrière-Grand-Père maternel (branche SICARD)** - **Émile SICARD**, **résistant** (né le 20/12/1890 à Marseille, décédé le 23/04/1958 à Aix-en-Provence :
  Père de Fanette, arrière-grand-père maternel de Mathieu ; époux de Marie Thérèse BAUDOUIN-THUS, dit **"Papoune"** par ses petites-filles) a joué un rôle actif dans la **Résistance** pendant la Seconde Guerre mondiale, en s'appuyant sur le **Domaine Saint-Antonin** comme base clandestine. Il y **cachait des militaires** et le Domaine servait de **lieu de dépôt d'armes et de vivres**. Le **poulailler du Domaine** faisait office de **classe sauvage** pour des enfants pendant la guerre — des traces subsistent encore aujourd'hui sur les murs : des **tables de multiplication** y sont inscrites. Dans le **grenier**, les murs portent eux aussi des témoignages laissés par des soldats de la **Première et Seconde Guerre mondiale**, qui y racontaient leur vie en passant — ces écrits sont encore partiellement visibles. Les armes et les vivres étaient **parachutés au Domaine de Gerle** (à environ 3 km du Domaine Saint-Antonin), et les agriculteurs locaux en dispersaient le contenu dans les domaines voisins — dont Saint-Antonin — pour le dissimuler à l'occupant.

- **Arrière-Grand-Père maternel (branche MONTJOL)** - **Émile, Eugène, Joseph MONTJOL** :
  Coiffeur de croisières. Né le **4 mai 1885** à Nîmes. Marié le **10 septembre 1918** à Nîmes avec **Zoé, Julie, Anne, Georges HÉRY** (d'où le nom de famille composé MONTJOL-HÉRY de leur fils Christian). Divorce ultérieur avec Zoé. Date de décès inconnue. Père de Christian MONTJOL-HÉRY, grand-père maternel de Mathieu.

- **Arrière-Grand-Mère maternelle (branche THUS SICARD)** - **Marie-Thérèse Charlotte Louise BAUDOIN-THUS** :
  Dite **"TOUN"** (pseudonyme Artistique), provenant des pseudonymes **"Zitou"**, **"Suitoun"** aka **"Moumou"** par son petit-fils Mathieu, est née le **5 septembre 1899** à Aix-en-Provence (Bouches-du-Rhône) et décédée le **20 novembre 1991** à Boulogne-Billancourt (Hauts-de-Seine), à l'âge de 92 ans. Elle fut la **11e propriétaire du Domaine Saint-Antonin**, héritant du Domaine familial transmis depuis 1636 par les THUS depuis le seigneur de Puyloubier, et en assura la gestion jusqu'à sa transmission à sa fille **Fanette SICARD** en 1992. Santonnière à Aix-en-Provence, elle transmit à sa descendance un héritage à la fois matériel et culturel, marqué par son engagement dans l'artisanat local et la préservation du patrimoine provençal.
  Fille de **Marius Amédée Louis BAUDOIN-THUS** (rentier, 1872–après 1923) et de **Marie-Thérèse Henriette Charlotte Louise SCOLARD** dite "**Grand-Mine**" ou **Grand-Mither** (couturière, 1875–vers 1972), elle épousa le **7 août 1919** à Jouques **Émile Augustin Alexandre SICARD** dit **Papoune** (1890–1958), médecin et résistant, avec qui elle eut une fille, **Fanette Mathilde Honorine SICARD** dite **Fa** (28 décembre 1921–10 décembre 2002), future 12e propriétaire du Domaine et mère d'Anne CHARREYRE née MONTJOL. Son mariage fut célébré en présence de **Pierre Charles SCOLARD** et **Gustave LAURENS** comme témoins.
  Issue d'une fratrie incluant son frère **Amédée BAUDOUIN-THUS** (1894–1945), elle eut également des demi-frères et soeurs du côté de son père, dont **Raymond Marius Louis BOUCHENOT** (22 novembre 1916–?), issus du second mariage de Marius avec Louise BOUCHENOT.
  Son pseudonyme **"TOUN"** inspira plus tard le nom de l’**Association TOUN**, fondée par Mathieu CHARREYRE en 2017 pour gérer le Domaine Saint-Antonin selon une vision écologique et patrimoniale. Mathieu perpétue ainsi sa mémoire à travers la gestion du lieu qu'elle a contribué à façonner.

- **Arrière-Grand-Mère maternelle (branche MONTJOL-HERY)** - **Zoé, Julie, Anne, Georges Manouche HÉRY** :
  Dite **Cheikh Ab-Del-Djin**, **Djin**, **Egregia** ou **Manouche**, est une écrivaine et figure littéraire niçoise née le **11 avril 1898** à Oran (Algérie) et décédée le **6 décembre 1980** à Nice, à l'âge de 82 ans. Elle repose depuis le **10 décembre 1980** dans la concession n°1013, section Q, tombe Q1 du nouveau cimetière de Saint-Rémy-de-Provence, qu'elle avait elle-même réservée le **27 août 1980**. Zoé avait coutume de dire de son vivant (dixit Christine), qu'un jour les terres des deux cimetières (ancien et neuf) se mélangeraient, et qu'elle et son fils Christian se retrouveraient.

  Fille de **Joseph HÉRY** (cultivateur, né vers 1850) et de **Marguerite Amélie VIDAL** (sans profession), Zoé HÉRY est issue d'une fratrie composée de **Nicolas Sebastien HÉRY** (né le 20 juin 1881), **Gauderique Ambroise HÉRY** (né le 7 décembre 1883).

  Zoé HÉRY s'est mariée à deux reprises :
  - **Premier mariage** : Le **10 septembre 1918** à Nîmes avec **Émile Eugène Joseph MONTJOL** (coiffeur et inventeur, né en 1885 et décédé en 1969), alors âgé de 33 ans. Le couple a eu un fils, **Christian Johnson Paul MONTJOL-HÉRY** (né le 1er juillet 1919 à Aix-les-Bains et décédé le 28 juillet 1969 à Versailles). Leur union a été dissoute par divorce le **29 juillet 1931**.
  - **Second mariage** : Le **25 octobre 1937** avec **Albert Jean Denis LOUDES** (officier de marine puis industriel, né en 1897 et décédé en 1975), alors âgé de 40 ans. Contrairement aux apparences, Zoé est restée enregistrée comme "divorcée de LOUDES" à son décès en 1980, alors que son époux était décédé en 1975 — une anomalie administrative qui suggère un maintien du statut de divorcée malgré le veuvage.

  Sous le pseudonyme de **Cheikh Ab-Del-Djin**, Zoé HÉRY a publié *L'Islam sauvage* et préparé *Nocturne en Sexe Majeur*, une étude de la vie estivale sur la Côte d'Azur présentée par la revue niçoise *Sur la Riviera* vers 1932. Elle partageait avec son second époux, Albert LOUDES, un milieu social lié à la marine et à l'industrie, ainsi qu'une proximité avec les cercles littéraires et artistiques de la Riviera.

- **Tante maternelle (vivante)** - **Florence, Isabelle, Emilie MONTJOL** :
  Surnommée **"Flo"** ou **"Grocho"** — Orthophoniste. Soeur du milieu entre Dominique et Anne. Née le **26 décembre 1951** à Boulogne-Billancourt. Première communion en **juin 1963**. Mariée en **octobre 1983** à Paris avec **Patrick VIEUVILLE** (d'où son nom d'épouse Florence VIEUVILLE) que le père de Mathieu, Henri, surnommait *"le Youpin"*. Son mari est décédé aux alentours de 2015 à Paris, seul.
  Elle habite aujourd'hui seule en Bourgogne dans une maison nommée "Le Chat Noir" qu'elle à rachetée à Avallon.

  **Séjours à Sailly (Yvelines) chez la Mère de Patrick VIEUVILLE**
  Mathieu s’est rendu trois ou quatre fois maximum, enfant ou adolescent, à Sailly (Yvelines) chez la mère de Patrick VIEUVILLE. Le père de Patrick était décédé ; la mère vivait seule, âgée. La maison, ultra-moderne, était entièrement blanche, intérieure comme extérieure, toute en longueur. De longs couloirs (moquettes bleues peut-être) desservaient des chambres de plain-pied ouvrant toutes sur un grand terrain en pente, prairie verte bien tondue et roseraies, avec un dénivelé d’environ cent mètres entre le haut et le bas du terrain. Une pièce centrale, sorte de salon, comportait une partie creusée formant le contour d’une table basse rectangulaire ou carrée, face à un foyer ouvert moderne descendant du plafond. Florence et Patrick avaient leur chambre au bout de la maison, contre cette pièce à vivre, plus sombre que les autres. Des baies vitrées partout ouvraient sur la prairie. Fanette venait parfois sur invitation de sa fille. Mathieu, habitué au vieux et au marqueté, trouvait cet univers blanc et quasi dénué de tableaux très étrange, mais il aimait y aller : il disposait alors d’une chambre autonome, à l’opposé de celle de Florence et Patrick, au fond droite d'un long couloir à la gauche de l'entrée, avec une baie vitrée qui donnait sur le jardin en pente.
  Florence, Patrick et Dominique y avaient organisé un jeu de piste pour leurs amis ; Mathieu avait réalisé l’invitation graphique sur ordinateur (avec **Deluxe Paint** sur PC) comprenant un rébus, dont il était fier.
  Patrick possédait a Sailly un train électrique en échelle Z (très petites locomotives, sans décor, uniquement rails et rames) qu’il sortait de temps en temps sur la table de salle à manger ovale en verre. Mathieu se souvient du bruit très satisfaisant du train Z roulant sur le verre. C’est la seule fois où il a vu des trains électriques aussi petits (plus chers que le HO ; Mathieu faisait du HO et son père du Hornby/JEP en échelle O).

  Mathieu squattait dans la chambre de service de Florence et Patrick au 7ème étage du 145 avenue Théophile GAUTIER (75016) entre 1994 et 1995, avant que sa mère ne l'installe à la Villa Jacquemont suite à des différents avec sa soeur Florence (Mathieu et Julien avaient "rénové" la chambre de bonnes puis vidé le platre dans les canalisations descendantes de l'immeuble, occasionnant d'importants travaux dans les parties communes à la charge du couple VIEUVILLE). La chambre de service est devenue par la suite la salle de lecture du compagnon de Dominique MONTJOL, **François MOUTOU**.

  Florence a eu un comportement hostile lors du partage de la succession de Fanette en 2002-2004 (envoi d'huissiers contre la mère de Mathieu au 27 rue de l'Opéra). Mathieu est persuadé que Florence à envoyée Patrick entre 2004 et 2005 faire des sessions de "cambriolages" a Saint-Antonin, pour sortir des biens discrétement de l'indivi. Du mobilier à d'ailleurs été forcé au Domaine à cette époque, et Mathieu à reconnu à Avallon par la suite des biens disparus de Saint-Antonin à cette époque. Florence continue depuis le renouement à garder ses distances envers Mathieu.

  En **2023 ou 2024**, lors de plusieurs visites que Mathieu, AnSo et Ambre ont rendues à Florence en Bourgogne (**Avallon**), Florence a cherché à **discréditer Henri CHARREYRE**, le traitant de personnage **manipulateur et odieux**. Elle prétendait que **Christian MONTJOL** et Fanette étaient contrariés qu'Anne épouse cet homme, insinuant qu'Henri **courait les jupons** pendant sa relation avec Anne, ou qu'il **la manipulait**. Mathieu a été très déçu de ce comportement. Il fait remarquer avec ironie que, connaissant sa mère, "*la personne capable de la manipuler n'est jamais née*". Voir quelqu'un cracher ainsi sur un mort et qui plus est son Père, devant lui, AnSo et Ambre, lui a été particulièrement douloureux.
  Le **02 juin 2026**, Florence en réponse à un texto de Mathieu luit écrit "*(...) Fais attention à ce que tu racontes sur la famille car les renseignements donnés par tes parents doivent être fort erronés vu la détestation qu'ils avaient de nous et les Jouquards n'apprécient pas les **THUS** depuis des générations. (...)*"

  Le 22 septembre 2026 à 16h54 : Florence VIEUVILLE a adressé à Mathieu un texto expliquant son silence sur Saint-Antonin. Elle indique que le refus de la maison de ses ancêtres l’a « plus que foutue en l’air », mais qu’elle l’a fait pour que Mathieu et les siens puissent conserver le Domaine sans droits de succession trop importants. Elle précise que, face à la peine, elle coupe net et n’en parle plus. Elle affirme que son seul retour à Saint-Antonin sera sous forme de cendres jetées autour de la chapelle, tout en disant faire confiance à Mathieu et l’aimer beaucoup.

  Mathieu **soupçonne fortement Florence de travailler dans l'ombre au bénéfice de Charlotte et Antoine VILLIERS** dans le conflit d'indivision du Domaine Saint-Antonin. Son hostilité envers Henri, sa discrétion sur le passé de Christian, et son comportement général lors des visites en Bourgogne alimentent ce doute. Florence reste également **tranquée** sur le fait que les parents de Mathieu (Henri et Anne) étaient d'après elle des gens néfastes, et que c'est la principale cause de sa sortie d'indivision lors du partage de 2002-2005. Elle continue de prendre Mathieu pour un con et fait des alliances dans son dos avec les cousins VILLIERS contre lui.

  Mathieu reste intimement persuadé que Florence le considère comme un simple d'esprit un peu paumé qui ne comprends pas grand chose, trop ressemblant à son père et qui a été très mal élevé.

- **Tante maternelle (décédée)** - **Dominique, Agnès, Christine, Mireille MONTJOL** :
  Surnommée **"Dom"**, **"Dominou"** ou **"Picho"** — dentiste, et **marraine de baptême de Mathieu**. Anecdote : le parrain de Mathieu s'appelait aussi Dominique (Dominique PAULY) — ses parrain et marraine portaient donc tous les deux le même prénom. Soeur cadette de la mère de Mathieu (Anne MONTJOL). Née le **28 avril 1957** à Boulogne-Billancourt. Baptisée le **28 juillet 1957**. Profession de foi le **13 juin 1968**. Mariée le **9 juin 1983** à Paris avec **Stéphane, Maxence, Marie, Albert VILLIERS**. Divorcée le **1er juin 1993** à Paris. Elle a hérité de sa mère Fanette en 2002 la moitié indivise du Domaine Saint-Antonin, qu'elle a détenue de **2002 à 2009**. Décédée le **25 mars 2009** à Paris. Sa part du Domaine est passée à ses enfants (les cousins VILLIERS de Mathieu), qui mènent depuis lors le conflit d'indivision. Mathieu adorait Dominique : Il la considérait comme **la grande soeur qu'il n'a jamais eue**.

Les surnoms **"Picho"** (pour Dominique) et **"Grocho"** (pour Florence) ont été inventés par Mathieu lui-même quand il avait environ **3-4 ans** — il ignore pourquoi précisément, mais un raisonnement enfantin pourrait expliquer le choix : Dominique était **petite et fragile**, ce qui aurait pu inspirer "Picho" ; Florence paraissait plus **robuste et grande**, d'où "Grocho". Florence a **toujours été vexée** de ce surnom et ne l'a jamais bien accepté.

- **Cousin (fils de Dominique, adversaire dans l'indivision CHARREYRE)** - **Antoine, Christian, Maxence, Marie VILLIERS** :
  Surnommé **"Tonio"** — réalisateur. Né le **15 mars 1985** à Paris. Il hérite en 2009, au décès de sa mère Dominique MONTJOL, de sa quote-part (25%) du Domaine Saint-Antonin (Jouques). Marié à **Clara DEBRAY** ; un enfant (**Adèle VILLIERS** née en 2023). C'est lui (et sa soeur VILLIERS) qui représente l'autre côté de l'indivision conflictuelle face à Mathieu.

- **Cousine (fille de Dominique, adversaire dans l'indivision CHARREYRE)** - **Charlotte, Rozanne, Fanette, Marie VILLIERS** :
  Surnommée **"Dandoune"** — avocate dans le pénal. Née le **2 juillet 1989** à Paris. Elle hérite également en 2009, au décès de sa mère Dominique MONTJOL, de sa quote-part (25%) du Domaine Saint-Antonin (Jouques). Considérée par Mathieu comme la plus agressive et la plus de mauvaise foi des deux dans le conflit d'indivision, peu futée et vindicative. En 2018 ou 2019, Charlotte VILLIERS a dit à Mathieu qu'elle "ne lui avait jamais demandé de faire un enfant" !

---

**Témoignages familiaux reçus via Christine PONGE THOMÉ**

Plusieurs éléments inédits sur la branche MONTJOL-HÉRY/SICARD proviennent d'une correspondance Messenger avec **Christine PONGE THOMÉ**, cousine éloignée (?), qui a connu personnellement Fanette, Dominique, Florence, Christian, Zoé et d'autres membres de la famille. Ces informations sont à prendre avec précaution, l'auteure étant parfois confuse ou romanesque, mais elles recoupent certains points déjà évoqués dans la famille.

**Hypothèse franc-maçonnique** : Christine PONGE THOMÉ a contacté Mathieu sur Facebook en 2020-2021, visiblement bien informée sur la branche maternelle (Anne, Fanette, les soeurs MONTJOL). Elle lui a notamment affirmé : *"Saviez-vous qu'Émile et Florence étaient haut placés dans une loge maçonnique ?"* — l'Émile en question étant **Émile MONTJOL** (et non Émile SICARD). Mathieu n'a jamais pu confirmer. Lorsqu'il a rapidement évoqué la chose devant Florence lors d'une visite en Bourgogne, celle-ci a fait mine de ne pas entendre. Ce silence ostensible, conjugué au caractère secret de Florence sur le passé familial, n'a pas dissipé le doute.

Via Messenger, 14/05/2021 :
- **Zoé Julie HÉRY** (arrière-grand-mère, mère de Christian MONTJOL-HÉRY) :
  - Aurait été agent secret, grande résistante, décorée par le pape et le président de la République.
  - Écrivain sous le nom de plume "Djin".
  - Première femme à mettre un casque de plongée avant Cousteau, qu'elle connaissait personnellement.
  - Aurait été de l'ordre des Templiers (d'après Christine).
  - Aurait élevé en partie la mère de Christine après le décès précoce de sa propre mère.
  - Décédée à St Rémy, inhumée dans le nouveau cimetière.

- **Fanette SICARD épouse BOIZARD** (grand-mère maternelle) :
  - Aurait également été "de l'ordre des Templiers" selon Christine.
  - Relations tendues avec Zoé (Manouche), ce qui aurait coupé les ponts entre branches familiales.
  - Christine Ponge Thomé précise : « Oh ! Fanette je savais car je vois de temps en temps ma tante Cécile GALL qui me l'avait dit. Mais Dom, quelle tristesse ! » Il est probable que cette « tante Cécile GALL » soit Cécile BERTHIER, mère de France GALL, ce qui recoupe l'amitié Fanette/BERTHIER déjà documentée dans la famille.

- **Christian MONTJOL-HÉRY** (grand-père maternel) :
  - Était très proche de la famille de Christine, qui venait chaque été à Jouques avec lui pour récupérer Dominique et Fanette.
  - Son père Émile (arrière-grand-père de Mathieu) était coiffeur du gotha, inventeur (casque à cheveux, permanente, etc.), aurait coiffé la mère de la reine d'Angleterre.

- **Dominique, Florence, Anne** (filles de Fanette) :
  - Dominique et Christine étaient du même âge, Florence du même âge que le frère de Christine.
  - Christine n'a plus revu la famille depuis la mort de Christian.

- **Divers** :
  - Christine détient ou a détenu des photos anciennes, des documents sur la guerre (dont certains détruits), des brevets d'invention d'Émile, un parchemin signé d'un pape au nom de Zoé, des collections de livres sur l'histoire des religions.
  - Elle évoque aussi la présence de Templiers dans la famille, la transmission de souvenirs et d'objets, et des anecdotes sur les séjours à Jouques et Nice.

Via Messenger, 11/08/2023 :
- **Emile MONTJOL** (arrière-grand-père maternel) :
  Christine retrouve sur internet (INPI) 30 brevets déposés par Emile et envoie à Mathieu les liens. Elle présente Emile comme étant son grand-oncle.

Via Messenger, 26-27/07/2026 :
- **Zoé HERY** : Concernant l'ordre dit des Templiers, Christine dit "Comme il y avait des noms de code... je me souviens de 2 noms Enver Totibacchi et sa soeur Sevère. C'était eux qui ont pris la place de Zoé. Ils habitaient et sont enterrés à Caunes Minervois. Ils n'avaient pas d'enfants ni l'un ni l'autre. Enver et Severe etaient des enfants d'un tsar tartare sauvés lors d'un coup d'état dans les années 1915"
Concernant les cimetières de Saint-Remy : "Oui Christian est à l'ancien et elle au nouveau. Elle disait qu'un jour les terres se mélangeraient et qu'ils se retrouveraient".

Via Messenger, 30/07/2026 :
- **Zoé HERY** : Christine dit "Il y a quelqu'un qui devait être important aussi. C'est le couple Robert et "Poulay" BELLANGER. Il fut le dernier locataire du Fort de Bregançon. J'ai vu aussi, chez Manouche dans sa bibliothèque une photo d'elle avec les princes des Omeyyades. Elle m'en a toujours parlé mais je ne m'en souviens pas plus. (...) Elle y est habillée en arabe avec un turban. (...)"

Ces témoignages, bien que parfois invérifiables ou teintés de subjectivité, enrichissent la mémoire familiale sur la dimension ésotérique, résistante et inventive de la branche maternelle. Ils sont à croiser avec d'autres sources et à prendre avec prudence.

##### Arbre généalogique — Sosa (5 générations ascendantes)
Système Sosa-Stradonitz. Sosa 1 = Mathieu. Sosa 2 = père, 3 = mère, 4 = grand-père paternel, etc. Surnoms entre parenthèses.

**Génération 1**

| Sosa | Personne | Naissance | Décès | Conjoint(s) | Union | Profession |
|---|---|---|---|---|---|---|
| 1 | **Mathieu, Christian, Jean CHARREYRE** | 03/09/1976, Paris | — | Anne-Sophie LESAGE-MÜNCH | 08/08/2008, Paris | Informaticien & Photographe |

**Génération 2**

| Sosa | Personne | Naissance | Décès | Conjoint(s) | Union | Profession |
|---|---|---|---|---|---|---|
| 2 | **Henri, Jean, Louis CHARREYRE** | 25/10/1944, Paris | 19/05/2017, Paris (72 ans) | Anne MONTJOL | 16/06/1969, Versailles | Gynécologue-Obstétricien |
| 3 | **Anne, Nicole MONTJOL** | 06/11/1944, Aix-en-Provence | 03/02/2023, Paris (78 ans) | Henri CHARREYRE | 16/06/1969, Versailles | Médecin |

**Génération 3**

| Sosa | Personne | Naissance | Décès | Conjoint(s) | Union(s) | Profession |
|---|---|---|---|---|---|---|
| 4 | **Jean, Louis CHARREYRE** | 08/07/1907, Les Mureaux | 18/12/1985, Le Mans (78 ans) | 1) Geneviève CHRISTOPHE ; 2) Yvonne De BREYNES | 1) 20/06/1935 Paris ; 2) 13/12/1966 Nice | Pharmacien |
| 5 | **Geneviève, Marthe, Eugénie CHRISTOPHE** | 26/09/1907, Paris | 05/10/1963, Paris (56 ans) | Jean CHARREYRE | 20/06/1935, Paris | Docteur en Pharmacie |
| 6 | **Christian, Johnson, Paul MONTJOL-HÉRY** | 01/07/1919, Aix-les-Bains | 28/07/1969, Versailles (50 ans) | 1) Fanette SICARD | 1) 27/04/1944, Aix-en-Provence | Chauffeur / Aventurier / Secrétaire Général CCAM |
| 7 | **Fanette, Mathilde, Honorine SICARD** ("Fa") | 28/12/1921, Aix-en-Provence | 10/12/2002, Aix-en-Provence (80 ans) | 1) Christian MONTJOL-HÉRY ; 2) Raymond BOIZARD | 1) 27/04/1944 Aix ; 2) 10/03/1972 Paris | Professeur de Français |

**Génération 4**

| Sosa | Personne | Naissance | Décès | Conjoint(s) | Union | Profession |
|---|---|---|---|---|---|---|
| 8 | **Jean, Benoît CHARREYRE** | 04/10/1872, Saillant (Puy-de-Dôme) | 04/07/1942, Carrouges (Orne, 69 ans) | Marie, Victorine ROBIN | 08/01/1906, Paris | Pharmacien |
| 9 | **Marie, Victorine ROBIN** | 11/06/1881, Paris | 27/11/1977, Carrouges (96 ans) | Jean CHARREYRE | 08/01/1906, Paris | Sans profession |
| 10 | **Eugène, Adolphe CHRISTOPHE** | 26/06/1867, Paris | 04/07/1960, L'Aigle (Orne, 93 ans) | Marthe, Louise BARBÉ | 09/08/1904, Paris | Pharmacien de 1re classe |
| 11 | **Marthe, Louise BARBÉ** | 30/07/1878, Lignières-la-Doucelle (Mayenne) | 1948 (~70 ans) | Eugène CHRISTOPHE | 09/08/1904, Paris | Sans profession |
| 12 | **Émile, Eugène, Joseph MONTJOL** | 04/05/1885, Nîmes | inconnu | Zoé, Julie HÉRY | 10/09/1918, Nîmes | Coiffeur |
| 13 | **Zoé, Julie, Anne, Georges HÉRY** | 11/04/1898, Oran | 06/12/1980, Nice | 1) Émile MONTJOL ; 2) Albert LOUDES | 1) 10/09/1918 Nîmes ; 2) 25/10/1937 | Ecrivaine |
| 14 | **Émile, Augustin, Alexandre SICARD** ("Papoune") | 20/12/1890, Marseille | 23/04/1958, Aix-en-Provence (67 ans) | Marie-Thérèse BAUDOIN-THUS | 07/08/1919, Jouques | Médecin |
| 15 | **Marie, Thérèse, Charlotte, Louise BAUDOIN-THUS** ("Moumou" ou "Mamoune", "TOUN", "Suitoun") | 05/09/1899, Aix-en-Provence | 20/11/1991, Boulogne-Billancourt (92 ans) | Émile SICARD | 07/08/1919, Jouques | Santonnière |

**Génération 5**

| Sosa | Personne | Naissance | Décès | Conjoint(s) | Union(s) | Profession |
|---|---|---|---|---|---|---|
| 16 | **Augustin CHARREYRE** | 29/07/1831, Saillant (Puy-de-Dôme) | 02/09/1896, Saillant (65 ans) | 1) Marie-Antoinette TIXIER ; 2) Marie-Antoinette BERNARD | 1) 16/11/1863 Saillant ; 2) 19/10/1867 Saillant | Cultivateur |
| 17 | **Marie, Antoinette BERNARD** | 12/12/1837, Saillant | 16/08/1874, Saillant (36 ans) | Augustin CHARREYRE | 19/10/1867, Saillant | — |
| 18 | **Achille, Marie ROBIN** | 30/07/1848, Paris | 19/02/1903, Paris (54 ans) | Françoise, Eugénie MOLARD | 13/05/1879, Paris | Pâtissier |
| 19 | **Françoise, Eugénie MOLARD** | 13/08/1858, Chartres | 12/06/1935 (76 ans) | Achille ROBIN | 13/05/1879, Paris | — |
| 20 | **Victor CHRISTOPHE** | 07/06/1822, Saint-Martin-L'Aiguillon (Orne) | inconnu | Anne-Angélique ALEXANDRE | 19/02/1857, Paris (12e anc.) | Marchand de volailles |
| 21 | **Anne-Angélique, Eugénie ALEXANDRE** | 31/07/1832, La Retoudière — Joué-du-Bois (Orne) | 04/12/1900, Carrouges (68 ans) | Victor CHRISTOPHE | 19/02/1857, Paris (12e anc.) | Marchande de volailles |
| 22 | **Vital, François BARBÉ** | 14/08/1847, Lignières-la-Doucelle (Mayenne) | 15/11/1919, Lignières-la-Doucelle (72 ans) | Philomène, Marie BAUDOIN | 23/06/1874, Lignières-la-Doucelle | Maréchal / Charpentier / Cultivateur |
| 23 | **Philomène, Marie BAUDOIN** | 15/01/1855, Saint-Cyr-en-Pail (Mayenne) | 29/07/1929, Paris 6e (74 ans) | Vital BARBÉ | 23/06/1874, Lignières-la-Doucelle | Cultivatrice |
| 24 | **Paul, Louis MONTJOL** | 07/10/1858, Saint-Julien-de-Peyrolas | 06/04/1907, Nîmes (48 ans) | Elisa BOLZE | 29/06/1892, Nîmes | Coiffeur |
| 25 | **Elisa BOLZE** | 15/02/1859, Nîmes | inconnu | Paul MONTJOL | 29/06/1892, Nîmes | Sans profession |
| 26 | **Joseph HÉRY** | 29/05/1850, Mascara (Algérie) | inconnu | Marguerite Amélie VIDAL | 11/09/1880, Mascara | Cultivateur |
| 27 | **Marguerite Amélie VIDAL** | 18/08/1860, Mascara (Algérie) | inconnu | Joseph HÉRY | 11/09/1880, Mascara | Sans profession |
| 28 | **Félix, Fernand SICARD** | 05/12/1847, Saint-Rémy-de-Provence | 25/03/1921, Saint-Rémy-de-Provence (73 ans) | 1) Françoise ARBIFEUILLE ; 2) Mathilde VIGNEAU | 1) 19/01/1881 Aix ; 2) 26/02/1890 Saint-Chamas | Vétérinaire Sanitaire |
| 29 | **Mathilde, Claire, Anastasie VIGNEAU** | 18/09/1858, Aix-en-Provence | 10/05/1913, Marseille (54 ans) | 1) André AGARB ; 2) Félix SICARD | 1) 27/04/1878 Marseille ; 2) 26/02/1890 Saint-Chamas | Institutrice |
| 30 | **Marius, Amédée, Louis BAUDOIN-THUS** | 18/11/1872, Paris | inconnu | 1) Marie-Thérèse SCOLARD ("Grand-Mine") ; 2) Louise BOUCHENOT | 1) 29/10/1896 Jouques | Rentier |
| 31 | **Marie-Thérèse, Henriette, Charlotte, Louise SCOLARD** ("Grand-Mine") | 07/11/1875, Duclair | vers 1972, Aix-en-Provence (~97 ans) | Marius BAUDOIN-THUS | 29/10/1896, Jouques | Couturière |

##### Successions
##### Succession du Dr Henri CHARREYRE (2017)

**Contexte**

Monsieur Henri Jean Louis CHARREYRE, docteur en médecine, retraité, né le 25 octobre 1944 à PARIS 6ème arrondissement (75006), est décédé le 19 mai 2017 à PARIS 14ème arrondissement (75014), à l'hôpital Sainte-Anne.

Il était l'époux de Madame Anne Nicole MONTJOL (née le 6 novembre 1944 à AIX-EN-PROVENCE), domiciliés ensemble au 44 rue de la Faisanderie, PARIS 16ème arrondissement (75116).

Le régime matrimonial était la séparation de biens pure et simple (articles 1536 et suivants du Code civil), défini par le contrat de mariage reçu par Maître LECOMTE, notaire à CARROUGES (61320), le 16 juin 1969, célébré à la mairie de VERSAILLES  (78000) le 24 juin 1969. Ce régime n'a jamais fait l'objet de modification.

Aucun testament ni disposition de dernières volontés n'est officielement connu.

**Acte de notoriété**

Reçu le 25 octobre 2017 en l'Office Notarial de Maître Christophe MOUILLON (SCP Véronique SCOGNAMILLO et Christophe MOUILLON, notaires associés), 17, rue de la Ville l'Évêque, 75008 PARIS — Tél. : 01 42 65 00 90.

**Dévolution successorale**

***Conjoint survivant***

Madame Anne Nicole MONTJOL, veuve, retraitée, domiciliée 44 rue de la Faisanderie, PARIS 16ème (75116). Née à AIX-EN-PROVENCE (13100) le 6 novembre 1944.

Séparée de biens, elle est bénéficiaire légale (article 757 du Code civil), à son choix exclusif :
- soit du quart en toute propriété de l'universalité des biens et droits mobiliers et immobiliers composant la succession,
- soit de l'usufruit de l'universalité des biens et droits mobiliers et immobiliers existants au jour de l'ouverture de la succession.

***Héritier réservataire***

Monsieur Mathieu Christian Jean CHARREYRE (Mathieu), photographe artistique, domicilié à PARIS 17ème arrondissement (75017), 3 villa Jacquemont. Né à PARIS 13ème arrondissement (75013) le 3 septembre 1976.

Célibataire. Non lié par un pacte civil de solidarité (à la date du 25 octobre 2017).

Fils unique issu de l'union Henri CHARREYRE / Anne Nicole MONTJOL. Habile à se dire et porter héritier pour le tout, sauf à tenir compte des droits du conjoint survivant.

**Actif successoral (véhicule)**

La personne décédée possédait un véhicule automobile :
- **Marque** : MERCEDES
- **Modèle** : 2010 1B11
- **Puissance fiscale** : 8 CV
- **Immatriculation** : 231 KAC 75
- **Date de première mise en circulation** : 30 juillet 1992
- Immatriculée à la préfecture de PARIS au nom de Monsieur Henri CHARREYRE le 30 juillet 1992.

##### Succession du Docteur Anne CHARREYRE née MONTJOL (2023-2024)

**Contexte**

Madame Anne Nicole MONTJOL, docteur en médecine, retraitée, née le 6 novembre 1944 à AIX-EN-PROVENCE (13100), est décédée le 3 février 2023 à PARIS 16ème arrondissement (75116), à son domicile du 44 rue de la Faisanderie.

Veuve de Monsieur Henri Jean Louis CHARREYRE (décédé le 19 mai 2017), non remariée, non liée par un pacte civil de solidarité. De nationalité française.

**Testament olographe (21 juin 1989)**

Aux termes d'un testament olographe rédigé à PARIS le 21 juin 1989, Anne CHARREYRE née MONTJOL avait désigné sa mère Fanette BOIZARD et ses soeurs Florence VIEUVILLE et Dominique VILLIERS comme tutrices de son fils Mathieu en cas de décès ou de coma irréversible, avec legs de l'intégralité de ses biens à Mathieu à sa majorité (fixée à 21 ans).

Ce testament est sans objet, Mathieu étant majeur et seul héritier légal au moment du décès. Il n'a donc pas été déposé au rang des minutes du notaire.

**Actes notariaux**

Deux actes ont été établis par Maître Pierre LOMINE, Notaire associé de la SCP «VICTOIRES NOTAIRES ASSOCIES», 3 Place des Victoires, PARIS 1er arrondissement :

- **Acte de notoriété** : reçu le 28 mars 2024 (référence 101769202 - PLO/VHE). Inventaire dressé le 7 février 2024, non clôturé à cette date.
- **Attestation immobilière après décès** : reçue le 10 juin 2024 (référence 101769204 - PLO/VHE). Mathieu CHARREYRE a signé à PARIS le 10 juin 2024.

**Dévolution successorale**

***Héritier unique***

Monsieur Mathieu Christian Jean CHARREYRE, photographe artistique, domicilié au 44 rue de la Faisanderie, PARIS 16ème arrondissement (75116). Né à PARIS 13ème arrondissement (75013) le 3 septembre 1976. Célibataire. Non lié par un pacte civil de solidarité. De nationalité française.

Fils unique issu de l'union Anne MONTJOL / Henri CHARREYRE (prédécédé).

**Droits recueillis : la totalité (1/1) en pleine propriété.**

Mathieu a accepté purement et simplement la succession.

**Actif immobilier transmis**

***Article 1 — Appartement, 44 rue de la Faisanderie, PARIS 16ème (75116)***

- **Lot** : n°45 — Appartement rez-de-chaussée côté rue (entrée, salon, 2 chambres, 2
  salles de bains, cuisine, WC, débarras) + cave n°26 (sous-sol).
- **Quote-part transmise** : 616/850ème en pleine propriété.
- **Quote-parts des parties communes générales** : 40/1003èmes.
- **Cadastre** : Section EE, n°16 — Surface : 7 a 26 ca.
- **Évaluation bien** : 690 000 € — **Valeur transmise : 500 000 €**
- **Origine** : Acquis par Henri et Anne CHARREYRE le 4 septembre 1981 auprès de Monsieur Moïse dit Maurice TIKTINER (industriel, né à Krementchoug, Russie) pour 850 000 Francs, avec prêt BNP. Publié au SPF Paris 8 le 5 février 1982. À la succession d'Henri CHARREYRE (2017), Anne avait opté pour l'usufruit universel (Mathieu recevant la nue-propriété). Ces droits d'usufruit se sont éteints au décès d'Anne le 3 février 2023, consolidant la pleine propriété sur Mathieu.

***Article 2 — Cabinet médical, 145 rue de Longchamp, PARIS 16ème (75116)***

- **Lots** : n°36 (rez-de-chaussée : 1 pièce + cuisine) + n°38 (sous-sol : réduit/placard).
- **Quote-part transmise** : 1/2 en pleine propriété.
- **Quote-parts des parties communes générales** : 28/1030èmes + 1/1030ème.
- **Cadastre** : Section ED, n°44 — Surface : 1 a 91 ca.
- **Évaluation bien** : 220 000 € — **Valeur transmise : 110 000 €**
- **Origine** : Acquis conjointement par Henri et Anne CHARREYRE le **19 juin 1987** auprès de Monsieur Jean-Pierre Alain BURDIN pour **175 000 Francs** (et non 340 000 Francs — ce chiffre était erroné), avec prêt Banque Régionale d'Escompte et de Dépôts. Publié au SPF Paris 8 le 29 juillet 1987. Surface réelle : **23,15 m²**. Même mécanique usufruit/nue-propriété à la succession d'Henri (2017), éteinte au décès d'Anne (2023).
- **Note** : Vendu par Mathieu CHARREYRE le **2 février 2024** pour **230 000 € FAI**, afin de financer l'impôt fiscal dû au décès de sa mère. Acquéreurs : **Julien Alexandre DUBOIS** (avocat, né le 28 juillet 1986 à Neuilly-sur-Seine, célibataire, de nationalité française) et **Sophia SHAROEVA** (chargée d'affaires), tous deux domiciliés **11 rue de la Faisanderie, 75116 Paris** — soit à quelques mètres du domicile de Mathieu (n°44 de la même rue).

***Article 3 — Studio, 3 Villa Jacquemont, PARIS 17ème (75017)***

- **Lots** : n°1 (rez-de-chaussée bâtiment A, 1ère porte gauche : entrée, salle à manger, cuisine, salle de bains avec WC) + n°35 (cave n°13 au sous-sol).
- **Quote-part transmise** : 85/100ème en pleine propriété.
- **Quote-parts des parties communes générales** : 38/1000èmes + 1/1000ème.
- **Cadastre** : Section DK, n°80 — Surface : 1 a 44 ca.
- **Évaluation bien** : 140 000 € — **Valeur transmise : 119 000 €**
- **Origine** : Acquis par Henri (15%) et Anne (85%) CHARREYRE le 16 février 1995 auprès de Monsieur Laurent HOUSSAIS pour 300 000 Francs. Publié au SPF Paris 9 le 5 avril 1995. Même mécanique usufruit/nue-propriété à la succession d'Henri (2017), éteinte au décès d'Anne (2023).
- **Note** : Mathieu avait déjà hérité des 15% d'Henri. Il détient désormais 100% du studio. Le 19 juin 2024, il a légué le studio à sa fille Ambre, en conservant l'usufruit. Entièrement rénové entre mars et juillet 2025 (travaux > 25 000 €), loué en AirBnB sous le nom "La Villa Le Reliquaire" depuis septembre 2025. Evaluation du bien après travaux : 240 000 €.

***Article 4 — Domaine Saint-Antonin, Route de Vauvenargues, JOUQUES (13490)***

- **Désignation** : Propriété rurale "Domaine de Saint-Antonin" (Jouques, plus l'annexe de Meyrargues). Le Grand Vallon n'en fait plus partie depuis le partage du 29 avril 2005. Maison principale (RdC + 2 étages + grenier), logement de gardien (RdC + étage), bâtiments d'exploitation, terres cultivées, friches, bois.
- **Propriétaire principal** : Mathieu CHARREYRE.
- **Quote-part transmise** : 1/2 en pleine propriété (l'autre moitié appartenant initialement à Madame Dominique MONTJOL, tante maternelle de Mathieu, ex-épouse VILLIERS — décédée le 25 mars 2009 ; sa part est passée à ses enfants VILLIERS).
- **Mise à jour cadastrale** : 19 juin 2024.
- **Surface cadastrale totale enregistrée** : 103 ha 88 a 35 ca, incluant 55 parcelles à Jouques et 6 parcelles à Meyrargues.
  - Jouques : 89 ha 28 a 24 ca (parcelles Section D, lieux-dits : La Tour, Saint-Antonin, Chante-Merles, La Payanne).
  - Meyrargues : 14 ha 60 a 11 ca (parcelles Section E, lieux-dits : Saint Claude, Le Lauvas).
- **Liste des parcelles cadastrales du Domaine Saint-Antonin dans l'héritage MONTJOL-CHARREYRE (en 2024)** :
  - **Village de Meyrargues**
    - Section E n°0239, Lieudit Saint Claude, 1 ha 32 a 40 ca, nature Taillis
    - Section E n°0443, Lieudit Le Lauvas, 0 ha 11 a 64 ca, nature Terre
    - Section E n°0454, Lieudit Le Lauvas, 0 ha 43 a 60 ca, nature Taillis
    - Section E n°0457, Lieudit Le Lauvas, 4 ha 80 a 00 ca, nature Taillis
    - Section E n°0461, Lieudit Le Lauvas, 0 ha 00 a 47 ca, nature Lande
    - Section E n°0464, Lieudit Le Lauvas, 7 ha 92 a 00 ca, nature Taillis
  - **Village de Jouques**
    - Section D n°0077, Lieudit La Tour, 0 ha 30 a 80 ca, nature Bois
    - Section D n°0078, Lieudit La Tour, 0 ha 01 a 50 ca, nature Eaux
    - Section D n°0079, Lieudit La Tour, 0 ha 00 a 28 ca, nature Sol
    - Section D n°0080, Lieudit La Tour, 0 ha 45 a 27 ca, nature Bois
    - Section D n°0081, Lieudit Saint-Antonin, 0 ha 58 a 29 ca, nature Terre
    - Section D n°0082, Lieudit Saint-Antonin, 0 ha 25 a 14 ca, nature Bois
    - Section D n°0083, Lieudit Saint-Antonin, 0 ha 41 a 95 ca, nature Bois
    - Section D n°0084, Lieudit Saint-Antonin, 4 ha 39 a 80 ca, nature Terre Vigne
    - Section D n°0085, Lieudit Saint-Antonin, 0 ha 12 a 20 ca, nature Bois
    - Section D n°0086, Lieudit Saint-Antonin, 0 ha 44 a 00 ca, nature Sol
    - Section D n°0087, Lieudit Saint-Antonin, 0 ha 35 a 50 ca, nature Bois
    - Section D n°0088, Lieudit Saint-Antonin, 0 ha 13 a 52 ca, nature Bois
    - Section D n°0089, Lieudit Saint-Antonin, 0 ha 90 a 00 ca, nature Terre
    - Section D n°0090, Lieudit Saint-Antonin, 0 ha 14 a 60 ca, nature Terre d'agrément
    - Section D n°0091, Lieudit Saint-Antonin, 0 ha 07 a 60 ca, nature Bois
    - Section D n°0092, Lieudit Saint-Antonin, 0 ha 49 a 20 ca, nature Lande
    - Section D n°0093, Lieudit Saint-Antonin, 0 ha 29 a 80 ca, nature Bois
    - Section D n°0100, Lieudit Saint-Antonin, 0 ha 47 a 40 ca, nature Terre
    - Section D n°0101, Lieudit Saint-Antonin, 0 ha 08 a 10 ca, nature Bois
    - Section D n°0102, Lieudit Saint-Antonin, 0 ha 03 a 72 ca, nature Bois
    - Section D n°0103, Lieudit Saint-Antonin, 0 ha 23 a 27 ca, nature Bois
    - Section D n°0104, Lieudit Saint-Antonin, 2 ha 23 a 20 ca, nature Terre
    - Section D n°0105, Lieudit Saint-Antonin, 0 ha 70 a 30 ca, nature Bois
    - Section D n°0106, Lieudit Saint-Antonin, 0 ha 10 a 90 ca, nature Bois
    - Section D n°0107, Lieudit Saint-Antonin, 0 ha 00 a 39 ca, nature Sol
    - Section D n°0108, Lieudit Saint-Antonin, 0 ha 73 a 92 ca, nature Vigne Bois
    - Section D n°0109, Lieudit Saint-Antonin, 0 ha 06 a 85 ca, nature Bois
    - Section D n°0110, Lieudit Saint-Antonin, 0 ha 24 a 70 ca, nature Bois
    - Section D n°0111, Lieudit Saint-Antonin, 0 ha 32 a 08 ca, nature Terre
    - Section D n°0112, Lieudit Saint-Antonin, 2 ha 13 a 40 ca, nature Bois
    - Section D n°0113, Lieudit Saint-Antonin, 0 ha 16 a 44 ca, nature Bois
    - Section D n°0115, Lieudit Saint-Antonin, 1 ha 35 a 00 ca, nature Bois
    - Section D n°0116, Lieudit Saint-Antonin, 0 ha 07 a 84 ca, nature Bois
    - Section D n°0121, Lieudit Saint-Antonin, 1 ha 93 a 10 ca, nature Bois
    - Section D n°0122, Lieudit Saint-Antonin, 2 ha 75 a 96 ca, nature Bois
    - Section D n°0123, Lieudit Saint-Antonin, 0 ha 80 a 60 ca, nature Bois
    - Section D n°0124, Lieudit Saint-Antonin, 0 ha 15 a 46 ca, nature Bois
    - Section D n°0136, Lieudit Chante-Merles, 0 ha 17 a 66 ca, nature Bois
    - Section D n°0137, Lieudit Chante-Merles, 1 ha 36 a 10 ca, nature Terre Bois
    - Section D n°0138, Lieudit Chante-Merles, 1 ha 91 a 90 ca, nature Bois
    - Section D n°0139, Lieudit Chante-Merles, 0 ha 57 a 49 ca, nature Bois
    - Section D n°0140, Lieudit Chante-Merles, 0 ha 03 a 70 ca, nature Bois
    - Section D n°0142, Lieudit Chante-Merles, 0 ha 11 a 10 ca, nature Bois
    - Section D n°0143, Lieudit Chante-Merles, 0 ha 53 a 10 ca, nature Bois
    - Section D n°0144, Lieudit Chante-Merles, 0 ha 57 a 60 ca, nature Terre
    - Section D n°0145, Lieudit Chante-Merles, 0 ha 31 a 50 ca, nature Bois
    - Section D n°0146, Lieudit Chante-Merles, 0 ha 22 a 02 ca, nature Bois
    - Section D n°0159, Lieudit La Payanne, 28 ha 87 a 70 ca, nature Bois
    - Section D n°0165, Lieudit La Payanne, 0 ha 26 a 64 ca, nature Bois
    - Section D n°0166, Lieudit La Payanne, 0 ha 11 a 37 ca, nature Bois
    - Section D n°0167, Lieudit La Payanne, 0 ha 36 a 85 ca, nature Bois
    - Section D n°0664, Lieudit Saint-Antonin, 0 ha 55 a 28 ca, nature Terre
    - Section D n°0684, Lieudit Saint-Antonin, 0 ha 19 a 03 ca, nature Terre
    - Section D n°0818, Lieudit Saint-Antonin, 27 ha 42 a 66 ca, nature Bois
    - Section D n°0820, Lieudit La Payanne, 1 ha 64 a 46 ca, nature Eaux
- **Évaluation bien** : 420 000 € — **Valeur transmise : 210 000 €**
- **Origine** : Anne CHARREYRE a reçu cette moitié indivise par partage (acte Maître SCOGNAMILLO, 29 avril 2005, publié SPF Aix-en-Provence 1 le 9 juin 2005) après le décès de sa mère Fanette BOIZARD née SICARD (décédée à AIX-EN-PROVENCE le 10 décembre 2002). Fanette avait elle-même hérité du Domaine de sa propre mère, Madame Marie Thérèse Charlotte Louise BAUDOUIN-THUS, veuve de Monsieur Emile Augustin Alexandre SICARD (décédée à BOULOGNE-BILLANCOURT le 20 novembre 1991). La succession BOIZARD avait été partagée entre les trois filles de Fanette BOIZARD née SICARD : Anne CHARREYRE (née MONTJOL), Florence VIEUVILLE (née MONTJOL) et Dominique VILLIERS (née MONTJOL).

**Situation hypothécaire**

Aucune inscription ni prénotation sur l'ensemble des quatre biens, selon états hypothécaires
obtenus au 3 août 2023.

**Lignée de transmission du Domaine Saint-Antonin (branche maternelle)**

Pour mémoire, la chaîne de transmission de la moitié du Domaine est la suivante :
- Annibal THUS (1er propriétaire - 26 septembre 1636, par legs du Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier, Viguier de Marseille)
- Sébastian THUS (2e propriétaire - frère - vers 1644/1645)
- Nicolas THUS (3e propriétaire - fils - vers 1650)
- Antoine THUS (4e propriétaire - fils - date inconnue)
- Marguerite THUS (5e propriétaire - fille - vers 1732)
- Jean-Baptiste THUS (6e propriétaire - fils - 1774)
- Jean-Baptiste Joseph Marie Augustin Mélite THUS (7e propriétaire - fils - 1801)
- Amédée François Marie THUS (8e propriétaire - fils - 1844)
- Jean-Marie Étienne LEYDIER (9e propriétaire - par tutelle du jeune Marius BAUDOIN-THUS - 1878 ou 1880)
- Marius Amédée Louis BAUDOIN-THUS (10e propriétaire - fils, héritier après majorité - 1885)
- Marie-Thérèse Charlotte Louise BAUDOIN-THUS épouse puis veuve SICARD (11e propriétaire - fille - avant 1972)
- Fanette Mathilde Honorine SICARD épouse BOIZARD (12e propriétaire - fille unique - 1991)
- Anne Nicole Jacqueline MONTJOL épouse CHARREYRE (13e propriétaire - fille, héritière par partage 2005)
- Mathieu Christian Jean CHARREYRE (14e propriétaire - fils unique - 2023)
- Ambre Alfreda Anne CHARREYRE-LESAGE (15e propriétaire - fille unique -2024).

#### Animaux domestiques
La ménagerie : 2 chats (Spotty, Elvira) et un chien Luna (née 01/08/2018). Ankou est décédée le 27/11/2026 à 6 h aux Vétos Parisiens. Morticia est décédée le 23 Juillet 2026 à Saint-Antonin des suite de son cancer. Sabbath est décédée le 27 mars 2026 à 11h45 à la clinique Les Vétos Parisiens (145 rue de la Pompe, 75116 Paris), d'une insuffisance rénale après une hospitalisation depuis le samedi 21 mars 2026. Sabbath et Belzébuth étaient les deux chats du coeur d'AnSo, elle les adorait l'un et l'autre. Perdre Sabbath ce 27 mars 2026, après avoir déjà perdu Belze le 30 septembre 2023, est une double peine pour elle. Luna a été sauvée à plusieurs reprises par Mathieu : Dès fin 2020 (en démontrant à Jonathan RABINO qu'elle n'était pas dangereuse, et en la repêchant deux fois de la piscine du Domaine), puis définitivement en 2024 après la tragédie (Jonathan RABINO ("Jo"), ancien chevrier et second maître de Luna, a causé cette tragédie le 21/06/2024 : Drogué et bourré après une fête de la Musique 2024, il a tué accidentellement sa compagne Julie ALLEGRO (mère de leur fils Noah) en rentrant de Vauvenargues. Leur camionnette s'est encastrée dans un arbre près du Domaine ; Julie est morte sur le coup, et il a fallu 5 heures aux pompiers pour la sortir. Jonathan a été emprisonné au centre pénitentiaire d'Aix-Luynes pour homicide involontaire (2 ans)).
Ces animaux reflètent un goût pour le fantastique et le rock. Les noms des chats (Ankou, Sabbath, Morticia, Spotty, Elvira) évoquent le gothique, le fantastique et le métal (Sabbath comme Black Sabbath).

**Tonin** (~milieu années 1980 – date de décès inconnue) : Chat tigré de gouttière, poils courts (silhouette proche d'Ankou), sauvé dans les champs du Domaine Saint-Antonin par l'arrière-grand-mère maternelle de Mathieu, Marie Thérèse BAUDOUIN-THUS (mère de Fanette BOIZARD née SICARD), qui le nourrissait exclusivement de croissants. Ramené à Paris par la famille CHARREYRE alors que Mathieu était enfant (rue de la Faisanderie) et que le chat avait à peine un an. Nommé "Tonin" en référence au Domaine Saint-Antonin. Très sociable : il accompagnait la famille partout, en hôtels, trains et voitures. Décédé à une date inconnue.

**Indy de la Clapiotte CHARREYROISE** (vers 2000 – 04/08/2011) : Chat de gouttière noir et blanc, adopté vers 2001 à l'association «L'École du Chat Libre» (17e arrondissement de Paris) avec Laetitia LAMY. Baptisé «Indy de la Clapiotte CHARREYROISE» en référence humoristique au film «La Cité de la Peur» des Nuls («clapiotte» étant un terme du film). Très gentil. Suivi à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris). Le 20/12/2010, opéré d'une tumeur au cou consécutive aux vaccins répétés ; opération et chimiothérapie intégralement prises en charge par Henri CHARREYRE. Décédé (euthanasié) le 04/08/2011, à l'âge de 11 ans. Ses cendres ont été dispersées autour de la Chapelle du Domaine Saint-Antonin ; l'urne est conservée dans le bureau du Domaine.

**Belzébuth** (surnommé "Belze", né vers 2007 – 30/09/2023) : Chat de gouttière, pelage noir légèrement mat, avec une médaille de poils blancs sous le cou et une autre en haut du ventre. Belze avait été donné à AnSo par une amie d'un petit boulot, quelque temps avant qu'elle rencontre Mathieu (8 août 2008) — il avait alors environ un an, un an et demi. Il est donc entré dans le foyer avec AnSo, avant même que Mathieu et elle ne se mettent ensemble (dans son studio du 3 rue Saint-Charles, Paris 15). Belze était LE chat d'AnSo — elle l'adorait profondément. Le 25 septembre 2023, Mathieu, AnSo et Ambre sont rentrés en urgence du Domaine Saint-Antonin car Belze n'allait pas bien du tout et ne voyait plus rien. Il est décédé le 30 septembre 2023 à 19h45, devant la cheminée du salon de la rue de la Faisanderie, en présence de Mathieu, AnSo et Ambre. Mort très douloureuse. Mathieu pense qu'il a été empoisonné. Ses cendres ont été dispersées autour de la Chapelle du Domaine Saint-Antonin ; l'urne est conservée dans le bureau du Domaine.

**Zuul** (né vers 2010, récupéré le 21/08/2011 – 11/12/2020) : Chat de gouttière au très beau pelage noir brillant uni. Anciennement "Fripouille", chat d'une voisine gardienne d'immeuble portugaise rue Lemercier (près de la Villa Jacquemont, 75017), laissé dehors lors de son départ au Portugal. Rebaptisé Zuul en référence à SOS Fantômes (Zuul, le chien-gardien de la Porte). Père de Morticia (avec Ankou) et de Kali (avec Sabbath). Décédé le 11/12/2020 à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris). Mathieu pense qu'il a lui aussi été empoisonné au Domaine Saint-Antonin, comme Belzébuth plus tard. Cendres dispersées autour de la Chapelle du Domaine Saint-Antonin ; urne conservée dans le bureau du Domaine.

**Sabbath** (récupérée le 18/02/2010, à un ou deux mois – 27/03/2026) : Chatte de gouttière noire, avec une médaille de poils blancs entre les pattes avant. Récupérée alors qu'elle avait à peine un ou deux mois, avec sa soeur Ankou, depuis la portée de la chatte de la mère de Marie ABADIE — grande amie d'AnSo (elles étaient à l'école ensemble, Marie est devenue avocate). Il restait trois chatons vivants de la portée : deux femelles et un mâle. Le troisième, atteint d'une malformation de la colonne vertébrale et incapable de marcher sur ses pattes arrières, a été euthênasé après que Sabbath et Ankou eurent été récupérées.

Sabbath était l'autre chat du coeur d'AnSo — tout comme Belzébuth avant elle. Elle était la confidente d'AnSo. Elle a senti la naissance d'Ambre avant même que les eaux ne se rompent : quelques heures avant l'accouchement, Sabbath a commencé à proteger AnSo en donnant des gifles à quiconque s'approchait — humains comme animaux —, tournant sans cesse autour d'elle. Mathieu et AnSo pensent qu'elle était habitée par un esprit humain. Elle était très intelligente, très douce, et se faisait respecter de tous — humains comme animaux. Luna elle-même avait peur d'elle.

En août 2011, une voisine rue Lemercier (près de la Villa Jacquemont) — gardienne d'immeuble, portugaise — partait "au bled" en laissant son chat dehors en se disant "elle verra bien s'il revient à mon retour". Le chat s'appelait Fripouille, avait à peine un an. Comme c'était insupportable, Mathieu et AnSo l'ont récupéré avec l'accord de la propriétaire, qui s'en fichait. Ils l'ont rebaptisé **Zuul**, en référence à SOS Fantômes (Zuul, le chien-gardien de la Porte). Sabbath en est tombée immédiatement amoureuse. Zuul a aussi cohabité avec Ankou. Ils avaient alors à l'époque : Belzébuth, Ankou, Sabbath et Zuul.

Ankou a eu une portée de 4 chatons le 01/11/2011, dans le studio de la Villa Jacquemont, en présence de Mathieu seul. Ils en ont gardé une : **Morticia**.
Sabbath a eu une portée de 7 chatons le 05/01/2012, dont un mort-né (trop serré dans son petit ventre), également dans le studio de la Villa Jacquemont. Mathieu était présent, ainsi que Vincent BAUDIN. Ils en ont gardé une : **Kali**.

Kali est décédée le 29/04/2023 à la rue de la Faisanderie, en l'absence de Mathieu et AnSo (petit voyage de 2 jours). Ils s'en veulent de ne pas avoir été là. C'était une chatte très gentille et très réservée.

Sabbath n'était pas une chatte très physique — elle s'était d'ailleurs blessée à la jambe arrière droite en tombant de pas très haut (vers 2021-2023, date exacte incertaine), nécessitant une opération. Elle a aussi été stérilisée le 06/11/2014 à 16h30 à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris). Après le décès de Zuul, Sabbath — qui n'aimait pas rester seule — s'est mis en couple avec Spot, à son grand désespoir. Mais c'était une chatte adorable.

Sabbath elle-même est décédée le 27/03/2026 à 11h45 à la clinique vétérinaire Les Vétos Parisiens, 145 rue de la Pompe, Paris 16e (clinique Victor Hugo), d'une insuffisance rénale. Elle était hospitalisée depuis le samedi 21 mars 2026. Son coeur a lâché; urne conservée dans le bureau du Domaine.

**Ankou** ("Moufette", ou "Le Chat Poney", récupérée le 18/02/2010, à un ou deux mois – 27/11/2026) : Chatte de gouttière tigrée, très poilue, qu'on confond presque avec un Maine Coon au pelage. Soeur de Sabbath, récupérée le même jour, dans la portée de la chatte de la mère de Marie ABADIE. Ankou était la Mère de Morticia (portée du 01/11/2011, père de Morticia : Zuul).
Le 16/11/2026, Mathieu la conduit aux Vétos Parisiens (145 rue de la Pompe, 75116). Elle est très maigre depuis plusieurs semaines et marche mal du train arrière. Le 26/11/2026 à 16 h, il l'y ramène en urgence : Sa température est tombée en dessous de 32 °C. La clinique la met sous chauffeuse, avec un cathéter, et la garde en observation. Elle meurt le 27/11/2026 à 6 h. La clinique prévient Mathieu dans la matinée.

**Morticia** (surnommée "Morti" ou "MortiChat", née le 01/11/2011 au 3 villa Jacquemont, 75017 – 01/11/2011 – 23/07/2026) : Chatte de gouttière aux poils touffus comme sa mère Ankou, robe noire comme son père Zuul, légèrement mat. Née le 01/11/2011, issue de la portée d'Ankou (père : Zuul). Fille de deux des membres fondateurs de la ménagerie. Le vendredi 13 mars 2026 à 13h, consultation d'urgence aux Vétos Parisiens (145 rue de la Pompe, 75116 Paris) pour une grosse tumeur extérieure. Elle a été opérée le lundi 16 mars 2026 (cancer des seins, ablation totale) dans la même clinique — là même où Sabbath sera hospitalisée cinq jours plus tard. Elle est est finalement décédée de son cancer, le 23 Juillet 2026 à environ 10h45 à Saint-Antonin.
Morticia a été enterrée au Domaine Saint-Antonin, derrière la chapelle, dans le parc Emile, en présence de Mathieu, AnSo, Esther MERCIER et Ambre. Il s’agit du premier chat de la ménagerie à être inhumé plutôt qu’incinéré.

**Kali** (surnommée "Kalinette", née ~janvier 2012 au 3 villa Jacquemont, 75017 – 29/04/2023) : Chatte de gouttière, robe noire brillante comme son père Zuul, silhouette fine et délicate. Fille de Sabbath et Zuul, issue de la portée du 05/01/2012 (7 chatons dont 1 mort-né). Très gentille, très réservée. Décédée le 29/04/2023 à la rue de la Faisanderie, en l'absence de Mathieu et AnSo (voyage de 2 jours). Ils s'en veulent de n'avoir pas été présents. Cendres dispersées autour de la Chapelle du Domaine Saint-Antonin ; urne conservée dans le bureau du Domaine.

**Luna** (née 01/08/2018 – en vie) : Grande chienne mi-labrador, mi-beauceron selon Mathieu (certains disent mi-labrador, mi-lévrier ; le carnet de santé mentionne à tort « mi-labrador, mi-husky »). Silhouette d'un grand labrador très fin, très haute sur pattes — debout, elle dépasse le mètre soixante à soixante-dix. Poids entre 40 et 45 kg. Pelage noir, qui commence à blanchir avec l'âge. Chienne abandonnée et battue avant d'arriver chez Jonathan RABINO (surnommé « Joe »), chevrier du Domaine, qui la récupère fin 2020 et devient son second maître.

Le jour même où Joe l'a récupérée, il voulait déjà la faire piquer : elle lui faisait peur, aboyait en bavant. Mathieu lui a démontré qu'elle n'exprimait que de la terreur, pas de l'agressivité. Luna était attachée à un arbre ; il est entré dans l'arc de cercle de sa corde et s'est assis contre l'arbre. Elle est venue poser sa tête sur son bras. Joe a gardé Luna.

Mais Luna s'échappait régulièrement de l'enclos de Joe pour venir rejoindre Mathieu dans la maison, au centre du Domaine. Par deux fois de suite, elle a eu la mauvaise idée de tomber dans la piscine du Domaine, cerclée de grosses pierres de taille, profonde de 2,5 m partout et sans possibilité d'en sortir seule. Mathieu a dû plonger pour la pousser hors de l'eau — Luna, épuisée, tentait même de l'aider en attrapant son bras pour l'aider à son tour à sortir. Elle a répété la même erreur deux fois.

Après la tragédie de juin 2024 (mort de Julie ALLEGRO, Jonathan emprisonné), Isabelle DEL MORAL, mère de Jonathan, procédait à l'inventaire de l'exploitation caprine à vendre — et voulait faire piquer Luna dans la foulée. Mathieu a mis l'AEP (Animaux en Péril, Jouques) dans les pattes d'Isabelle pour bloquer l'euthanasie. L'AEP, qui elle-même trouvait Luna trop impressionnante à gérer, lui a finalement confié la chienne.

Luna adore l'eau — une passion qui ne date pas des piscines du Domaine. Au Bois de Boulogne, elle est incapable de résister au lac et s'y jette systématiquement.
Luna adore courrir. Elle peut atteindre les 60 kms/h !

Luna vit désormais rue de la Faisanderie, vautrée sur le canapé en cuir, où elle passe sa vie à voler les croquettes des chats.

**Spotty** (surnommé "Spot", né le 10 mars 2021 à Peyrolles – en vie) : Mâle roux et blanc, chat de gouttière, très vif et coquin. Sauvage-sauvagé par Ambre lors d'un dîner chez Valérie SEZNEC, voisine du Domaine Saint-Antonin à Jouques, le 16 avril 2021. Valérie, nouvelle arrivante dans le secteur, s'était enrôlée comme nourricière et famille d'accueil bénévole à l'AEP (Animaux en Péril, Jouques) pour se faire bien voir, mais ne connaissait rien aux animaux. Elle avait appelé Mathieu à l'aide car on venait de lui confier ce tout petit mâle non sevré, qui n'avait pas encore un mois. Ce soir-là, Ambre est tombée immédiatement amoureuse du chaton — et ils se sont endormis ensemble, bras dessus pattes dessous. Il était très calme avec elle.

Mathieu l'a récupéré, ce qui n'a pas plu à la présidente de l'AEP, Pierrette DAVET — une femme qui sait tout mieux que tout le monde — qui craignait que Mathieu ne soit pas capable de gérer un chat non stérilisé et non sevré, et qu'il lui fasse faire des portées à tout va. Elle a voulu récupérer le chat de sa fille. Mathieu ne l'a pas laissé faire. C'est Ambre qui a choisi son prénom : Spotty, dit Spot. Il a rejoint la famille le 19 avril 2021 au Domaine Saint-Antonin, à la grande joie d'Ambre.

Spot est vif, très fort physiquement, pas très intellectuel, mais très primaire et instinctif, avec un besoin énorme de câlins. Après le décès de Zuul, Sabbath — qui n'aimait pas rester seule — s'est mis en couple avec lui, à son grand désespoir.

**Elvira** (surnommée "Eva" un temps, née vers février 2022 – en vie) : Chatte européenne grise brillante. Découverte le 23 août 2022 vers 11h30 par Ambre sur le quai de la gare de Meyrargues, où Mathieu, AnSo et Ambre attendaient leur train régional pour une courte halte hôtelière à Marseille. Un employé de la gare l'avait signalée comme une « jeune régulière » présente tous les jours depuis quelques mois. Elle devait avoir environ 6 mois. Ambre et elle ont sympathisé immédiatement.

Mathieu a promis à Ambre qu'à leur retour de Marseille, deux jours plus tard, ils regarderaient si la chatte était encore là. Le 25 août, en revenant de Marseille, la chatte était bien présente. Dès qu'Ambre l'a appelée, elle est sortie des buissons et a couru vers elle — pas farouche avec elle. Mathieu a tenu parole.

Le 26 août 2022 après-midi, accompagné d'un ami, ils ont tenté de la cat-trapper à Meyrargues. Mathieu et l'ami se sont fait « défoncer les mains ». C'est Ambre qui a réussi à l'attraper, sans une égratignure. Ils l'ont ramenée immédiatement à Saint-Antonin. Pierrette DAVET (présidente de l'AEP) a une fois de plus protesté, affirmant que Meyrargues était son secteur et que la chatte devait être confiée à l'AEP pour stérilisation. Mathieu l'a renvoyée dans ses buts.

Le 02/09/2022 aux alentours de 18h, passage à la clinique du Dr Bertrand HOLLANDERS (57 rue des Moines, 75017 Paris) au retour à Paris : diagnostic de leucose féline (FeLV), probablement contractée via sa mère ou sa vie à l'extérieur. Le vétérinaire confirme son âge d'environ 6 mois et précise que, avec de l'attention, elle peut vivre longtemps. Depuis, elle vit séparée des autres chats à la rue de la Faisanderie pour éviter toute contamination.

Fin janvier 2026, opération de stérilisation complète (l'utérus était inflamé) : tout a été retiré. Depuis, elle se porte comme un charme et a pris le double de poids.

C'est Ambre qui l'a nommée : « Eva » était envisagé au départ, mais c'est « Elvira » qui a été retenu.

### Patrimoine Familial
#### Domaine Saint-Antonin
Le Domaine Saint-Antonin, transmis dans la famille depuis 1636, est le coeur de son identité. Acquis le 26 septembre 1636 par Annibal THUS, chanoine de Fréjus, auprès de Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier, Viguier de Marseille, puis légué à son frère cadet Sébastian THUS. 100 hectares actuellement (bien plus à lépoque !), 92% de forêts, avec ouvrages anciens (ponts, tunnel XIXème), sanctuaire animalier (ASPAS, LPO), zone Natura 2000. Reconnu comme zone spéciale de conservation (ZSC), contribuant à la préservation des habitats et espèces animales/végétales. Depuis 2017, hospitalité aux ruches d'apiculteurs pour sauvegarde des abeilles (via Commodat). Depuis 2019, refuge animalier officiel ASPAS et LPO. Bâtiments : bâtisse principale provençale typique, pigeonnier carré daté de 1643 (fleuron du Domaine), chapelle domestique XVIe siècle abritant un ancien caveau, dépendances (bergerie, anciennes écuries, poulailler, clapier à lapins, soue à cochons). Mathieu le gère comme gardien, pas propriétaire jouisseur : prêts en commodat à exploitants autonomes, vision écologique et responsable.

Le conflit d'indivision avec les cousins VILLIERS (depuis 2009) détruit émotionnellement Mathieu, vu comme une violence contre cet héritage vivant.

#### Espace auatique du Domaine Saint-Antonin
Sur le Domaine Saint-Antonin, trois bassins structurent l’espace aquatique, chacun chargé d’histoire et de fonctionnalité.

Le premier, situé sur la terrasse du XIXe siècle face à la maison des maîtres, est un bassin central en pierres dites « Louis XIV », datant du XVIIe siècle. De forme polygonale aux contours chantournés, il mesure environ trois mètres de côté pour une profondeur d'environs trente centimètres. Alimenté par le Canal de Provence (contrat eaux d'arrosage), il arbore en son centre un jet d’eau et, à l’avant, une conque métallique pour les oiseaux, surmontée d’une petite statue sculptée. Un renfoncement arrondi au sol permet d’isoler les poissons lors des nettoyages. Endommagé par le gel et les racines, il a été entièrement restauré en juin 2016 par **Daniel MIRA**, maçon spécialisé en vieilles pierres.
Il fut initialement démonté dans une localité inconnue du pays d’Aix par l’arrière-grand-père de Mathieu, le Dr **Émile SICARD** surnommé **Papoune** par la famille, puis remonté sur ordre de ce dernier dans les années 1930.
Depuis, il reste en eau toute l’année, abritant poissons et plantes aquatiques en culture.

Le second bassin, situé près de la ferme, est un ancien réservoir carré de quatre mètres de côté pour 1,20 mètre de profondeur, soit un volume d’environ dix-neuf mètres cubes.
Dernier maillon avant l’alimentation du lavoir-fontaine du Domaine situé dans la ferme, il faisait partie d’un système aujourd’hui disparu, probablement aménagé lors de la mise en service du Canal du Verdon entre 1865 et 1875. Une vidéo familiale atteste de son usage aussi comme lieu de baignade en 1965.
Entièrement restauré entre juillet 2021 et mai 2022 après qu’un arbre y ait poussé entre 1965 et 2020, il fut enfin remis en eau le 25 mai 2022 par Jean-Michel FRIEDMANN et Mathieu.
Aujourd’hui, il abrite poissons et îlots végétalisés, tandis qu’une pompe solaire assure périodiquement l’oxygénation de l’eau.
Mathieu à renommé cet endroit **La plage**.
Son apport en eau actuel dépend aussi du Canal de Provence (contrat eaux d'arrosage).

Le troisième bassin, surnommé **la Piscine** par la famille, fut construit en 1991 sur ordre de l’arrière-grand-mère maternelle de Mathieu, **Marie-Thérèse Charlotte Louise BAUDOIN-THUS** surnommée **Mamoune** par la famille, et réalisé par **Lucien BOUFFARD**, maçon de Jouques. De forme rectangulaire (7 x 4 x 2,5 mètres, soit environ soixante-dix mètres cubes), il fut creusé au coeur d’un imposant bloc rocheux soutenant la maison, endommageant trois dents de pelleteuse lors des travaux. Ses parpaings des années 1990 crépis sont ornés de pierres de pavement provenant du premier pont du Canal du Verdon, volées partiellement à l’époque et posées en bordure par ordre de sa grand-mère **Fanette Mathilde Honorine SICARD** surnommée **Fa** par la famille.
Il est traité chimiquement à la main par Mathieu.
Son cahier des charges initial, établi par Mamoune, exigeait qu’il permette à Mathieu, alors adolescent, de plonger d’un bout à l’autre sans jamais toucher les parois, justifiant sa profondeur et sa longueur.
Alimenté encore par le Canal de Provence (contrat eaux d'arrosage), il n’est mis en eau qu’en période estivale en raison des coûts et de la complexité de l’entretien (chlore, algicide, floculant, etc.). Mathieu le remplit principalement pour qu’Ambre, sa fille, puisse en profiter.
Pendant l’hiver, un filet noir le recouvre pour éviter l’accumulation de déchets végétaux.

Les ouvrages de l'ancien canal du Verdon situés sur le Domaine (ponts, tunnel et tracés) ont été rachetés en 1981 par **Marie-Thérèse Charlotte Louise BAUDOIN-THUS**, dite **Mamoune**.

##### Commodats et Exploitants du Domaine Saint-Antonin

Depuis plusieurs années, le Domaine Saint-Antonin renoue avec son histoire agricole en privilégiant l'agriculture biologique et les pratiques culturales respectueuses des équilibres naturels. Pour faire revivre cet écosystème riche, Mathieu met à disposition les parcelles du Domaine sous forme de **prêts à usage** (ou **commodat**, conformément aux [articles 1875 à 1891 du Code civil](https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006070721/LEGISCTA000006136396/)). Ce système juridique permet aux partenaires exploitants de disposer gratuitement d'un lieu pour réaliser leurs projets agricoles, tout en contribuant au développement écologique et à la biodiversité du Domaine.

Les commodats sont gérés par l'**Association TOUN** (créée en 2017), structure dédiée à la préservation et à la valorisation du patrimoine du Domaine Saint-Antonin. Plus d'informations sur le concept : [https://saint-antonin.net/biodiversite](https://saint-antonin.net/biodiversite).

###### **Commodats de Gardiennage / Logement (caducs)**

**AUBREE Yvette**
- **Date** : 06 octobre 2017 (mais en fait elle et son mari Jean-Jacques DANGLARD sont arrivés en 1984)
- **Adresse** : Gardienne du Domaine Saint-Antonin, 13490 Jouques
- **Activité** : Gardiennage du Domaine + lieu de vie
- **Biens** : Appartement des gardiens, situé dans la ferme sur la parcelle 000/00/0086
- **Durée** : Caduque — Yvette partie en 2023 en maison de retraite. Jean-Jacques décédé en 2009 d'un arret cardiaque dans la ferme du Domaine.
- **Note** : Présence effective depuis 1984 avec son mari Jean-Jacques DANGLARD. Formalisation tardive du commodat en 2017.

**FRIEDMANN Jean-Michel**
- **Date** : Signé le 14 mars 2022 (effet rétroactif février 2021)
- **Adresse** : Garde du Domaine Saint-Antonin, 13490 Jouques
- **Activité** : Garde forestier
- **Biens** : Bâtis dit « Cafoutch A », situé à l'entrée de la ferme sur la parcelle 000/0D/0086 + Chambre Rose dans l'habitation.
- **Durée** : Caduque — Jean-Michel parti le 24 novembre 2023 en cambriolant le Domaine (environ 5 000 € de matériel électrique emporté, ardoise EDF de 600 €).
- **Note** : Également connu sous le pseudonyme "Egnee" ou "L'Araignée Noire". Ancien membre de la "Cour des Fous" (team de Katastars). Rencontré par Mathieu le 6 avril 2001 dans les Catacombes de Paris (secteur derrière la Salle Z, Grand Réseau Sud). Hébergé au Domaine depuis le 8 juillet 2020, puis formalisé en garde forestier avec commodat en mars 2022. Formation de Garde Particulier payée par Mathieu en décembre 2020 (400 €). Départ brutal sans préavis alors que Mathieu était à Paris, avec l'aide de son frère Aurélien avec qui il était pourtant brouillé. Depuis, il appelle Mathieu "Le Connard" auprès de leurs contacts communs.

###### **Baux Agricoles Historiques (XIXe siècle)**

**DECANIS Joseph (marinier) + épouse**
- **Date** : 12 décembre 1878
- **Type** : Bail agricole (notaire Me THUS Jean-Baptiste)
- **Activité** : Exploitation agricole générale
- **Bien** : Saint-Julien
- **Statut** : Caduque

**DECANIS Joseph**
- **Date** : 24 août 1888
- **Type** : Bail agricole
- **Activité** : Exploitation agricole (vignes et cultures)
- **Bien** : Grand Vallon (sorti au partage du 29 avril 2005 pour la sortie d'indivision de Florence VIEUVILLE. Mathieu considère cette vente comme une erreur.)
- **Statut** : Caduque

###### **Commodats Modernes (2019-2025)**

Depuis 2017, tous les commodats sont gérés par l'Association TOUN. La durée standard est de 3, 6 ou 9 ans renouvelables tacitement, sauf mention contraire.

**2019**

**RABINO Jonathan** — *Chevrerie Saint-Antonin*
- **Date** : 12 décembre 2019
- **Adresse** : 30 rue du Portail, 83870 Signes
- **Activité** : Élevage caprin laitier BIO + transformation fromagère
- **Parcelles** : Poulailler (ancien clapier + soue) sur D-001-086 (extrémité Ouest) + D-001-121 (« Les Vignes du Roi »)
- **Durée** : 9 ans (renouvelable tacitement)
- **Statut** : **Terminé le 21 juin 2024**, suite au meurtre accidentel de sa compagne Julie ALLEGRO. Jonathan a été emprisonné pour homicide involontaire (3 ans) a Luynes. Luna, leur chienne, a été adoptée définitivement par Mathieu après que la mère de Jonathan ait voulu la faire euthanasier en 2024.

**SAMSON Christopher** — *Apiculture*
- **Date** : Contrat juin 2019, validation officielle 28 mars 2020
- **Adresse** : 490 Nouveau Chemin du Cannet, 13490 Jouques
- **Activité** : Exploitation apicole
- **Parcelle** : Champ centre D-001-104 (« La Pointe Verte »)
- **Durée** : 9 ans
- **Statut** : Caduque

**2020**

**CARPENTIER Antoine** — *Apiculture*
- **Date** : 30 octobre 2020
- **Adresse** : 16 rue Simone Garcin, Chemin de la Plaine, 13650 Meyrargues
- **Activité** : Apiculture
- **Parcelle** : Portion D-001-0818 (dessus D-001-0083 – plantation mixte CRPF 1986)
- **Durée** : 9 ans
- **Statut** : **Toujours en place**

**CLUZEAUD Vincent** — *Apiculture*
- **Date** : 8 novembre 2020
- **Adresse** : 719 Chemin des Pastras, 84160 Cadenet
- **Activité** : Apiculture
- **Parcelle** : D-001-0146
- **Durée** : 9 ans
- **Statut** : Caduque

**2021**

**ALBERT Guy** — *Trufficulture*
- **Date** : 2021 (premier commodat officiel, Guy gérait déjà la truffière depuis la naissance de Mathieu)
- **Adresse** : 17 Chemin de l'Oratoire, Route des Estrets, 13490 Jouques
- **Activité** : Truffière (chênes truffiers)
- **Parcelles** : Champ « Mathieu » (planté à la naissance de Mathieu) + champ du Cabanon
- **Note** : Ancien Maire du village de Jouques. Gère la truffière familiale depuis des décennies.
- **Statut** : **Toujours en place**

**CHAUVIN Elisabeth** — *Arboriculture / Verger pédagogique / Oliveraie*
- **Date** : Plusieurs contrats en 2021
- **Adresse** : 29 Avenue Paul Cézanne, 13090 Aix-en-Provence
- **Activités** : Arboriculture fruitière (amandiers 90, noisetiers 105, pistachiers 105, cognassiers 6, pommiers 5, poiriers 5, pruniers 5), plantation de lavandes, mûriers, noyers, oliviers
- **Parcelles** : Elle a rendu plusieurs parcelles faute de temps libre, mais conserve les deux champs Ouest d'oliviers
- **Statut** : **Partiellement en place** (oliviers uniquement)

**CIGNA Sophie & CHERFAOUI Larbi** — *Safranière*
- **Date** : 2021 (safranière) + avenant 2022 pour CHERFAOUI seul
- **Adresse** : 62 Avenue Mirabeau, 13220 Châteauneuf-les-Martigues
- **Activité** : Culture de safran (safranière)
- **Parcelles** : Champs des basses terres
- **Statut** : Caduque
- **Note** : Sophie CIGNA a escroqué Larbi et s'est enfuie avec l'argent. Larbi a dû partir du Domaine, dévasté, pleurant sur l'épaule de Mathieu. Une histoire triste.

**CROTTA Richard & COROLLER Vincent** — *Truffière*
- **Date** : 2021
- **Adresses** : CROTTA Richard, 2424 Route des Estrets, 13490 Jouques ; COROLLER Vincent, 152 Chemin des Geilles, 13610 Le Puy Sainte Reparade
- **Activité** : Truffière
- **Statut** : Caduque (partis très vite)

**Association Faune Sauvage Sud (FSS)** — *Centre de soins pour faune sauvage*
- **Date** : 2021
- **Déclarante** : Elodie CRAVINO, de Peyrolles
- **Adresse** : Domaine Saint-Antonin, 13490 Jouques
- **Activité** : Centre de soins pour animaux sauvages (sur le modèle du centre de Buoux)
- **Statut** : Caduque sous saforme initiale. Repris par Mathieu depuis.
- **Note** : Projet ambitieux avec plans d'architecte et aval de l'urbanisme. Les filles du bureau se sont enfuies avec les subventions dès qu'elles les ont obtenues. Seule Elodie CRAVINO, honnête, a préféré démissionner plutôt que d'être complice. Mathieu a sauvé l'association en 2023 et elle sert désormais à englober les activités faune du Domaine, mais malheureusement le projet de centre de soins n'a jamais vu le jour.

**GIRAUDON Jason & Yves** — *Apiculture & Truffière*
- **Date** : 2021
- **Adresse** : 21 Avenue Victor Basch, 13600 La Ciotat
- **Activités** : Apiculture (Yves, le père) + truffière (Jason, le fils)
- **Statut** : **Partiellement en place**
- **Note** : Yves (père) a arrêté l'apiculture. Jason continue les truffières dans le champ « Antoine » et certains champs des basses terres.

**LEROY Elodie** — *Haras / Élevage équin*
- **Date** : 2021
- **Adresse** : RN96, Chemin du Concasseur, 13860 Peyrolles-en-Provence
- **Activité** : Haras / élevage équin (projet de ranch)
- **Statut** : Caduque
- **Note** : Ils sont partis en foutant la merde. En 2023, ils ont cambriolé les extérieurs du Domaine (vol de jarres à huile pluricentenaires). Mathieu pense qu'ils étaient manouches. Voir aussi l'achat de la Yamaha 125 au black en 2022.

**MOUMNA (M. & Mme)** — *Potagers & Plantes médicinales*
- **Date** : 2021
- **Adresse** : 30 Place Saint-André, 83790 Pignans
- **Activité** : Potagers & plantes médicinales
- **Statut** : Caduque
- **Note** : Une rigolade. Le couple avait pris un champ de 1 hectare et demi et venait l'entretenir À LA MAIN avec des faux. Ils sont partis car « trop fatigant ». Évidemment.

**ONDERKA Tsering & BOGDEL Florent** — *Pépinière*
- **Date** : 5 mars 2021 (pépinière) + note parcelles 25 avril 2023
- **Adresse** : 39 rue Bédarrides / 45 Avenue Saint-Mitre des Champs, 13090 Aix-en-Provence
- **Activité** : Pépinière
- **Parcelles** : D-001-111 et D-001-669 (non exploitées >20 ans)
- **Statut** : Caduque
- **Note** : Deux gamins sortis d'agro, qui pensaient devenir la pépinière du futur. Ils passaient leur temps à fumer des joints avec Jean-Michel FRIEDMANN (Egnee) et à ne rien foutre. Ils sont partis en même temps qu'Egnee (novembre 2023).

**PERILLAT Aurélie** — *Apiculture*
- **Date** : 2021
- **Adresse** : 2 rue André Angelvin, 04700 Puimichel
- **Activité** : Apiculture
- **Statut** : Caduque

**RABINO Jonathan** — *Second contrat : Fourrage / Agriculture*
- **Date** : 2021
- **Activité** : Fourrage / agriculture générale
- **Statut** : Caduque (voir histoire de Jonathan, commodat principal terminé en juin 2024)

**2022**

**BARLES Kevin** — *Vergers*
- **Date** : 2022
- **Adresse** : 7 Impasse des Physalis, 13120 Gardanne
- **Activité** : Vergers
- **Statut** : Caduque

**DANIELE Michael** — *Agriculture générale*
- **Date** : 2022
- **Adresse** : 49 rue Saint Bazile, 13001 Marseille
- **Activité** : Agriculture générale
- **Statut** : Caduque

**LEBRUN Mathilde & LEBISSONNAIS Kris** — *Apiculture*
- **Date** : 2022
- **Adresse** : 587 Chemin des Garrigues, 13650 Meyrargues
- **Activité** : Apiculture
- **Statut** : Caduque

**SIARI Djém & SADJI Kamel** — *Safranière*
- **Date** : 2022
- **Adresse** : 58 Rue du Chai, Résidence La Rabassière B101, 13860 Peyrolles-en-Provence
- **Activité** : Safranière
- **Statut** : Caduque

**2023**

**MARTIN Simon** — *Agriculture*
- **Date** : 2023
- **Adresse** : 20 Boulevard du Défend, 13490 Jouques
- **Activité** : Agriculture générale
- **Statut** : Caduque

**BITTON Samuel & PICANO Benjamin** — *Association Dernière Lune : Jeux de rôles grandeur nature*
- **Date** : 2023
- **Activité** : Jeux de rôles grandeur nature (GN)
- **Parcelles** : Anciennes vignes Ouest
- **Statut** : **Reconduit en 2025, toujours en place**

**2025 (Derniers contrats)**

**LUCAS Elian** — *Apiculture*
- **Date** : 2025
- **Adresse** : 3965 Route des Seyes, 05310 Champcella
- **Activité** : Apiculture
- **Statut** : **En place**

**MASSE Isabelle** — *Ranch du Concors / Élevage équin*
- **Date** : 2025
- **Adresse** : Camps de Mery, Chemin de la Gouiranne, 13490 Jouques
- **Activité** : Ranch / élevage équin (« Ranch du Concors »)
- **Statut** : **En place**

**BITTON Samuel & PICANO Benjamin** — *Association Dernière Lune (reconduction)*
- **Date** : 2025 (reconduction du commodat initial)
- **Activité** : Jeux de rôles grandeur nature
- **Parcelles** : Anciennes terres de la chevrerie
- **Statut** : **En place**

**FALANTIN Peggy** — *Ferme pédagogique*
- **Date** : 2025
- **Adresse** : Route de Berre, 13510 Eguilles
- **Activité** : Ferme pédagogique / agriculture raisonnée
- **Statut** : **En place**

**CHARREYRE Mathieu** — *Terres Saint-Antonin : Agriculture raisonnée*
- **Date** : 2025
- **Structure** : Terres Saint-Antonin (SIRET 519 384 226 00030)
- **Activité** : Agriculture raisonnée, mise en valeur durable de 88 hectares 37 ares
- **Site internet** : [https://terres.saint-antonin.net](https://terres.saint-antonin.net)
- **Statut** : **En place** — Reconnaissance préfectorale (Préfecture des Bouches-du-Rhône, octobre 2025) et enregistrement INSEE (01 novembre 2025)

###### **Exploitants Actuels (2026)**

Liste des exploitants toujours en activité sur le Domaine (mise à jour juin 2026) :

- **Guy ALBERT** – Trufficulture
- **Association WDA** – Préservation du Patrimoine numérique
- **Antoine CARPENTIER** – Apiculture
- **Elisabeth CHAUVIN** – Arboriculture fruitière et oliveraie
- **Jason GIRAUDON** – Trufficulture
- **Association Faune Sauvage Sud (FSS)** – Protection de la faune sauvage (activités faunistiques du Domaine, sans centre de soins)
- **Association Dernière Lune** (Samuel BITTON & Benjamin PICANO) – Jeux de Rôles grandeur nature
- **Elian LUCAS** – Apiculture
- **Isabelle MASSE** – Ranch du Concors / élevage équin
- **Peggy FALANTIN** – Ferme pédagogique / agriculture raisonnée
- **Mathieu CHARREYRE** (Terres Saint-Antonin) – Agriculture raisonnée

Plus d'informations et parcelles disponibles : [https://saint-antonin.net/biodiversite](https://saint-antonin.net/biodiversite)

Depuis 2024, Mathieu travaille à structurer l'avenir du Domaine avec des projets agricoles. **Valentin GINEFRI**, expert du bio et des cultures en PACA, qui a été intégré au business plan de **Charles-César d'AMAT** pour concevoir et piloter une structure agricole à but financier, s'est rapproché de Mathieu d'abord pour canaliser les ressources du Domaine Saint-Antonin et ensuite pour aider Mathieu à toucher potentiellement des aides PAC. Le projet a été lancé sous la forme d'une MicroBA puis officialisé en octobre 2025 sous le nom **Terres Saint-Antonin**. Site internet : https://terres.saint-antonin.net.
En octobre 2025, la structure a été reconnue par la Préfecture des Bouches-du-Rhône comme structure agricole dédiée à la mise en valeur durable de 88 hectares 37 ares du Domaine Saint-Antonin (parcelles cadastrales détaillées dans l’accusé de réception préfectoral). Depuis le 01 novembre 2025, Terres Saint-Antonin est officiellement reconnue par l'INSEE sous le numéro de SIRET **519 384 226 00030**. Ces pas formels renforcent l’engagement pluriséculaire du Domaine Saint-Antonin en faveur d’une agriculture respectueuse, en harmonie avec la biodiversité et les pratiques ancestrales de prêt à usage.

### Propriétés Immobilières Parisiennes
Mathieu possède plusieurs biens immobiliers Parisiens, hérités, reflétant son attachement familial et historique.

#### Villa Jacquemont (3 villa Jacquemont, 75017 Paris)
Le studio de la Villa Jacquemont, situé au rez-de-chaussée gauche d'un immeuble datant de 1930 dans l'impasse piétonne de la Villa Jacquemont (quartier Batignolles/Clichy, 75017), fait 21-22 m². Il comprend le lot n°1 (studio) et le lot n°35 (cave). Appelé familièrement "La Villa", il a été entièrement acheté le 16/02/1995 pour 350.000 Francs Français par ses parents.

Héritage familial : Au décès de son père Henri CHARREYRE le 17/05/2017, Mathieu a hérité d'un tiers du studio. Au décès de sa mère Anne CHARREYRE le 03/02/2023, il a hérité du reste. Le 19/06/2024, il a légué intégralement le studio et sa cave à sa fille Ambre, restant seulement usufruitier.

État et travaux : À son arrivée en 1995, l'immeuble était très mal géré par le syndic FONCIA. Le sous-sol était rempli de coke de charbon sur plus d'1,30 m de haut. Mathieu a tout déblayé seul dans toutes les caves de l'immeuble, car le syndic affirmait que "personne ne s'intéresse aux caves". Il s'agit d'anciennes champignonnières. Il a fait livrer plus de 10 m³ de sable à ses frais pour poser à même le sol de toutes les caves en 1995. Il a refait seul et à ses frais plus de 80 % de l'installation électrique dans les couloirs communs des caves. Les cloisons de séparation des caves, en bois, étaient totalement pourries, et les lots n'étaient quasi plus séparés. Sa cave (lot 35) est quasi en face de l'escalier d'accès aux caves depuis le rez-de-chaussée, et il n'a toujours pas de séparation à ce jour.

En 1995, la canalisation de gaz jonchait le sol des caves après le déblaiement du charbon. Mathieu a déposé une plainte auprès de GRDF, signalant le danger extrême (tuyau en plomb malléable). Le tuyau a été changé de force en 2001, mais les copropriétaires de l'époque lui ont reproché ces frais.

Le studio dispose de deux fenêtres arrondies donnant sur l'impasse de la Villa Jacquemont, sans autres ouvertures. La porte d'entrée blindée donne sur le couloir commun de l'immeuble, entre la porte d'accès extérieure (digicode) et le panneau interphone du reste de l'immeuble. Mathieu et sa voisine de palier n'ont donc pas d'interphone, contrairement aux autres habitants.

Location et rénovation : Depuis septembre 2025, le studio est loué via AirBnB sous le nom **"La Villa Le Reliquaire"** (https://villa.lereliquaire.fr), choisi par Mathieu et Anne-Sophie LESAGE-MÜNCH. Entre mars et juillet 2025, ils ont entièrement refait le studio pour plus de 25.000 euros de travaux. Au décès de sa mère, le studio était estimé à 140.000 euros ; après travaux, il dépasse les 240.000 euros, bénéficiant ainsi à Ambre.

Gestion AirBnB : La gestion opérationnelle est assurée intégralement par **Alexandra DIOGO**, co-hôte très douée et réactive, qui prend 25% du revenu en commission mais prend à sa charge le ménage entre chaque locataire, assure l'assistance et les visioconférences en cas de problème, et peut même se déplacer physiquement sur place si nécessaire. Anne-Sophie LESAGE-MÜNCH n'intervient pas dans la gestion des locataires ; elle joue un rôle de tampon financier : AirBnB ne permettant pas de renseigner un RIB de personne morale (association), les paiements arrivent sur le compte d'Anne-Sophie, qui les reverse intégralement à l'Association TOUN. TOUN établit en retour un reçu fiscal annuel de legs pour les impôts d'Anne-Sophie.

Le studio est constamment loué, avec principalement des **5/5** en retour. Les locataires apprécient plusieurs atouts : le côté connecté du logement (Google Nest Mini, Nest Hub 2e génération, sonnette Google Nest Doorbell, TV Sony Bravia avec dongle Google TV, le tout dans 22 m²), mais aussi le calme exceptionnel de l'impasse piétonne Villa Jacquemont, la proximité immédiate du métro La Fourche (Ligne 13, à 200 m) qui donne accès à toute la ville, et la vie de quartier très dense — restaurants, bars, et Pigalle à 300 m. Un climatiseur neuf connecté à été ajouté au studio en Juin 2026.

Mathieu n'a pas installé d'ampoules connectées dans le studio pour ne pas perturber les locataires qui ne sauraient pas les allumer. Les revenus sont reversés à l'Association TOUN pour le Domaine Saint-Antonin.

Historique d'habitation personnelle : Mathieu a séjourné dans le studio (habitation principale) de 1995 à 2001. Sa mère l'avait acheté pour du locatif. Il a trouvé le studio top et, comme il squattait à l'époque au 145 avenue Théophile GAUTIER (75016) dans une chambre de service de sa tante maternelle Florence MONTJOL mariée VIEUVILLE, sa mère l'a installé dans le studio. En 2001, il est parti vivre à Aix avec son ex Eva SALOMON au 27 rue de l'Opéra (qui appartenait à Fanette, sa grand-mère maternelle) et Charles. Il en est revenu en 2005, mais a habité au 13 rue Brochant jusqu'en 2007 (location de 50 m²) avec son ex Eva SALOMON. Fin 2007, jusqu'en 2021, il est revenu habiter à la villa. Depuis 2021, il habite au 44 rue de la Faisanderie, appartement de ses parents ; il s'occupait de sa mère au début, et à sa mort, ils ont récupéré aussi sa chambre.

#### Autres Propriétés Parisiennes
- **44 rue de la Faisanderie, 75116 Paris** : Habitation personnelle de 1983 à 1995, puis depuis 2021 (habitation continue). Ancien bureau familial, avec une sculpture de **Raymond SERVIAN** accrochée au-dessus d'une porte dans l'entrée. L'appartement servait de cabinet pour Henri de 1983 à 1987 (achat du studio de Longchamp par la suite). Les patientes attendaient dans l'entrée, et étaient reçues dans la chambre sur cour, et oscultées dans l'actuelle cuisine. Mathieu se souvient les rentrées de l'école en passant au milieu des patientes de son Père.
- **Cabinet médical du Dr Henri CHARREYRE (145 rue de Longchamp, 75116 Paris)** : Cabinet de gynécologie-obstétrique. Acheté le 19/06/1987 pour 175 000 Frs par Henri CHARREYRE pour désengorger l'appartement de la rue de la Faisanderie ; vendu le 02/02/2024 pour 230 000 € FAI par Mathieu CHARREYRE pour financer l'impôt fiscal au décès de sa mère.

Ces propriétés illustrent l'héritage familial médical et l'attachement de Mathieu à Paris, tout en équilibrant vie urbaine et provençale.

### Racines Artistiques
Lignée d'artistes ...

#### Les Soeurs SICARD (Marie-Louise et Claire SICARD)
 Les arrières-grands-tantes maternelles de Mathieu, les Soeurs SICARD (Marie-Louise (1882-1965) et Claire (1883-1941)), photographes dès 1890 dans le PACA (originaires de Saint-Remy de Provence).
 Elles étaient les demies-soeurs d'Emile SICARD, l'arrière grand-père maternelle de Mathieu.
 Collection de photos SICARD : Elles ont laissé une collection de plus de 2000 photos sur plaque de verres (dont plus de 500 stéréoscopiques), principalement des portraits, paysages et scènes de vie Provençale. Ces photos commencent à être numérisées (onéreux et délicat de trouver des labos photos) et disponibles sur le site https://sicard.saint-antonin.net créé par Mathieu. Mathieu a hérité de cette collection, il l'a découverte dans une malle de bateau en rangeant le grenier de Saint-Antonin et la préserve comme un trésor familial. Les photos montrent des marques comme "Photo SICARD" ou "Soeurs SICARD", et datent principalement des années 1890-1930. Elles illustrent l'histoire locale du PACA et de la Provence.
Elles ont capturé la Provence de la Belle Époque avec des plaques de verre au début du XXe siècle. Leurs compositions Artistiques, parfois surréalistes, documentent la vie quotidienne, les paysages et les portraits de leur entourage. Le Domaine Saint-Antonin et l'Association TOUN conservent leur collection de négatifs, positifs et matériel photographique.

#### TOUN - Santonnière
L'arrière grand-mère maternelle de Mathieu se nomme Marie, Thérèse, Charlotte, Louise BAUDOIN-THUS (1899-1991). Surnommée "**Mamoune**" par la famille, "**Moumou**" par Mathieu, ses pseudonymes sont "**Suitoun**", puis "**TOUN**".
Marie (qui préférait son second prénom Louise), alias TOUN, est née en 1899 à Aix-en-Provence, se lance dans la santonnerie après son mariage avec Émile SICARD. Elle crée ses santons à partir de moules anciens, confectionnant à la main les accessoires et vêtements inspirés des costumes traditionnels. Son travail est partiellement exposé grâce à Mathieu au Musée Estienne de Saint-Jean d'Aix-en-Provence.

#### Suzanne CHRISTOPHE - Peintre aquarelliste
La grande-tante paternelle de Mathieu se nomme Suzanne CHRISTOPHE (1900-1956), aquarelliste Française, pour qui il à créé un site (shooting de toiles au mobile) - https://suzannechristophe.fr .
Elle était la soeur de la grand-mère paternelle de Mathieu.
Le Père de Mathieu l'appreciait beaucoup et a demandé à Mathieu de conserver ses toiles.
Elle participa aux Jeux Olympiques de Los Angeles en 1932.
Elle peignait des bouquets et paysages, avec une touche légère et lumineuse.

Mathieu possède des oeuvres de Zabeth Elisabeth, en lien avec Suzanne CHRISTOPHE.

#### PhotoMat - Photographe déclaré
Mathieu est photographe Artistique sous "PhotoMat" depuis 2008 (Siret 51938422600014, APE 90.03A à l'AGESSA), passion plus que gagne-pain : Compositions Artistiques, détournements, silences parlants. Plus de site vitrine, Mathieu renvoie maintenant uniquement sur son site carte de visite : https://mathieu.charreyre.net .

### Collections
#### Appareils photo
Collection personnelle d'appareils photo : Mathieu stocke certains appareils photo anciens qu'il affectionne dans une pièce à Saint-Antonin. Ces appareils photo proviennent de sa famille, de la WDA ou de brocantes, bien qu'ils ne représentent pas toute sa collection. Il utilise régulièrement les appareils photo de sa collection pour faire quelques clichés ou les entretenir. Sa collection comprend des appareils de la marque Foca, Kodak, Canon (qu'il affectionne particulièrement), Rolleiflex, Voigtländer, des Brownie, quelques télémètres, un appareil photo espion, ainsi qu'une ou deux "boîtes noires" ayant appartenu à ses arrière-grandes-tantes, les soeurs SICARD. Il est en train de faire numériser progressivement leurs épreuves sur plaque de verre au bromure d'argent, datées de 1890 à 1910. Il a une affection particulière pour plusieurs appareils : le Rolleiflex, qu'il doit partiellement réparer ; la marque FOCA, qu'il apprécie pour l'excellente finition de ses appareils ; le Brownie, car c'était son premier appareil photo personnel ; et le Voigtländer, pour la précision du travail. Il a également découvert une malle de bateau remplie d'épreuves et de tirages papier réalisés par les soeurs SICARD, avec près de 2000 photographies différentes. Il possède aussi leurs matériels photographiques, leurs trépieds et leurs appareils, dont deux datant probablement de 1890-1930. Le reste des appareils de sa collection date principalement de 1930 à 1970. Il possède également une caisse entière de boîtes noires, d'Instamatic et d'Agfamatic. Il dispose de beaucoup de matériel Canon, sur lequel il a appris à développer de l'argentique, comme sur l'A1. Il a aussi réalisé des compositions Artistiques en utilisant des optiques FD de la marque Canon montées avec des bagues sur des appareils numériques de la gamme EOS.

#### Collection personnelle d'objets curieux
 ##### Clepsydre otarie
 Mathieu possède un objet en verre soufflé, également appelé "bouillant de Franklin", composé d'une otarie à la base et d'un ballon en verre en haut, contenant du mercure rouge qui réagit à la chaleur de la paume. À l'intérieur, une tige en verre fonctionne sur le principe d'une clepsydre : lorsque l'on prend l'otarie dans la paume de main, le mercure monte dans le ballon, puis redescend lentement en refroidissant. Cet objet lui a été donné par sa grand-mère quand il devait avoir 18 ans. Il n'y a aucune marque ou sérigraphie visible. Il présente une marque sur le dos de l'otarie à l'intérieur, probablement due à un dépôt de mercure après un long stockage sans mouvement.

### Gouts et préférences Artistiques
La couleur préférée de Mathieu est un vert qui tends vers le bleu, et son chiffre préféré est le 5.
La couleur préférée d'Ambre est le bleu, et son chiffre le 3.
La couleur préférée d'Anne-Sophie est le noir.

### Vie Quotidienne
Partagée entre Paris 16e Nord (75116), et 17ème (75017) (vie urbaine et gestion immobilière du studio) et Jouques 13490 (Provence).
Style décontracté, pas de chichis. Exigeant avec lui-même, allergique au bullshit, mais doux et sensible. Utilise humour et analyse comme armure.

### Style vestimentaire
#### Pantalons
Mathieu mesure 1,85 m pour environ 75 kg. En jean (Levi's par ex.), il prend du W32 L34.
La longueur 34 est indispensable : Le bas doit tomber long sur la chaussure. Mathieu n'aime pas que les chaussures soient apparentes.
La taille est standard, posée sur les hanches. Ni taille haute, ni taille ultra-basse. La fourche doit rester souple. La braguette est une vraie fermeture, zip ou plusieurs boutons (préférence pour boutons à l'ancienne).
Deux coupes lui vont. La première est un droit décontracté (Regular ou Relaxed Straight) : Fluide aux cuisses, un peu structuré aux fesses, sans effet de sac. Mathieu a le fessier ferme, la coupe doit l'habiller. La seconde, celle qu'il préfère, est l'esprit années 70 : Relaxed Bootcut ou Flare, ample aux cuisses et à l'entrejambe, évasé sous le genou. Ce sont les pattes d'éléphant.
La toile doit être souple et légère, entre 10 et 11,5 oz, ou un mélange au Lyocell, au Tencel ou au Modal. Les tissages hybrides doux du type JoggJeans Diesel ou Hyperflex Replay peuvent convenir à Mathieu. Le coton brut rêche est exclu. Un jean épais le gratte aux cuisses.
La ceinture est rigide, avec de vrais passants, sans élastique. Mathieu porte des ceintures Levi's. Il veut des poches profondes, des coutures utiles, et des délavages types moustaches horizontales sur les hanches pas trop marqués. Couleurs de toile : Gris anthracite, bleu-gris délavé, ou bleu moyen vintage délavé.
Mathieu aime beaucoup les marques **Levi's**, ou **Carhartt** mais galère à trouver le pantalon parfait.
La ligne Diesel 1985 Larkee lui plaît beaucoup. Pour le pratique, il se rabat sur un treillis type cargo Carhartt, noir, en 32x32.
En bermuda, il faut impérativement que ce soit du long pour couvrir les genous. Mathieu n'aime pas avoir les genoux a nus.

#### Vestes
- Veste à grands cols type années 70 en cuir rigide.
- 3/4 longs à grands cols

### Sommeil
Depuis son plus jeune âge, Mathieu n’aime pas ne pas être le premier à se réveiller. Enfant à Saint-Antonin, il allait souvent dormir avec son arrière-grand-mère pour s’assurer d’être levé avant tout le monde, sans qu’il sache vraiment pourquoi. Encore aujourd’hui, il se sent mal à l’aise lorsqu’il se lève après les autres ou que quelqu’un est déjà debout avant lui.
Depuis les décés successifs de ses parents et la prise en responsabilité totale du Patrimoine familial, Mathieu à énormément de mal à dormir plus de 5 heures par nuit et a trouver le sommeil. Lui qui avant pouvait s'endormir quand il le souhaitait en 2 minutes.

### Gestion Financière
Mathieu s'intéresse aux nouvelles banques comme Deblock et CanB. Il a des comptes chez N26, Sumeria (anciennement Lydia), Revolut, CanB, Deblock, Blockchain, Crypto.com, PayPal, Binance, Bunq, SumUp, Curve, Bitstack ...

#### Paiement sans contact par téléphone
Le 11 décembre 2018, N26 ouvre Google Pay en France, le jour où le service arrive dans le pays. Mathieu n'avait alors que N26 et était même l'un des premiers clients de N26. Il a été parmi les tout premiers à payer en magasin en posant son téléphone (NFC). On le regardait comme un OVNI. Surtout dans le Sud, en faisant les courses en allant au Domaine Saint-Antonin, à Jouques, Peyrolles, Meyrargues : *Ah mais Monsieur, vous faites quoi avec votre téléphone là ? Vous n'avez pas de carte bleue ?*.

### Tatouage
Mathieu a un petit tatouage monochrome sur l'omoplate gauche qu'il s'est fait en 1995 ou 1996. Ce tatouage a été réalisé rapidement en environ vingt minutes pour rassurer un collègue de Club-Internet qui avait peur de se faire tatouer. Il l'a dessiné en cinq minutes et l'a payé 700 francs. Il a fait ce tatouage chez un tatoueur situé près des Abesses, non loin de chez Tintin, un tatoueur assez connu à l'époque. Il pense que le nom du tatoueur était probablement Bruno. Avant de se faire tatouer, il se souvient qu'une jeune fille portant un jean voulait se faire tatouer un dauphin bleu sur le bas-ventre. Elle a eu trop mal et est tombée dans les vapes. Le tatoueur l'a prise dans les bras pour la déposer sur un fauteuil de tatoueur à l'arrière avant de faire passer Mathieu directement pour son tatouage. Pendant la séance, Mathieu était installé dans un box, ventre contre le dossier d'un fauteuil, torse nu, avec le tatoueur dans son dos utilisant un ancien système à aiguilles. Il ne se souvient plus si la fille qui s'était évanouie avait repris ses esprits avant qu'il ne termine. Une fois le tatouage effectué, le tatoueur a donné à Mathieu une pommade et lui a conseillé de changer le sparadrap tous les soirs en appliquant un peu de pommade pendant environ dix jours. Cependant, à l'époque, Mathieu travaillait chez Club Internet en journée et le soir, il était DJ ('passe-disque') au rez-de-chaussée de la boîte de nuit La Locomotive, dans la section appelée 'Le Central', où il mixait du rock sur vinyles. Avec la chaleur des projecteurs et la sueur due aux 5 à 6 heures de mix, le sparadrap s'est décollé, et il n'a finalement pas remis de sparadrap ni appliqué la crème, ce qui a provoqué une légère irritation, laissant les contours du tatouage en relief définitivement.

### Souvenirs et anecdotes familiales
#### Souvenirs d'enfance
##### Les hot-dogs du samedi
Vers 1988-1993, le samedi midi, **Henri CHARREYRE**, **Anne CHARREYRE** (née MONTJOL) et Mathieu allaient manger des hot-dogs dans un café au **55 avenue BUGEAUD** (75116), presque à l'angle de la rue de la Faisanderie. La famille habitait rue de la Faisanderie de 1983 à 1995 tous ensemble. Mathieu situe ce rituel plutôt de 1988 à 1993. Deux saucisses bout à bout, de la moutarde, une vraie baguette, pas un pain brioché. Une famille de vieux Parisiens tenait le café. Ils connaissaient bien Henri (une patiente ? Mathieu n'en est pas sûr). *On s'asseyait à une table et on était servi comme des rois*. Souvenir festif, bon enfant. Mathieu revoit sa mère sourire et même rire en fumant, dans ce café, à cette époque.
Le café existe toujours, à la même adresse, devenue le **55 avenue Hubert GERMAIN** depuis l'inauguration du 14 octobre 2024. Mathieu trouve ce changement de nom de rue inutile. Il croit que le café est maintenant tenu par des Chinois, et que ça a l'air dégueu. Il n'y est pas retourné. Il adore toujours les hot-dogs, mais il enchaîne les déceptions : Trop petits, pain mauvais, saucisse mauvaise, du fromage ou autre chose dedans. Le souvenir, lui, est intact.
Quand Mathieu habitait à Aix-en-Provence (2001-2004), il rêvait de pouvoir manger un hot-dog, chose qui n'existait purement pas dans le Sud à cette époque.

##### Le dimanche en famille
Même période, vers 1988-1993. Le Dimanche matin, Henri partait à la messe seul (pretexte pour retrouver ses potes) ... Puis à midi, autre rituel : Des bouchées à la reine à la maison faites fièrement par Henri. Mathieu se souvient de les manger en famille dans la salle à manger de l'époque, qui est devenue par la suite son bureau, entre la salle de bains et la chambre du fond.
L'après-midi, **Olivier FLORAND** venait souvent, et souvent avec sa fille **Virginie FLORAND** (« Vivi »). C'était la joie quand Vivi était là, et la déception quand il venait seul.

##### Vacances d'été : Hauts de Gigaro / La Croix-Valmer
Chaque année, pendant les grandes vacances estivales, la famille CHARREYRE-MONTJOL partageait l'été entre **juillet au Domaine Saint-Antonin** et **août à La Croix-Valmer** — ce rituel dura environ une dizaine d'années de la vie de Mathieu. L'appartement était situé dans les **hauts de Gigaro** (n° 2708 sur la D93), loué par le père Henri de Mathieu à l'un de ses confrères médecins. Un lieu légèrement reculé dans la forêt, à 1 km de la plage — pinèdes, cactus, végétation provençale, mer au loin. Mathieu adorait.

**L'appartement** : moderne mais agréable à vivre. Le propriétaire laissait des pots-pourris partout — *"ça puait grave"*. Un salon donnant sur la forêt en hauteur ; une chambre pour ses parents (c'est là que Mathieu a lu *Le Désert des Tartares* pour l'école — *"quelle galère"*) ; une chambre avec canapés-lits où dormaient Mathieu et, certaines années, sa grand-mère Fanette ; la cuisine dans l'entrée ; salle de bains et toilettes séparées.

**La plage Héraclée** : plage privée sur la plage d'Héraclée, gérée par un couple de motards chelous et atypiques — lui s'appelait **Luc**, elle dont le prénom a été oublié. Henri louait un emplacement (2 matelas + parasol) pour tout le mois d'août. Aujourd'hui (2022) rebaptisée *"La Cabane Méditerranée"* — Mathieu trouve ça naze. Il avait quelques potes locaux, dont le petit-fils de la patronne de la plage, avec qui il jouait à la Super Nintendo dans sa chambre.

**Avec Charles** : il y emmenait parfois **Charles de LEUSSE**. À deux, ils tournaient des films dans les pinèdes et les maisons abandonnées avec le **caméscope JVC de son père** — *"les prémices du GAN ?"*, dit Mathieu avec son humour habituel.

**Festival de Ramatuelle** : de temps en temps, ses parents emmenaient Mathieu en voiture au **Festival de Ramatuelle**, à l'époque où **Jean-Claude BRIALY** en était le directeur artistique. Mathieu se souvient même d'avoir envoyé un coussin sur la tête de Brialy — c'était la coutume : quand un spectacle plaisait, le public envoyait son coussin dans le forum du théâtre de plein air.

**Découverte musicale : Talking Heads** (vers ~15 ans) : un après-midi, écrasé de chaleur sous un parasol de la plage Héraclée aux alentours de 15h, Mathieu glisse dans son **walkman AIWA** (boîtier aluminium noir, design élégant, son exceptionnel) une cassette audio transparente à inscriptions noires que lui a confiée son cousin **Philippe PAULY** : ***Talking Heads — Little Creatures***. LA CLAQUE. Il écoute ça en boucle pendant des semaines. Son père lui demande d'arrêter — en a assez d'acheter des piles.

**Guns N' Roses dans la Mercedes** : lors d'un trajet entre les hauts de Gigaro et le centre de La Croix-Valmer pour faire les courses, Mathieu passe **Use Your Illusion II** des Guns N' Roses sur le **lecteur CD de la Mercedes de son père** (dont il a depuis hérité). Henri lui lance : *"Mais tu as conscience que dans ta chanson, là, Knocking on Heaven's Door, le chanteur parle de drogues ?"*

**Famille FLORAND** : Olivier FLORAND, ami de fac des parents CHARREYRE, médecin généraliste. Lui et sa famille prenaient leurs vacances à **Cavalaire**, dans une grande maison louée une fortune. Olivier vivait visiblement au-dessus de ses moyens, sa femme **Elisabeth FLORAND** dite **Bibiche** absorbant les finances. Mathieu était ami avec l'une de ses 3 filles, **Virginie FLORAND**, la plus proche de lui. Les FLORAND habitaient aussi dans le XVIe arrondissement.
Henri CHARREYRE avait passé le permis bateau cotier. De temps en temps, Mathieu et son père se rendaient en bateau de l’autre côté de la baie, à Cavalaire, pour déjeuner avec les FLORAND, surtout avec Olivier. Ces déjeuners se faisaient en duo père-fils uniquement. Mathieu apreciait particulièrement. Le soir, plusieurs fois dans le mois d'Aout, en revanche, toute la famille CHARREYRE (Henri, Anne et Mathieu) se rendait en voiture chez les FLORAND pour dîner dans la grande maison qu’ils louaient également pour l’été. Les deux familles se croisaient ainsi régulièrement de part et d’autre de la baie. Mathieu se souviens bien de l'arrivée en voiture dans la ville de Cavalaire par les ronds points fleuris.

**Retour du 24 juin 2022** : Avant de repartir pour Saint-Antonin fin juin, Mathieu retourne seul aux hauts de Gigaro. Il retrouve le lotissement, l'appartement et la plage Héraclée. Il rentre à Paris avec des photos, très impatient de les montrer à sa mère Anne, alors en fin de vie. Anne dit n'y être jamais allée de sa vie et ne reconnait rien. Or ils y passaient un mois par an en août pendant une dizaine d'années. Mathieu pense que les micro-AVCs avaient effacé ces souvenirs. Il le regrette profondément.

Mathieu aimerait acheter un petit pied-à-terre à La Croix-Valmer.

##### Semaines de Noël louées par Fanette (entre 1991 et 1994)
Entre 1991 et 1994, Mathieu pense, **Fanette BOIZARD** née SICARD louait une maison pour la semaine de Noël. Charlotte VILLIERS était déjà née (2 juillet 1989). Mathieu n'habitait pas encore la Villa Jacquemont (emménagement en 1995).

La première année, c'était une ferme, à une centaine de kilomètres de Paris, côté Normandie. Mathieu ne sait plus où. Une très grande maison bourgoise au milieu des champs, avec des plafonds étranges qui communiquaient d'une pièce à l'autre dans les chambres.

Les années suivantes, deux ou trois fois (plutôt trois : Mathieu se souvient bien de la maison), c'était au **17 rue des Rosiers, à Jumeauville (78580)**. Il a retrouvé l'adresse sur Google Maps. Jolie petite maison de village, spacieuse. Un salon ouvert, et une chambre sous pente au-dessus.

Mathieu y a de très bons souvenirs. Il faisait du vélo dans Jumeauville. Un lavoir, qu'il trouve très beau, est juste à côté de la maison. Pour lui, ce furent les derniers moments où la famille était encore réunie, et soudée.

##### Vacances d'hiver : Les 3 Vallées / Méribel

Les sports d'hiver constituent un fil conducteur de toute la vie de Mathieu, de la très petite enfance avec ses parents jusqu'à aujourd'hui avec Ambre, tradition familiale ininterrompue depuis les années 1980.

**Courchevel (enfance, ~3-10 ans)**

Les premiers séjours remontent à l'âge de 3 ou 4 ans, dans les **3 Vallées**. La famille CHARREYRE fréquente Courchevel — probablement entre **Courchevel 1550 et 1850**, peut-être **La Tania**. Mathieu n'a aucun souvenir du lieu d'habitation. Une seule image forte subsiste : une photo de lui dans la **remontée mécanique qui remonte vers La Croisette**, au-dessus de Bellecôte.

**Méribel — La résidence "Le Chantemerle" (enfance et adolescence)**

La famille ne bouge plus ensuite : c'est **Méribel** qui devient le terrain de jeu hivernal pour de nombreuses saisons. Le quartier de prédilection : sous le **Plateau de Méribel, vers 1600 m**, dans la résidence **"Le Chantemerle"** — nom qui résonne curieusement avec le lieu-dit **"Chante-Merles"** des parcelles cadastrales du Domaine Saint-Antonin, coïncidence que Mathieu note avec plaisir.

Les séjours durent **deux semaines**. La composition du groupe varie peu : Henri CHARREYRE, Anne CHARREYRE née MONTJOL, et souvent la grand-mère maternelle **Fanette BOIZARD née SICARD**. La mère et Fanette ne skient pas — elles se munissent d'un bâton chacune et traversent les pistes à pied pour retrouver Henri et Mathieu à midi au **restaurant d'altitude de l'Adret Télébar**. *"Une épopée."*

Une année, pour faire forte impression à Fanette, sa belle-Mère donc, lors d'un des séjours Méribel, Henri loue **un chalet entier sur deux étages**, situé sous le plateau à environ 1500 m. *"Il a dû se ruiner."*

Le cursus ESF débute en cours collectifs. Une fois le niveau acquis, Mathieu skie exclusivement **avec son père Henri**. Anne a fait le ménage dans ses trophées — Mathieu conserve encore dans son bureau à Saint-Antonin les médailles rescapées : **Flocon, 1ère étoile, 2ème étoile, 3ème étoile et Fléchette**. Perdues dans la grande purge maternelle : **Chamois d'Or** et **Aiglon** (pour le saut).

Vers **10-12 ans**, port du casque imposé : Mathieu allait partout à toute vitesse et un jour *"s'est bouffé un arbre"* — avec le dénivelé, il était à au moins **3 mètres de hauteur** au moment de l'impact. Plus de casque depuis l'adolescence. *"Je sais bien skier."* Adolescent, c'est Henri qui commence à peiner : il se plaint que son fils va trop vite et a du mal à le rattraper.

**Saison 1995-96 : Moniteur ESF à Méribel**

La saison hivernale 1995-96 est atypique. Un ami à l'ESF de Méribel décroche pour Mathieu, *"sur un délire"*, un poste de **moniteur ESF à Méribel** pour toute la saison. Condition sine qua non : détenir au minimum le **Chamois d'Or** — ce que Mathieu a. Le poste est **au black** (officieux). Mathieu travaille déjà chez Club-Internet (entré fin 1995) mais réussit à *"filer à l'anglaise"* pendant **4 mois** : nourri, blanchi, logé. Il donne des cours à des **adolescents de 15-16 ans**. Bons souvenirs, notamment une **session d'héliportage** pour aller prêter main-forte à des pisteurs.

**L'accident de luge avec Charles (~fin 1992/début 1993)**

Ce même hiver où Mathieu et Charles font la connaissance de Stéphane PELLERIN (~16 ans pour tous deux), ils s'adonnent à de la luge nocturne sur les pistes descendant du Rond-Point de Méribel vers La Chaudane. À force de se mettre à deux dans une luge en plastique sur des pistes damées en pleine nuit, leur poids combiné les fait sortir de piste. Ils terminent leur chute dans un ruisseau en contrebas, à droite d'une piste vers La Chaudane. Charles a le poignet cassé ; Mathieu se fend le cuir chevelu sur un rocher du ruisseau et perd tellement de sang qu'il tombe dans les vapes. Un engin de damage les remonte à la résidence. Mathieu s'effondre à peine arrivé devant la porte et reprend connaissance avec son père Henri en train de lui recoudre le cuir chevelu sur place, le soir même. Henri CHARREYRE avait l'habitude de dire, avec l'ironie affectueuse d'un médecin résigné : *"Avec Mathieu, on emporte toujours la trousse à pharmacie."*

**Méribel avec Annick (~1995-96)**

Mathieu se souvient d'un hiver à Méribel en compagnie d'**Annick SAGHATELIAN** (sa compagne de l'époque, 1995-96). Il avait encore ses cheveux longs. Le souvenir est flou mais une photo a subsisté confirmant ce séjour.

**Méribel avec Eva (années 2000-2006)**

Après plusieurs années sans, Méribel revient avec son ex-compagne **Eva SALOMON**. Ils essaient différents chalets mais toujours à proximité du Plateau (1600 m). La **dernière saison ensemble** à Méribel date de **2006**.

**Méribel avec Ambre (depuis mars 2019)**

Le retour aux 3 Vallées se fait en **mars 2019** — et c'est la **première fois d'Ambre**. Elle est interloquée par la quantité de neige. Mathieu a les photos. Elle est mise directement aux cours ESF (Piou-Piou).

L'ESF a depuis refondu son cursus jeunesse. Mathieu trouve la chose discutable : il a eu le Flocon directement à 3-4 ans, et désormais les enfants passent d'abord par les niveaux **Piou-Piou** (avec médailles intermédiaires) jusqu'à 5-6 ans — *"Connerie ça."* Ambre progresse à raison d'**une médaille par an** : **Piou-Piou → Flocon → 1ère étoile → 2ème étoile → 3ème étoile** (difficile : elle n'écoutait pas les consignes, Mathieu a dû insister pour qu'on la lui donne) **→ Flèche de Bronze**. Depuis la Flèche de Bronze, c'est la **deuxième année** qu'elle skie en autonomie complète avec Mathieu, toute la journée. Dans l'esprit de Mathieu : *"à partir de la troisième étoile, on sait skier."* À moins qu'elle envisage la compétition — peu probable vu son caractère — le cursus de médailles est terminé.

**Ambre sur les pistes (2026) :** Fait toutes les pistes — vertes, bleues, bien sûr, mais aussi **rouges et noires** sans problème. Raffole des **bosses**. Fait des **hors-pistes conséquents**, comme le couloir de la **Pointe de la Masse à 2800 m**, face à Val Thorens. Elle entre dans l'âge ingrat du *"Pfft c'est nul, je peux ne pas skier aujourd'hui ? je m'ennuie… je suis fatiguée…"*

**AnSo** : prend un **forfait piéton** chaque saison. Elle ne skie pas.

Les séjours durent désormais **deux semaines**, calés sur les vacances scolaires d'Ambre (secteur Paris). Mathieu et Ambre prennent un forfait 3 Vallées.

**Les HUBY (depuis ~2023)**

Depuis environ 3 ans, une tradition parallèle s'installe : la retrouvaille à **Mottaret** (quartier de Méribel, plus haut, plus en forêt, plus familial — que Mathieu qualifie de *"trop Club-Med"*) avec **Léa HUBY**, amie d'école d'Ambre, et ses parents **Stéphane HUBY** et **Maria HUBY**. Organisation type : Mathieu et Ambre skient avec Stéphane, tandis que Maria et AnSo font des marches en forêt enneigée — notamment au **Lac de Tueda**. Ambre a des frictions avec Léa, *"qui tourne petite peste"*. Les HUBY restent **une semaine** seulement ; Mathieu et sa famille restent la seconde semaine seuls.

**Hébergements récents**

- **Saisons 2023-2024** (il y a 3 ans et 2 ans) : Appartement au 1er étage du **"Lac Blanc"**, lotissement de chalets au sommet de Mottaret (**1800 m**). Pieds sur les pistes. Départ parfait le matin, retour en **3 minutes** le soir avant de se mettre les pieds sous la table.
- **Saison 2026** (février/mars) : Chalets **"Le Diableret"** à Méribel Plateau. Plus éloigné des pistes, sans vis-à-vis mais vue médiocre. Mathieu n'est pas satisfait.
- **Saison 2027** (en réflexion) : AnSo et Ambre souhaitent retourner à Mottaret. Mathieu préfère le **centre de Méribel**, plus cosy. Le débat reste ouvert.

**Transit à Moûtiers**

L'aller-retour entre Paris et Méribel implique systématiquement **~3 heures de transit à Moûtiers**, dans les deux sens, entre le car d'altitude et le TGV. En 2026, lors du retour, Mathieu emmène Ambre chez un **revendeur officiel Opinel** à Moûtiers. Elle repart avec son couteau gravé — et adore.

**Matériel vidéo sur les pistes**

Mathieu filme systématiquement toutes ses descentes.

**Ray-Ban Meta** : débuts avec les **Stories** (1ère génération), puis **Gen1**, puis **Gen2** (modèle actuel). Toutes fonctionnent encore mais Gen1 et Stories souffrent de problèmes d'autonomie. Modèle **Wayfarer** exclusivement.

**GoPro** : longtemps utilisé la **7 Black** (bord de mer, Saint-Antonin, Méribel). Depuis 2 ans, la **GoPro MAX** pour les vidéos **360°** — publiées sur YouTube, **plus de 100 vidéos** de descentes piste par piste, chaque séquence durant au moins 8 minutes. Cette saison 2026, également la **GoPro 13** (pour son optique **Fish Eye ultra grand angle** optionnelle, parfaite pour les panoramiques).

**Setup privilégié sur les pistes** : Ray-Ban Meta aux yeux + GoPro MAX sur **perche fixée dorsalement dans le sac**, caméra positionnée à environ **1 mètre au-dessus de la tête** — vue cavalière caractéristique de ses descentes.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 4. Expériences Professionnelles : Carrière et Engagements

### Pionnier du Web
Depuis 1993, Mathieu a participé au développement d'Internet en France. Ancien de Club-Internet (1995-2001), hotlineur puis chef de projet. Ancien beta-testeur IBM  (1993-1996). Passages chez CalvaCom (1994-1995), Easynet (1994), Cyberia (1994). Signature de la Netiquette Francophone (1996), Co-fondateur de Club-Replugged (2010) pour maintenir les liens entre anciens. Mathieu adore le hashtag qu'il a créé : **#UsezEnAbusezEn** (ainsi que **#SiCestTropFortCestQueTuEsTropVieux**).

### CalvaCom / CalvaNet (1994-1995)

**Contexte général**

CalvaCom était une société de solutions télécoms spécialisée dans les connexions avec les pays d'Afrique du Nord (Telex, liaisons professionnelles, etc.), basée à Vélizy (78140). PDG : François BENVENISTE. En 1993, avec l'émergence d'Internet, CalvaCom crée une branche dédiée : **CalvaNet** — premier FAI français grand public. C'est dans cette branche que Mathieu est embauché en 1994, via Denys BONDEVILLE (Marketing Executive Officer, responsable direct de CalvaNet de 1993 à 1997), lui-même l'amant d'une cliente du Dr Henri CHARREYRE.

**L'équipe CalvaNet**

Trois personnes constituent entre autres l'équipe internet : Denys BONDEVILLE (responsable direct), un collègue technicien Unix et Windows NT d'une cinquantaine d'années dont le nom est oublié, et Mathieu — à peine adulte, premier emploi régulier, le plus jeune des trois.

**Les locaux**

Grand open space au premier étage d'un bâtiment sordide et moderne à Vélizy. Environ 30 employés, à 90 % des technico-commerciaux vendant des solutions télécoms par téléphone vers les pays d'Afrique du Nord. Les fax étaient plus nombreux que les imprimantes. La partie CalvaNet (les deux techniciens) occupait le flanc droit du bureau fermé de François BENVENISTE : doubles portes en bois foncé laquées, gigantesques par rapport au reste de l'étage, flanquées de deux grandes plantes, toujours closes. Une sorte d'entrée élyséenne au milieu d'un open space tout blanc et froid. François ne s'y montrait que rarement, toujours entouré de 3 ou 4 personnes gravitant autour de lui. Mathieu ne l'a croisé que deux fois en tout.

**Le travail de Mathieu chez CalvaNet**

Deux missions principales :

- **Hotline technique** : quelques appels par jour seulement. Les rares clients étaient des sysadmins ou techniciens d'entreprise. Il n'y avait pas encore de DNS ni de moteurs de recherche. Le travail consistait essentiellement à communiquer les paramètres de connexion (adresses IP des serveurs, passerelle, compte utilisateur). Dépannage de connexion sur Windows 3.x, Geoworks, Mac, Atari et Amiga — rare.

- **Surf et bookmarking** : entre deux appels, Mathieu naviguait sur le web naissant toute la journée, rebondissant de webrings en webrings et d'hyperliens en hyperliens, pour constituer un répertoire de sites classés par catégories. Quand un client demandait *"est-ce qu'il y a un site sur Michael Jackson ? sur Star Wars ? sur telle faculté américaine ?"*, Mathieu pouvait lui fournir l'URL — parfois très longue. L'un des tout premiers "surfeurs professionnels" de France.

**La liquidation**

François BENVENISTE cesse de se montrer pendant plusieurs semaines. Puis deux "cols blancs" (terme des techniciens pour désigner les juristes et commerciaux en costume) apparaissent au milieu de l'open space, attachés-cases à la main, sans que personne ne leur prête attention. D'un coup, ils haussent le ton : *"S'il vous plaît, bonjour. Nous vous demandons de bien vouloir arrêter ce que vous faites. La société est saisie. Vous ne serez pas payés. Elle est en liquidation depuis des mois."*

Silence de far west. Puis les technico-commerciaux lâchent tous leurs téléphones — certains avaient plusieurs combinés sur l'épaule simultanément — et se jettent sur tout ce qui les entoure : ordinateurs, plantes vertes, imprimantes, chaises, goodies, dalles de moquette. Tout est balancé par les fenêtres pour être chargé dans les voitures en bas. Les huissiers hurlaient *"Ne touchez pas ! Ce n'est pas à vous !"*. Chaos absolu.

Le collègue technicien dit à Mathieu : *"Viens, prends tout ce que tu veux et suis-moi par la sortie de service."* Mathieu, désorienté — c'est son premier vrai emploi, il est à peine adulte — hésite. Le collègue insiste : *"Tu ne comprends pas... Il n'y aura pas de plus tard. Tu prends ce que tu veux et on se casse. On ne reviendra plus. C'est fini, Calva."*

Mathieu emporte ses machines : un PC mid-tower bricolé, et surtout un **Mac LC 4/75** qu'il doit toujours avoir dans les collections WDA — son tout premier contact avec Apple et Mac OS. C'est chez CalvaCom qu'il est devenu technicien Mac. Son collègue le dépose à la Villa Jacquemont. Mathieu doit expliquer la situation à son père Henri, qui s'était démené pour lui trouver ce poste.

**François BENVENISTE — relation professionnelle**

PDG de CalvaCom, environ 50 ans à l'époque, croisé deux fois en tout. Aucune relation personnelle entre lui et Mathieu. Des années plus tard, à l'époque de Replay (2012-2013), François réapparaît dans le radar de Mathieu en tant que photographe pigiste pour des publications de type *Elle* — principalement des photos de femmes noires, en noir et blanc, réalisées par exemple avec de l'iPhone. Il défendait l'idée que la capture importait peu, l'essentiel étant le travail en post-traitement — position diamétralement opposée à celle de Mathieu. Il lui prédisait, non sans ironie, qu'il ne ferait jamais d'argent en photo à cause de son refus de retoucher. C'est Mathieu qui lui avait adressé une stagiaire demandant à intégrer PhotoMat : Laetitia DAHOUMANE (orthographe incertaine), jolie fille sortant d'une formation photo artistique et se prenant très au sérieux — François en a fait finalement l'un de ses modèles. Il avait un fils, Christophe, avec qui Mathieu a sympathisé peu de temps avant le décès de son père. Ils sont toujours en relation sur Facebook. François BENVENISTE est décédé vers 2022, devait avoir plus de 80 ans. Vraisemblablement, il avait utilisé CalvaCom pour se constituer un revenu avant de disparaître du radar fiscal pendant une vingtaine d'années.

### Club-Internet (1995-2001)

**L'entretien improvisé**

Tout commence par le départ du Planet Cyber-Café — cybercafé de Thierry et Stéphane AJZNER (frères poussés par leur mère). Thierry, sec et direct, donnait des ordres en mode "Tu sais combien ça coûte ?". Stéphane fumait des joints dans les toilettes. L'affaire vendait surtout des paninis. Mathieu y avait monté 4 UCs mid-tower (CRT 14 pouces, réseau BNC, modems Club-Internet). Épuisé des coupures réseau en hotline et des AJZNER, une engeulade clôt l'aventure.

Le lendemain, Mathieu sonne sans RDV avenue Charles de Gaulle à Neuilly — deux étages d'immeuble : 3e (hotline, service commercial, créateurs de contenu Grolier Interactive / Lagardère Multimedia), 7e (serveurs). À la sortie de l'ascenseur : "Bonjour, je viens pour l'entretien." Alexandre de ALMEIDA, responsable hotline : "Un entretien de… ?" / "La Hotline ?" — "Asseyez-vous, je suis surpris, j'avais pas encore envoyé la demande à l'ANPE..." Dès que Mathieu dit "je viens de CalvaCom", Alexandre lève la tête : "CalvaCom ? Vous pouvez commencer lundi ?" Embauché en 10 secondes. CDI en 3 semaines. Alexandre de ALMEIDA, que Mathieu appelle encore "Chef", était adorable — à l'opposé de Didier GUERRIN, son successeur à partir de 1998, gros beauf vulgaire et con.

**La structure**

Club-Internet est le jouet technologique de Jean-Luc LAGARDÈRE père, qui y voit l'avenir et place son rejeton Arnaud à la tête — lequel passait alors sa vie entre rails de coke, boîtes de nuit et nuits blanches. Sorte de mise à l'épreuve familiale. Arnaud LAGARDÈRE nomme un ami DG : Fabrice SERGENT. Seule figure tutélaire et vrai "vieux" (~40 ans dans une boîte de vingtards) : Olivier MARTINERIE, co-fondateur.

À l'arrivée de Mathieu, aucun bureau ni ordinateur prévus. Passe les premières semaines dans le bureau d'Olivier MARTINERIE sur une planche posée sur des tréteaux — ça se plie quand il s'appuie, comme dans *Le Distrait* de Pierre RICHARD — et un PC monté avec des carcasses. Il tutoie Olivier et lui tape dans le dos sans savoir qui il est.

6 hotlineurs par ordre d'arrivée : Xavier SHERIF, un Chinois (prénom oublié), Fabrice ANECHE, un Alexandre (nom oublié), Joël MARCADET ("JoeKid"), puis Mathieu. Une seule ligne téléphonique circulant de bureau en bureau — à débrancher le soir, sinon sonnerie toute la nuit. Mathieu un jour oublie, décroche avec un fort accent portugais en se faisant passer pour la femme de ménage, paye le déjeuner de toute l'équipe pour se faire pardonner.

Tout le monde avait un pseudo — les vrais noms se perdaient. Mathieu : **"Casio"** (surnom d'un prof de français, 1991).

**L'escalade et les équipes**

Mathieu monte vite : chef de projets sur plusieurs initiatives propres, puis formation intensive avec Pascal GACINA (responsable informatique de la boîte) — notamment dessoudage de chips RAM défectueuses (la RAM coûtait une fortune). À force de vouloir faire de l'offline, il devient responsable informatique de la partie online. Joël MARCADET ("JoeKid") est son responsable direct à cette époque. Revu récemment à plusieurs reprises : JoeKid est désormais technicien réseau dans une boîte d'un syndicat de médecine près de la rue des Belles Feuilles (Paris 16e). A considérablement grossi. Se déplace à vélo. Il voit Mathieu emmener Ambre à l'école en trottinette. À la tête de la hotline pendant un temps : Sébastien ANDRIVET, dit "GrandSeb" — assez grand. Chef des Bunnies (standardistes d'aiguillage) : Agathe ROBIAUD — petite brune auburn, "tête de souris", toujours en contact.

Parmi les Bunnies : **Fleur MARTY** (goth sympa, fait des tresses dans les cheveux longs de Mathieu en 1998, dépannée plusieurs fois — son copain "Spyou"/"Spy", ancien tech hotline week-end, 2,15 m, cheveux longs partout, yeux invisibles — Fleur est devenue depuis productrice de jeux vidéo à Montréal), **Fanny CALVEZ** (meilleure amie du moment, chanteuse hard-rock, embauchée par Mathieu), **Céline THOMAS** (pseudo : "Linece" — surnommée par Mathieu "La Déménageuse Est-Allemande" tellement elle était baraquée ; son ex, au service commercial sous Pascale RELOUZAT). Charles de LEUSSE est embauché comme Bunny grâce à Mathieu — Agathe lui demande si Charles est sérieux, car il est vautré comme un dépressif sur sa chaise d'entretien. Mathieu s'en porte garant. Charles finit hotlineur et restera environ un an de plus que Mathieu après 2001.

**"Le Comptoir" — une idée de Mathieu**

À l'époque de la Villette (à partir de 1998), Mathieu crée un service interne baptisé **"Le Comptoir"**. L'idée : faire venir les clients difficiles (ceux qui bloquent sur leur connexion et pour qui la hotline téléphonique ne suffit pas) directement dans les locaux de Club-Internet, pour une micro-formation en face-à-face. Avec leur propre matériel — leur modem, leur ordinateur, leur configuration à eux — exactement comme chez eux, mais avec quelqu'un en face. Simple, concret et efficace. Le service a été conservé et maintenu jusqu'à la fermeture définitive de Club-Internet en 2009.

**La vie à Club**

La boîte passe de ~25 à plus de 2 500 salariés. Combats de pouvoir, lèche, hiérarchies absurdes — Mathieu refuse de jouer ce jeu. Dort parfois dans son bureau. Charles et Julien y passent quasi tous les jours. Les mardis : open bar au bar "Le Garage" (RdC), musique à fond, alcool payé par la boîte.

Visites VIP déléguées à Mathieu comme "doyen" de la prod (avec JoeKid) : **Thierry LHERMITTE** (adorable — partenariat Grolier "formation à Internet", finit par prendre anonymement un appel hotline et payer le déjeuner de toute l'équipe), **Mylène FARMER** ("la Vilaine Fermière" — les yeux rivés sur son Palm Pilot, n'écoute rien — Mathieu l'abandonne au 2e étage et se barre), **Patricia KASS** (dans le même registre).

Un soir en pleine nuit dans le hall du Bâtiment 026 (rue Corentin CARIOU, anciens abattoirs de la Villette -- Club Med occupait le bâtiment d'en face, 024 ou 025) : croise **Arnaud LAGARDÈRE** et **Fabrice SERGENT** en train de faire une course de mocassins sur le sol ciré dans le noir. Ils ont failli lui rentrer dedans. *"Si j'avais eu un mobile à l'époque, j'aurais filmé et je serais riche maintenant."*

Mathieu fait virer ses premières payes directement à Annick SAGHATELIAN (la comptabilité et son responsable peinaient à comprendre la demande). Mathieu considerait cet emploi comme un plaisir et non une obligation. Il s'amusait à découvrir les télécoms numériques et autres premices de l'Internet Francophone.

En 1997 ou 1998 : **Olivier HOCQUARD** et **Julie ONETO**, couple de hotlineurs libertins (beaucoup de photos érotiques de Julie (petite, brune, cheveux mi-longs, sexy, allumeuse) nue étaient diffusées au sein de la hotline), lui proposent un plan sexuel à 3 — Julie lui dit qu'elle le trouve mignon, demande s'il veut passer chez eux un soir (Mathieu n'est plus avec Annick, il est avec Céline à cette période). Mathieu décline : l'idée de voir Olivier nu le rebute franchement.

Laetitia LAMY (TiChat) est rencontrée via les appels hotline — elle et sa mère étaient clientes.

**Pascal DUBUS** *(portrait complet : voir section Amitiés Clefs)*

Hotlineur PC de longue date à Club-Internet. Spécialiste Windows 95 et NT, expert ADSL et RNIS. Bon technicien — sans patience à long terme : capable d'écouter pendant trois heures une cliente se planter au téléphone dans l'installation de son kit Club-Internet, et de l'envoyer bouler d'un seul coup. Plus âgé que Mathieu et ses potes — environ 40 ans quand eux en avaient 25.

**La fin**

En 2001, rachat par T-Online (groupe allemand). Tout change. Tout le monde pose sa démission. Mathieu se pointe de moins en moins. La responsable RH, Ariane COURTOIS de VICOSE, tente de lui coller une faute lourde pour le virer. Mathieu l'aide et part après plus de 5 ans de bons et loyaux services, sans indemnités.

En 2009, soirée aux "Planches" pour fêter les 15 ans — et la mort — de Club-Internet (avalé par SFR). L'idée de créer une association des anciens naît ce soir-là. AnSo est présente, ainsi que Jean-Baptiste LEMONNIER ("Jybhe"), membre bénévole WDA et musicien MAO. En 2010 : création officielle de **Club-Replugged** — Mathieu Président, AnSo Trésorière. Il ne reste que ces deux-là à tenir le truc. https://www.club-inter.net

---

### OGER International (2008)

**Contexte général**

OGER International est une grande boîte d'architectes et d'ingénierie, spécialisée dans les marchés d'Afrique du Nord et du Moyen-Orient, locaux à Saint-Denis (93400). Durant la période de Mathieu, le projet phare était la construction d'une énorme université en Arabie Saoudite, commanditée par un prince saoudien (identité inconnue de Mathieu). OGER ne prenait que des prestataires — ainsi que Charles de LEUSSE et Mathieu pouvaient être virés du jour au lendemain. Charles avait été orienté vers OGER par la société de prestation dans laquelle il s'était inscrit après Club-Internet ; il a pistonné Mathieu en retour de bâton (Mathieu l'avait lui-même pistonné partout auparavant, notamment chez Club-Internet). Charles est à la base un littéraire ; c'est Mathieu qui lui a appris l'informatique via la WDA.

**L'équipe informatique**

3 techniciens pour l'ensemble de la boîte. Responsable d'équipe : Eric (sympa). Responsable télécoms : nom oublié. Juste derrière leur bureau : le bureau de M. BANGRATZ et de sa secrétaire.

**M. BANGRATZ** : Responsable informatique de la boîte. Vieux, gros, con — avait arrêté l'informatique à l'époque des disquettes 5 pouces 1/4. Devait dépasser les 60 ans. Mathieu l'appelait "Mr B." — ce qui l'énervait, Mathieu s'en fichait.

**La secrétaire de M. BANGRATZ** : Un soir où le plateau était désert, elle a fait rentrer Mathieu dans son bureau sous un prétexte professionnel, a fermé la porte et lui a dit : *"Je voudrais te faire venir chez moi... tu comprends de quoi je parle ? On pourrait faire ça régulièrement..."* Mathieu s'est levé, l'a remerciée poliment et est parti. Portrait : petite, cheveux courts bruns, environ 45 ans, bottes en cuir sur jupe serrée. Elle cherchait visiblement un plan sexe avec un p'tit jeune. Elle a été très frustrée d'être recalée par Mathieu. Cela à participé à la sortie de Mathieu d'Oger.

**Organisation des plateaux**

Chaque technicien gérait un plateau. Au départ, Mathieu était sur un plateau avec des architectes sympas, tous prestataires eux aussi, qui venaient bosser avec leur propre matériel — il s'assurait juste que leur matos fonctionnait avec l'infrastructure en place (traceurs A0, A3, imprimantes, serveurs de dépôt de plans, etc.). Parce qu'il était consciencieux, on lui a ensuite confié le plateau des Saoudiens.

**Le plateau des Saoudiens**

Clients absolument détestables. Littéralement chargés de thunes, obèses, hurlant en anglais sur tout le monde. Leurs secrétaires : des Libanaises, très dociles et soumises. Rituel quotidien : arrivée le matin, départ à midi en limousines bouffer sur les Champs-Élysées, retour à 15h pour continuer à gueuler. L'un d'eux a exigé que la fenêtre de son bureau soit inversée dans son sens d'ouverture : les services généraux ont dû venir dégonder et refaire la fenêtre en PVC/alu pour satisfaire son caprice. Les architectes eux-mêmes se foutaient d'eux dans leur dos — les types demandaient à voir tous les plans mais étaient incapables de les lire. Les archis leur expliquaient *"read it in this way... this is the North... here... look..."* tout en levant les yeux au ciel.

**L'incident du couloir**

Un Saoudien siffle Mathieu dans un couloir alors qu'il s'apprêtait à entrer dans un local de baie de brassage. *"HEY YOU ! COME HERE !"* — Mathieu ne répond pas (il n'est pas un chien). *"HEY YOU, IT'S AN ORDER ! COME HERE !"* L'étage commence à se mobiliser pour voir. Mathieu se retourne, marche vers lui en le regardant dans les yeux : *"You, LISTEN TO ME. I'M FRENCH, I'M NOT YOUR SERVANT. YOU HAVE TO PLACE AN ORDER ON OUR BACK-OFFICE. Bye MISTER."* Le Saoudien n'a pas apprécié. Une des secrétaires libanaises a soufflé à Mathieu : *"Tu aurais pas dû lui parler comme ça, il a pas aimé, tu vas te faire virer..."* Mathieu lui a répondu qu'il s'en fichait, qu'on ne lui donnait pas d'ordres, qu'il était cadre et qu'il y avait des process.

**Matthew WEAVER**

Responsable américain du plateau Saoudien. Texan pur souche en costard, bonne école, fils boyscout archétypal — femme look First Lady, fille habillée en Prada, photo de famille devant le drapeau américain : la caricature parfaite. Mais très sympa, et il avait des principes (pas ceux de Mathieu, mais des principes). Parlait très mal le français, communiquait avec les Saoudiens en anglais et en arabe. Venait toutes les semaines en avion (payé par OGER) pour contrôler l'étage. Après l'incident du couloir, il a convoqué Mathieu dans son bureau : *"Hey... Mathew... Come here... come take a coffee with me..."* Il lui a expliqué en anglais (et en français approximatif) qu'il ne fallait pas parler comme ça à ces gens, que OUI ce sont des débiles, mais des débiles qui ont de l'argent... *"Halalalla Mathew... Vous les Français, vous ne savez pas faire de l'argent... Si toi have a pb with Saoudians, come here, viens me voir, je gère pour toi. Mais don't talk again with us..."* Mathieu est toujours en contact avec lui sur Facebook et Linkedin. Matthew est reparti travailler aux États-Unis.

**Arnaud BALAIRE**

Collègue sympathique rencontré à OGER. Mathieu et Charles ont sympathisé avec lui et l'ont emmené dans les soirées de Franck BOMPANI et dans les Katas (GAN). Mathieu est brièvement sorti un soir avec une des copines d'Arnaud (petite brune aux cheveux cours et frissés). Arnaud avait un frère jumeau qui ne travaillait pas chez OGER. Mathieu a toujours les coordonnées d'Arnaud.

**Pascal DUBUS** *(portrait complet : voir section Amitiés Clefs)*

Environ six mois après son arrivée chez OGER, une fois son trou fait, Mathieu l'a fait rentrer comme spécialiste à sa place sur l'étage des Saoudiens. Profil idéal : son anglais était meilleur que celui de Mathieu, et son côté très docile lui permettait d'obéir sans sourciller aux Saoudiens sans déclencher d'incident.

Mathieu lui a aussi obtenu un bureau dédié. Pascal lui disait au début : *"Mais Mathieu, j'ai pas besoin d'un bureau, juste un ordi posé dans un coin me suffit moi..."* — Mathieu lui a expliqué qu'en qualité de responsable technique de l'étage saoudien, il devait pouvoir garder des choses sous clef. Bureau obtenu. (Mathieu partageait lui-même son propre bureau avec 4-5 personnes.)

Un soir, sous la pression trop forte des Saoudiens, Pascal a craqué comme à son habitude — il a gueulé sur Mathieu (à tort) et a même tenté de l'étrangler de rage. Charles de LEUSSE (présent ce soir-là) les a séparés in extremis : Mathieu était en train de lui tordre le bras pour le mettre à genoux et s'apprêtait à lui mettre une droite. En partant du bureau, Mathieu lui a dit qu'il ne devait plus jamais compter sur lui. Pascal a pris ses repas à part depuis au restaurant d'entreprise — *comme un petit chien abandonné*.

**Départ d'OGER — Le mail des 4 vérités**

Quelques mois après l'incident avec Pascal (date exacte floue), Mathieu a eu une enguelade définitive avec M. BANGRATZ. Pour ne pas lui laisser le loisir de le virer, il a envoyé sa lettre de démission par mail avec ses 4 vérités — non pas juste à sa hiérarchie directe, mais à l'ensemble du service technique (collègues, M. BANGRATZ, la secrétaire, les prestataires de la boîte de prestataires) ainsi qu'à tout l'étage de la boîte.

Résultat : BANGRATZ a déboulé dans le bureau des techniciens en disant à Eric : *"Tu me bloques tous les comptes de ce petit con, il ne faut pas que les gens lisent ce mail...!"* Eric lui a répondu calmement : *"M. BANGRATZ, si vous l'avez reçu, tout le monde l'a reçu. C'est trop tard."* La réaction de BANGRATZ prouvait à elle seule qu'il était lui-même techniquement obsolète.

Charles de LEUSSE a reçu quelques remontrances de M. BANGRATZ — mais sa boîte de prestataires (différente de celle de Mathieu) l'a défendu en expliquant qu'il n'était en rien responsable de l'emportement de Mathieu. Charles en a quand même un peu voulu à Mathieu jusqu'à leur propre clash de 2009.

Pascal DUBUS, lui, a été viré — conséquence directe de la vengeance de M. BANGRATZ. Bien fait pour sa gueule : on ne prend pas Mathieu à la gorge.

**Mission technique**

Gestion polyvalente d'un parc informatique VIP (Cie Aramco) et réseau (250 postes, 2 niveaux) — Windows 2000, XP, 2003, Vista & Mac OS X.4. Création de procédures de maintenance du parc, attribution de postes, rotation, administration Active Directory et Cisco (1er et 2e niveau), infrastructures et câblage réseau.

---

### Associations et Bénévolat
- #### WDA (Winter Development Association, collection 1988, personne morale 1996) :
Préservation du patrimoine numérique. Archives ordinateurs, logiciels, jeux. Bénévolement, par conviction - "si je ne le fais pas, personne ne le fera". Née d'une bande de potes (Julien, Charles, Annick), devenue fantôme après trahisons en 2009. Acquisitions par dons, achats, échanges (swaps), fusions de collections. Conservation spécialisée : isolation des composants pour éviter la corrosion, reconditionnement matériel, archivage de formats legacy (logiciels, jeux, OS anciens). Maillage européen pour échanges et préservation collaborative. Expertise en archivage web, préservation de sites historiques. Depuis 2007, collaborations avec Conservatoire national des arts et métiers (CNAM), Bibliothèque nationale de France (BNF), Centre national de la recherche scientifique (CNRS), Cité des sciences et de l'industrie pour bénéficier de l'expertise sur le patrimoine numérique. Méthodes : préserver et restaurer les pièces, trouver des pièces d'origine ou les reproduire grâce à des imprimantes 3D. Volume approximatif : 500 m3 de matériels répartis sur 3 antennes nationales, projet de regroupement sur le Domaine Saint-Antonin. (Rappel : les initiales WDA signifient Winter Development Association, en référence au pseudo David WINTER utilisé par Mathieu pour la programmation en BASIC.) **Album Google Photos public des dernières acquisitions (legs d'intérêt depuis le 15/06/2007) : https://photos.app.goo.gl/H6dgWy5TBnLmWcsq6 — Nom : [WDA] - Dernières Acquisitions. À consulter pour visualiser la nature et la diversité des pièces collectées.**
- **Pascal DUBUS (membre bénévole WDA, ~2001-2008)** : Sans emploi depuis le rachat de Club-Internet, Pascal a squatté la WDA à la Villa Jacquemont quasi quotidiennement pendant des années — membre bénévole de fait, n'ayant jamais rien versé ni cotisé. Mathieu le voyait presque tous les jours. Portrait complet : voir section Amitiés Clefs. Suite : voir section OGER International (2008).
- **2005** : La **WDA** sauve l'intégralité du travail et du contenu de la communauté rétro-gaming **French-Kiss** d'Aix-en-Provence.
- **2009** : La **WDA** sauve une bonne partie du travail et de la collection **CPC-Hardware**, gérée par l'ancienne communauté CPC-Hardware.com.
- **2017** : La **WDA** sauve plus de 60 % de la collection **AntéMémoire** de l'ancien Musée de l'informatique de Paris.
- **2019** : La **WDA** sauve l'entière collection de l'association **BIOS** de Rouen.
- **2019** : La **WDA** sauve la fin de collection **CPC-Hardware**, légué par Gérard NICOLAS.
- **2026** : La **WDA** sauve le patrimoine matériel de **Fnet**, tout premier fournisseur d'accès à Internet grand public en France.
- #### TOUN (fondée avec AnSo)** :
Gestion du Domaine Saint-Antonin, loi 1901.
- #### Faune Sauvage Sud (FSS, 2021) :
Protection faune sauvage, refuge sans chasse sur 100ha, Natura 2000.
- #### Club-Replugged :
Mémoire collective Club-Internet.

### Photographie

#### PhotoMat — Statut et structure
Activité créée en pratique dès **2008**, déclarée officiellement le **08/01/2010** à l'AGESSA (Association pour la Gestion de la Sécurité Sociale des Auteurs) sous le régime **Artiste-Auteur Photographe** (SIRET 519 384 226 00014, APE 90.03A). Nom commercial : **PhotoMat**. La formalisation a été motivée par Franck BOMPANI (ami de Julien BORNSTEIN), premier client régulier de Mathieu en photo événementielle et qui devait lui-même se mettre en règle.

Ce statut Artiste-Auteur est acquis **à vie** et n'implique aucune cotisation tant que les plafonds de revenus artistiques ne sont pas dépassés -- seuils que Mathieu n'a jamais atteints (tarif pratiqué à l'époque pour les amis : Environ 80 € TTC par soirée). Facturation autorisée **avec TVA** (montant TTC). Si les plafonds annuels étaient un jour dépassés, les droits AGESSA seraient réexaminés -- hypothèse purement théorique à ce stade.

#### Activité événementielle (2008-2010)
Principal débouché : Photos événementielles Parisiennes, notamment les soirées "Metro Boulot Bateau" (MBB) du jeudi soir sur la péniche **Concorde Atlantique** (quai Anatole France, Paris 7e), organisées par Julien BORNSTEIN et Franck BOMPANI. Julien BORNSTEIN (ancien hotlineur PC à Club-Internet, fondateur de ParisBouge.com) avait présenté Mathieu à Franck, qui organisait aussi des ventes événementielles plusieurs fois par semaine sur Paris. Dernière facture : **juillet 2010**. Arrêt de l'activité rémunérée suite à une dispute avec Franck, un milieu décrit par Mathieu comme peu recommandable (drogues, alcool). Quelques prestations ponctuelles pour la boutique Replay (2012-2013) sans prétention commerciale.

#### Oldelaf / Olivier DELAFOSSE
En 2009, Mathieu a réalisé une prestation photo **bénévole** pour **Oldelaf** après avoir découvert leur concept via le clip YouTube **"Le Café"**. Il a noué le contact avec **Olivier DELAFOSSE**, qui l'a ensuite redirigé vers son impresario. Invitation acceptée : Mathieu a couvert le spectacle d'Oldelaf à l'**Européen** (75017), ce qui a renforcé son lien avec le groupe et le monde de la variété humoristique.

L’expérience Oldelaf a été marquée par un cadeau symbolique : une affiche A3 promotionnelle pour le concert de l'**Olympia** du **30/01/2010**, qu'Olivier DELAFOSSE a signée au marqueur noir « Pour le + sportif des Mathieu du monde de la part des - sportifs des chanteurs de variété », des autocollants promotionnels à diffuser et 2 invitations pour le concert de l'Olympia. L'affiche est encadrée dans la chambre 3 du Domaine Saint-Antonin. Le concert de l'Olympia a été suivi par Mathieu et AnSo, sur invitation.

Le 10/12/2010 à 20h00, Mathieu et AnSo ont également assisté au concert d'Oldelaf à l'**Alhambra** (Paris 10), deux invitations initialement facturées 24,20 € la place. La soirée était le cadeau d'anniversaire public d'Oldelaf et l'invitation venait de **"Monsieur D"** de l'époque, avec qui Mathieu est resté ami sur Facebook. Il est devenu écrivain.

#### Fanny CALVEZ et ses formations — Prestations PhotoMat
Fanny CALVEZ, amie et chanteuse, a été une figure importante du parcours PhotoMat de Mathieu. Ses formations ont fait l'objet de prestations photographiques bénévoles, plus exactement des prestations artistiques bien réelles, confidentielles et professionnelles à la fois.

- **2012 (07/07)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern** (Les Halles, Paris). Mathieu a les photos.
- **2012 (17/07)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (26/07)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (27/07)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (30/08)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (07/09)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2013 (29/01)** : Prestation photo bénévole — **Ambre 9** à la **Guinness Tavern**. Mathieu a les photos.
- **2012 (06/10)** : Prestation photo bénévole — **Captain FraPat** au **Glazart** (La Villette), demi-finale du **Fallenfest**. Ticket 10 euros, invité par Franck. Mathieu a les photos.
- **2013 (15/02)** : Prestation photo bénévole — **Captain FraPat** au **Petit Bain** (Paris), demi-finale du **Fallenfest**. Ticket 12 euros, invité par Franck. Mathieu a les photos.
- **2013 (22/02)** : Prestation photo bénévole — **Captain FraPat** au festival **Fallenfest**. Mathieu a les photos.
- **2013 (09/04)** : Prestation photo bénévole — **Heavy Rotation** à la **Scène Bastille**, 19h30, invitation (première partie : **Arrogant Criminals**). Ticket 15 euros sur le flyer. Mathieu a les photos et a couvert la journée comme prestation PhotoMat.

Ces prestations étaient généralement bénévoles, mais elles ont permis à Mathieu de travailler en conditions proches d'un vrai reportage : Invitations, timings, diffusion, relation avec les artistes, suivi de production et transmission de visuels. C’est un bloc PhotoMat essentiel, car il relie le métier de photographe à sa proximité avec le milieu musical de Fanny CALVEZ.

#### SubParty -- Photographe officiel et staff (2008-2010)
Mathieu a également été **photographe officiel bénévole des SubParty parisiennes** (~2009-2010) -- des flashmobs festives dans les rames du métro, tolérées par la RATP, organisées par des collectifs underground. Point de rendez-vous divulgué la veille seulement, ambiance underground. Parfaitement en phase avec sa sensibilité (Subway vu 600+ fois, repérages illégaux dans le métro parisien).

Mathieu fait partie du **staff organisateur** des SubParty parisiennes. Les SubParty (contraction de Subway + Party, parfois appelées Party Terrorist) sont des flashmobs festives : des centaines de participants investissent une rame de métro pour faire la fête, tolérées tacitement par la RATP. **Senami AYITE** (surnommé **"Sen"**), co-organisateur du staff, avait repéré les photos de Mathieu et l'a directement recruté. Mission entièrement bénévole. "Bordel pas possible, mais fun." Sen était un gars un peu paumé qui zonait en fac ; il co-organisait les SubParty avec ses potes pour passer le temps. Il bégayait.

Liste des SubParty auxquelles Mathieu a participé en tant que photographe officiel et staff :
- **Sub Party 04** -- 06/07/2008 -- Départ gare de Gallieni -- Photos archivées.
- **Sub Party 05** -- 31/10/2008 -- Départ gare d'Austerlitz -- Photos archivées.
- **Sub Party 06** -- 29/12/2008 -- Départ gare de Nation -- Photos archivées.
- **Sub Party 07** -- date inconnue -- Photos introuvables.
- **Sub Party 08 Carnaval** -- 14/11/2009 -- Édition double-étoile.
- **Sub Party 09 Black & Red** -- date inconnue -- Photos introuvables.
- **Sub Party 10** -- date inconnue -- Photos introuvables.
- **Sub Party 11 Les Sports d'Hiver** -- 13/06/2010 -- Départ gare Louis Blanc (Paris 10e) -- Photos archivées -- **Dernière SubParty** : la RATP a mis fin à la soirée, expulsant tout le monde à l'extérieur. Fin du staff originel. Mathieu n'en fera plus jamais d'autres.

#### Rocky Horror Picture Show -- Photographe officiel bénévole (mi-2011 à fin 2012)
Première visite au **Studio Galande** (42 rue Galande, Paris 5e) le **11/04/2011**, avec un couple d'amis et AnSo. Mathieu glisse sa carte PhotoMat dans le chapeau. Ses coordonnées semblent perdues. Il les relance lui-même -- le Replay est à 200m du Galande. La gérante de la troupe, **Brigitte PISTOL**, le reconnaît immédiatement, s'excuse, et lui propose de venir dès le vendredi suivant. Mission entièrement bénévole, par amour du film. Une expérience dont Mathieu est très fier.

Pour son anniversaire du **03/09/2011**, toute la troupe lui dédicace le **Blu-Ray édition 35e anniversaire** du film (sorti le 19/10/2010 en édition 35e anniversaire par 20th Century Fox Home Entertainment). Conservé au Domaine Saint-Antonin.

Sessions photographées confirmées : **08/07/2011**, **13/08/2011**, **21/04/2012**, **05/05/2012**, **12/05/2012**, prestation privée hors Galande **21/05/2012**, **26/05/2012**, **16/06/2012**, dernière session : **14/07/2012**. Activité estimée : mi-2011 à fin 2012.

#### Matériel photographique principal
**Canon EOS 450D (Rebel XSi)** : Premier reflex numérique pro utilisé pour PhotoMat, adoré. A rendu l'âme en pleine prestation photo pour le **Groupe Ambre 9** (de Fanny) / Clapet bloqué à environ 250.000 déclenchements. Pièces détachées revendues, boitier conservé en souvenir dans le bureau de Mathieu au Domaine Saint-Antonin.

**Canon EOS 7D** : Acheté neuf à sa sortie à la **FNAC des Ternes** (Paris 17e), avec Anne-Sophie LESAGE-MÜNCH, qui observait, à juste titre, que la dépense n'était pas strictement nécessaire. Toujours en possession de Mathieu en 2026, en état de marche. **Actuellement rangé avec tout le matériel photo dans le bureau de Mathieu au Domaine Saint-Antonin.**

**Objectifs**** : Préférence absolue pour les **focales fixes**, les zooms ne l'intéressent pas. Objectif de prédilection : le **Canon EF 50mm f/1.8** (le fameux "cinquante fixe"). Par plaisir artistique, Mathieu monte aussi des **optiques Canon FD** (monture vintage pré-autofocus) sur ses boitiers EOS via des **bagues d'adaptation chinoises**, avec mise au point manuelle intégrale, en totale cohérence avec sa sensibilité d'archiviste.

**Matériel immersif et aérien (360° et drone)** : Mathieu conserve et utilise plusieurs équipements dédiés à la photographie immersive et aérienne, notamment des caméras 360 degrés (**LG Cam**, **Ricoh Theta**, **GoPro MAX** et **GoPro MAX 2**) ainsi qu'un drone **DJI Mavic Air 2**, utilisés entre autres pour ses contributions bénévoles sur Google Maps (**Google Local Guide**).

### Gestion Foncière
Domaine Saint-Antonin : Commodats, association TOUN. Philosophie non prédatrice, écologique.

### Sites Web
Développeur de sites personnels : mathieu.charreyre.net (carte visite), wda-fr.org, saint-antonin.net, faunesauvagesud.org, etc. Architecture vanilla, légère, accessible.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 5. Connaissances Techniques : Expertise Numérique et Développement

Mathieu est un tech jusqu'à la moelle, puriste et exigeant.

### Compétences Clefs
- **Admin systèmes & réseaux** : Maîtrise profonde.
- **PHP/MySQL à l'ancienne** : Code robuste, compréhensible. Pas de frameworks mousse.
- **HTML/CSS/JS** : Maîtrisés, sémantiques, accessibles.
- **Back-office maison** : Modulaire, sans CMS.
- Obsession du fonctionnel : Abstractions agacent, abstractions inutiles énervent.

### Style de Code
- Vanilla JS prioritaire (pas de frameworks lourds).
- HTML5 accessible, CSS moderne (Grid, Flexbox, variables).
- Code propre, commenté en français.
- Pas de jQuery, pas de verbosité, pas d'over-engineering.
- Modifications : Avant/après, garder commentaires.

### Projets Techniques
- Sites mono-page légers (https://mathieu.charreyre.net).
- Gestion Grid/CSS pour interactivité.
- Toasts JS, logs back-office, backups BDD.
- Conservation matérielle : isolation des composants pour éviter corrosion, reconditionnement d'objets high-tech vintage. Archivage formats legacy : logiciels, jeux, OS anciens. Maillage européen pour échanges préservation.
- Responsive mobile-first, accessibilité (ARIA, focus).
- Hébergement o2switch, PHP 8.1+, MySQL/MariaDB.

### NAS et serveurs persos.
Cinq NAS Synology à Paris (Faisanderie), quasiment tous en 2 × 6 To :
- **DS214+** (192.168.0.105 - WDA-01) : **SYNister**, 2 disques Western Digital 6 To WD60EFZX-68B3FN0, RAID 1. serveur WDA.
- **DS218** (192.168.0.106 - WDA-02) : **SYNthol**, 2 disques Western Digital 6 To WD60EFZX-68B3FN0, RAID 1. serveur famille.
- **DS216** (192.168.0.107 - WDA-03) : **SYNtaxe**, 2 disques Western Digital 6 To WD60EFRX, l'un en 68L0BN1, l'autre en 68C5ZN0, SHR. serveur DivX / Torrent.
- **DS214** (192.168.0.108 - WDA-04) : **SYNthese**, 2 disques Western Digital 2 To WD20EFRX-68AX9N0, RAID 1. serveur de vidéo-surveillance.
- **DS215j** (192.168.0.109 - WDA-05) : **SYNtaxError**, 2 disques Western Digital 6 To WD60EFRX-68L0BN1, SHR. serveur perso. Depuis décembre 2026, le second disque a des erreurs de redémarrage.

### Véhicules & Conduite
#### Permis de conduire ###
Mathieu n'a jamais passé le permis de conduire. Plus généralement, il n'a aucun diplôme officiel... Pas de BAC, pas de BEPC, pas de BAFA, pas de permis deux-roues motorisé. Son parcours s'est construit entièrement hors des voies classiques.

Quand Mathieu a eu 20 ans (**env. 1996**), son père **Henri CHARREYRE** a décidé que sa dernière forme d'éducation serait d'offrir à son fils le permis de conduire. Pour Henri, c'était intolérable qu'un fils de vingt ans n'en ait pas encore un. S'il savait : Mathieu a 50 ans, et il n'a toujours pas de permis. Le pauvre.

À l'époque, il vivait à la Villa Jacquemont. Mathieu a finalement cédé aux relances de son père et s'est inscrit à une auto-école des Batignolles, face au marché couvert, rue Lemercier (faut pas pousser, prendre la plus proche de la maison).

L'auto-école était tenue par une dame d'une soixantaine d'années, portrait craché de la soeur supérieure de Soeur Marie-Thérèse des Batignolles : Cheveux tirés en arrière, queue de cheval, petites lunettes rondes, air froid, poil au menton et un début de moustache. Elle s'occupait surtout de l'administratif. Son frère, le moniteur de conduite, était dépressif, sous tranquillisants, affalé sur le canapé de la salle d'attente. Deux de tension. Il sortait apparemment d'un burn out depuis son précédent métier de pilote de rallye.

Première heure de conduite (quasi la seule) : Ils partent en 205 rouge sur le périphérique de Paris pour voir comment Mathieu conduit. Il sait conduire depuis l'adolescence, ce n'était pas une découverte. ils roulent, ils roulent ... Et le type s'endort côté passager, tête contre la porte. Mathieu ne le réveille pas : Il a payé, il n'est pas payé pour être le réveil du moniteur. Son statut d'éléve d'auto-école le protège de toute sorte de risques. Il roule, il s'éclate.

Au bout d'un moment (un bon moment, Mathieu s'est paumé plusieurs fois), ils arrivent à Marne-la-Vallée. Il a dû y passer au moins deux heures. Il croise un panneau Euro Disneyland. Il y klaxonne en boucle. Le moniteur d'auto-école finit par se réveiller puis l'engueule de ne pas l'avoir réveillé. Mathieu lui répond que ce n'était pas dans ses attributions.

Le moniteur lui demande de s'arrêter dans un café pour prévenir sa soeur au téléphone. À l'époque, il n'y avait presque pas de mobiles ; il fallait trouver un café ou une cabine. Le moniteur part au comptoir du bar, prend un café, appelle sa soeur. Elle lui tombe dessus au téléphone : Des tonnes de gens attendent leur leçon à Paris, elle est folle d'inquiétude. Il revient dans la voiture et l'engueule encore. Mathieu le remet à sa place.

Ils arrivent enfin à Paris par la place des Trois Obus, Porte Saint-Cloud. Le moniteur lui demande à nouveau de se garer là pour aller prendre un remontant avant d'affronter sa soeur. Il repart dans un café. Un flic contrôle alors Mathieu dans la voiture. Mathieu dit qu'il est élève et que le moniteur est au bar. Le flic ne le croit pas, puis va parler au moniteur. Le moniteur revient et l'engueule : « Vous n'étiez pas obligé de dire que j'étais au bar ». Mathieu lui répond qu'il n'est responsable de rien et qu'il ne veut pas d'ennuis.

Au total, environ quatre heures de conduite. La soeur (diretrice de l'auto-école) lui tombe dessus : Il est "irresponsable". Elle annonce que les prochaines heures se feront exceptionnellement avec elle. Pas la même rigolade.

Quelques jours plus tard, elle le fait tourner dans le quartier de Montmartre : rues minuscules, pentes à 70 %, créneaux en pente dans des places où il ne rentre pas. Rien que pour le faire chier.

Quand il avait 14 ans (**env. 1990**), il avait déjà eu une expérience de mort en BMX : rue de Boulainvilliers, un semi-remorque avait cramé un feu rouge, il pleuvait, il a glissé, il a croisé trois fois les pneus avant sans se faire écraser. Le camionneur l'a extrait ensanglanté et s'est barré. Le vélo était plié, lui couvert de sang. Il a encore des cicatrices aux coudes.

Depuis, quand il arrive à une intersection où il ne sait pas ce qui peut arriver à droite ou à gauche, il freine gentiment plutôt que de piler. Et avec cette auto-école, comme le code dit de ne pas freiner lorsqu'on est prioritaire, la monitrice a relevé la pédale de frein et appuyé sur l'accélérateur avec ses doubles pédales d'auto-école. Mathieu a tiré le frein à main. Résultat : tête-à-queue. Elle l'a viré de la voiture et de l'auto-école en disant qu'il était un "danger pour les gens". C'était sa dernière heure d'auto-école.

Pour le code, c'était sur diapositives pourries et sous-exposées. Il s'est barré en plein examen. Il ne voyait rien. Ça l'a gonflé.

Son père a été vexé de ce double incident.

#### Initiation aux engins ####
Mathieu a appris à conduire enfant à Saint-Antonin sur les gros engins agricoles du Domaine — moissonneuses-batteuses, tracteurs. Depuis ses ~15 ans, il conduit le motoculteur **STAUB des années 1950** du Domaine, sur lequel un gardien (Jean ?) avait fixé une remorque artisanale.

##### Floride (juillet/août 2001) #####
Premier vrai contact avec une voiture routière. Voyage de 3 semaines avec Laetitia LAMY et sa mère. Seul voyage en avion à l'étranger de sa vie. La mère avait loué une **Chevrolet automatique grand public** (type Malibu ou équivalent — berline familiale 5 portes, beige, clim, sans toit ouvrant) pour le tour complet de la Floride. Mathieu l'a conduite sur un parking avec Laetitia — la mère a eu la peur de sa vie, alors que Mathieu s'en était très bien sorti. Laetitia a passé son permis par la suite et a eu une Polo verte boîte manuelle offerte par sa mère. Mathieu lui avait offert un autoradio SONY MiniDisc pour aller dedans.

##### 15/08/2003 — Grand Vallon #####
Avec Dom (**Dominique MONTJOL**, tante maternelle), Eva et Charles (aucun ne possède alors le permis), sortie sur les terres du Grand Vallon (encore propriété familiale ce jour-là. Sorties ensuite au partage du 29 avril 2005, pour la sortie d'indivision de Florence VIEUVILLE). Dom conduit la **2CV Spéciale 6 blanche** du Domaine (anciennement propriété de **Mamoune** (Marie Thérèse BAUDOUIN-THUS), héritée par Fanette à son décès, et dont Dominique était la conductrice habituelle sur le Domaine). Sur place ce jour-ci, Dom laisse le volant à tour de rôle à Eva, Charles et MaT. pour apprendre le maniement des vitesses : Sur une 2CV, exercice de haute précision !

##### La 2CV et Jean-Jacques DANGLARD #####
La voiture a ensuite été progressivement vampirisée par **Jean-Jacques DANGLARD**, dernier gardien du Domaine Saint-Antonin, décédé en **2009**, marié à **Yvette AUBRÉE** (restée sur le Domaine jusqu'en **2024**, date à laquelle elle est partie en maison de retraite). DANGLARD prenait Fanette pour une idiote : il bidouillait en douce, revendait des pièces et objets du Domaine sans en référer à personne — il a notamment vendu la **cheminée d'un cabanon** du Domaine à l'insu total de la famille. Il a démonté et revendu la 2CV pièce par pièce, jusqu'au jour où la voiture est devenue dangereusement instable. Dominique a failli y laisser la vie en la conduisant : Elle a manqué de se planter dans un champ du Domaine.

##### Renault 5 "Titine" (millésime 1991, acquise 11/03/2003 — toujours) #####
R5 Five de 1991, bleue, 5 portes. Type 840104, genre VP. Date de 1ère mise en circulation : **29/01/1991** (document 2004) / **24/10/1991** (acte de vente). Propriété légale de l'**association WDA** — carte grise au nom de la WDA, toujours en vigueur. Financement justifié par les **legs WDA** (collecte et transport des dons matériels à la collection).

**Immatriculations successives :**
- **60 JPT 75** (Paris) — à l'acquisition en 2003.
- **956 AAD 13** (Bouches-du-Rhône) — depuis le **29/03/2004**, suite à changement de domicile de l'association vers **27 rue de l'Opéra, 13090 Aix-en-Provence** (adresse de Mathieu et Eva alors). Certificat délivré par la Préfecture des BdR, signé par le sous-préfet A. KESSAR, gratuit.

**Achat (11/03/2003) :** Vendeur : **Jean François LUCAS**, 16 rue Pierre Reverdy, Paris 19e. Prix : **400 €**. Document signé par **Charles de LEUSSE** en qualité de trésorier de l'association WDA, au siège de l'association à l'époque. **79 500 km au compteur** à l'achat. Anecdote : le vendeur est arrivé en vélo pliant — dépressif, phobique de la conduite. Contraint de faire la démonstration, il a défoncé plusieurs plots plastique entre deux voies sans les voir (grosses lunettes, collé au pare-brise), fendant le pare-choc avant gris. Mathieu et Charles ont négocié le prix de 450 € à 400 € au motif des dégâts ; le vendeur a accepté et s'est barré à vélo. Dominique PRADAL (voisin villa Jacquemont) est venu la garer rue Jacquemont. Réseau de conducteurs improvisés (Mathieu et Charles payaient assurance + essence) : **Nathalie BOYER**, **Roxanne** (épouse Dominique PRADAL, originaire de Monaco), **Xavière** (sa soeur), **Dominique PRADAL** lui-même. La R5 a été descendue à Aix par Dominique PRADAL lors d'une visite — Eva en avait besoin pour travailler (elle a passé son permis en habitant rue de l'Opéra à Aix). Révision complète faite le **10/06/2004** chez **TopGarage** à Aix-en-Provence (sortie le **14/06/2004**) — la voiture en avait bien besoin. Eva l'a utilisée de 2004 à 2005 pour ses déplacements professionnels. Avant de rejoindre Saint-Antonin, elle a stationné quelque temps dans le parking d'un lotissement de voisins et amis de la rue de l'Opéra. Actuellement dans la **bergerie du Domaine**, moins de 85 000 kms. Mathieu a promené Ambre dedans quand elle était petite pour l'endormir. L'a conduite entre Aix et Jouques en évitant les gendarmes. **Dernière révision : 2005 (Eva).** Carrosserie bien abîmée ; intérieur correct. Les pneus ont fini par éclater -- elle dort sur leurs restes. Pas roulé avec depuis aussi longtemps que la Polo (3-4 ans minimum).

##### Charles de LEUSSE et la camionnette — Carrefour de la Fourche #####
Après avoir passé son permis, Charles de LEUSSE assurait de temps en temps des transferts de matériel WDA entre la maison de campagne du père de Julien GAUTIER à Chartres et le siège WDA à la Villa Jacquemont, ainsi que des débarras de matériel électronique DEEE pour la WDA. Un jour, avec une camionnette de location, Mathieu à bord, Charles a confondu frein et accélérateur au **carrefour de la Fourche** (direction avenue de Saint-Ouen) : au lieu de freiner, il a accéléré. La camionnette est montée sur un poteau et une barrière. Personne blessée, mais l'accident aurait pu être mortel. Résumé du talent de Charles au volant : réflexes nuls.

##### AMC Pacer D/L 1976 — "La Garthmobile" (2001 – ~2008/2009) #####
Voiture américaine, 6 cylindres en ligne, 160 chevaux, 1,6 tonne, boîte automatique américaine. Importée par **Jean-Charles Automobiles** à l'époque. Couleur d'origine orange, repeinte en **vert militaire et noir** par le vendeur. Achetée en **2001** à **Michel VICIDOMINI** — pote et voisin de Mathieu à la Villa Jacquemont, en face de son studio (RdC) — pour **3 500 € en 3 chèques**. Michel avait promis d'encaisser les chèques mensuellement ; il les a tous posés d'un coup. Mathieu gagnait bien sa vie à l'époque, il a pu absorber. Michel avait une société **VICIDOMINI** (maillots de bain, concurrent de Gotcha), basée villa Jacquemont.

Mathieu était tombé amoureux de cette voiture parce que c'est la **Garthmobile de *Wayne's World*** — l'un de ses films fétiches. Il en était extrêmement fier. La nuit de l'achat, il a dormi dedans dans le parking de la rue Lemercier — la banquette arrière en cuir baké était particulièrement confortable. La voiture stationnait soit dans le hangar de Michel (visible de la fenêtre du studio), soit dans un **parking privé derrière une vitrine au carrefour Lemercier/Jacquemont**, visible depuis la rue. De nombreux potes l'ont conduite, photos à l'appui : **JB** (ASLANIAN), **Pierre-Jean SAUVÉ**, **Fred** (collègue EDF), **Vincent BAUDIN** (qui la bricola parfois).

Stationnement devenu galère à Paris : le propriétaire du parking privé de la rue Lemercier, apprenant que Michel la lui avait vendue, l'a mis à la porte (Michel ne lui payait rien). De **mai à septembre 2002**, Mathieu loue une place avenue de Saint-Ouen (~1 000 Frs/mois), puis part sans payer le dernier loyer. La Pacer finit souvent garée au fond de l'impasse de la Villa ou rue Jacquemont.

Anecdote bling-bling : le **11 et le 30 août 2002**, Mathieu et ses potes se rendent au **Triadou Haussmann** prendre un verre, en garant la Pacer devant l'établissement. Les passants la prenaient en photo. PJ (Pierre-Jean SAUVÉ) ou JB (ASLANIAN) était au volant. Mathieu en a les photos.

**Dernières photos : 10/07/2003.** Ce jour-là, **Alain GROS** — ami de Jean SALOMON ("Jeannot"), gérant de la société **CHAMBON GROS** (cars) — vient la récupérer pour la stocker chez lui bénévolement. Mathieu ne la reverra plus jamais. Quelques années plus tard, après la rupture avec Eva, Alain appelle : un de ses contacts veut l'acheter en même temps qu'une Trabant décorée d'une tête de Gorbatchev. Mathieu accepte — il ne peut plus la stocker, et elle risque de morfler. **Revendue ~3 000 €** via Alain. Il s'en veut encore énormément.

##### Volkswagen Polo 1.4L grise (millésime 1999, héritée 2017 — toujours) #####
Polo 1 400 cm³, 3 portes, grise. Type MWV1062C6711. Numéro de châssis / VIN : **WWVZZZ6NZYY103006**. Immatriculation : **931 BJQ 13**. Date de 1ère immatriculation en France : **31/08/1999**. Héritée au décès d'Henri CHARREYRE (mai 2017).

**Historique de propriété :** Carte grise établie au nom d'**Henri CHARREYRE** le **05/02/2008**, adresse : Route de Vauvenargues, 13490 Jouques (Domaine Saint-Antonin), délivrée par la Préfecture des BdR, signée par le sous-préfet C. TORRES. Henri en était propriétaire avant cette date (1ère mise en circulation 31/08/1999 — l'immat. de 2008 correspond à un changement de domicile ou de titulaire). Contrôle technique : visite du 18/05/2004, prochaine visite mentionnée avant le 10/11/2009.

**Seul véhicule actuellement en possession de Mathieu à être équipé de la climatisation** — la clim ne perdait pas. Utilisée au Domaine Saint-Antonin pour les déplacements locaux — sans permis, comme pour la R5. Mathieu a baladé Ambre dedans pour l'endormir sur la **D11**. Vers **2018-2019** (Ambre avait 3 ou 4 ans), il l'a emmenée seul de nuit à un **feu d'artifice à Peyrolles** — ils ont failli se faire contrôler par les gendarmes en y allant. Ils allaient aussi régulièrement faire les **courses à Jouques** avec. Un jour, un des policier de Jouques a **presque grillé** Mathieu, sachant pertinemment qu'il n'avait pas le permis. Depuis, Mathieu préfère ne plus prendre de risques : les trois véhicules de la bergerie (R5, Polo, Mercedes) **pourrissent sur place**. **Pas roulé depuis au moins 3 ou 4 ans.** Pneus en fin de vie. Pas révisée depuis avant le décès d'Henri. Mathieu soupçonne un piston fatigué (manque de puissance ressenti avant l'arrêt) ; sinon elle roulait bien. Actuellement stationnée dans la **bergerie du Domaine Saint-Antonin** avec la R5 et la Mercedes.

##### Mercedes 1992 — 231 KAC 75 (2017 — toujours) #####
Héritée au décès d'Henri CHARREYRE (mai 2017). Modèle 2010 1B11, 8 CV fiscaux, 1ère mise en circulation le 30/07/1992, immatriculée initialement au nom d'Henri CHARREYRE. Dernière révision : **vers 2016**, juste avant le décès d'Henri, sortait du garage au moment du décès. Aucune révision depuis. Après le décès, stockée **longtemps chez Grégoire DELOEUVRE à Rouen** dans son parking. Un jour, des gamins ont fracassé la vitre et arraché le cache électrique sous le volant pour tenter de la démarrer. Mathieu a pris les devants et payé un **plateau en urgence** pour la descendre à Saint-Antonin. Anne CHARREYRE voulait absolument la vendre — l'ambassade de Guinée en face du 44 rue de la Faisanderie proposait 1 000 à 1 500 € ; Mathieu a toujours refusé, par attachement au souvenir de son père. Sa mère estimait que c'était idiot. Quelques travaux à prévoir. Actuellement stationnée dans la **bergerie du Domaine Saint-Antonin** avec la R5 et la Polo.

##### Peugeot Ludix Trend 50 — rouge Vendôme (2008 — toujours) #####
Cyclomoteur 50 cm³, version LUDIX 12 TREND 50CC, type L1AAFA. Numéro de châssis / VIN : **VGAL1AAFA00149200**. Numéro moteur : **13429105**. Immatriculation : **AN 41 G**. Date de 1ère immatriculation en France : **23/08/2008** (même jour que l'achat). Adresse enregistrée à l'achat : 3 Villa Jacquemont, 75017 Paris. Débridé. Bi-places.

**Achat :**
- **Vendeur** : **2 ROUES GRANDE ARMEE**, 26 avenue de la Grande Armée, 75017 Paris (métro Étoile / Argentine). Facture n° 9727235, opérateur : Clément LELUBRE.
- **Détail facture** : Scooter LUDIX 12 TREND 50CC Rouge Vendôme : 1 299,00 € TTC / Forfait préparation : 63,00 € / Plaque 50cc + pose : 34,90 € / Casque jet ARIS NOIR MAT XL : 89,00 € / Antivol U NX ICA SRA-NF-FFMC : 89,00 €. **Total TTC : 1 459,20 €** (réglé 1 000 € par CB + 459,20 € en espèces).

**Charles de LEUSSE** a avancé ~1.500 € à Mathieu — Mathieu bossait alors encore chez OGER International et manquait de liquidités. C'est en passant devant le concessionnaire ensemble que Charles a proposé de faire l'avance. Mathieu ne l'a jamais remboursé — l'une des rancoeurs que Charles lui reproche pour avoir rompu le contact. **Cyrille ROBIN** l'a confirmé plus tard : Charles avait mal digéré de n'avoir jamais revu cet argent.

Très utilisé pour **PhotoMat** (photographies d'événements parisiens de nuit). Stationnements successifs : **cour du studio Villa Jacquemont** (jusqu'à ce que le syndic s'y oppose) → **rue devant les volets** (jusqu'à ce que les gendarmes s'y opposent) → **emplacement scooters rue de la Faisanderie devant le 44** → quand **Anne HIDALGO** a rendu les places scooters payantes, décision de le descendre au Domaine. **Descente en camion en 2023**, en même temps que du matériel WDA (a également servi pour des débarras WDA à Paris et Jouques). Désormais à **Saint-Antonin**, utilisé de temps en temps. **AnSo** a appris à faire du scooter dessus : elle est allée seule jusqu'à Jouques pour s'exercer. **Dernière révision officielle** : à l'époque où Mathieu habitait villa Jacquemont (avant 2021). Depuis, entretien assuré par **Olivier TEDESCO** (mécano local, village entre Aix et Jouques ; trouvé via Facebook ou Allovoisin ; procède à domicile : il embarque l'engin chez lui et le rapporte une fois révisé).

##### Aprilia Rally 50 (millésime 1996, acheté le 21/07/2014 — toujours) #####
Scooter 50 cm³, type HD00 (facture) / MD00 (cartes grises — probablement faute de frappe OCR, c'est bien le même véhicule). Numéro de châssis : **50369**. Numéro de moteur : **220413**. Immatriculation : **DC 121 X**. Date de 1ère immatriculation en France : **01/05/1996**. **Non bridé** (obligation de bridage inexistante sur les 50cm3 en 1996). Depuis, entretien assuré par **Olivier TEDESCO**.

**Historique de propriété :**
- **17 mai 1996** : Achat neuf chez **L'ART MOTOS**, concessionnaire Aprilia, 154 avenue Michelet, 13300 Salon-de-Provence (RCS 331 677 088 00014). Acheteuse initiale : **Mme HOLYAK Claudine**, 228 rue du Traconnaire, demeure des Hôpitaux, 13140 Miramas. Prix TTC : ~13 350 F (lecture OCR facture : 1 336 000 F, vraisemblablement en centimes). Cadeau joint : 1 casque SHARK + antivol (valeur 900 F). Coloris d'origine selon facture : **bleu** — Mathieu se souvient de **jaune poussin**, contradiction possible entre coloris catalogue et coloris réel livré, ou erreur de lecture OCR.
- **21 juillet 2014** : Achat par Mathieu auprès de **Patrick et Brigitte GAUTIER**, Miramas, pour environ **400 €**. Le scooter était déjà repeint en **noir mat** par les GAUTIER — la peinture s'écaille de partout.
- **15 septembre 2014** : Premier certificat d'immatriculation au nom de Mathieu CHARREYRE. Ancien propriétaire mentionné : **BRIGITTE GAUTIER**, 18 impasse des Chênes, 13140 Miramas. Mention manuscrite sur le document : "Vendu le 1 10 2014" + signature.
- **17 avril 2015** : Second certificat d'immatriculation (mise à jour définitive). Adresse enregistrée : Route Départementale 11, 13490 Jouques.

Contexte d'achat : Mathieu était à Saint-Antonin avec **Grégoire DELOEUVRE** (alias Greg, alias Caféine) pour un grand chantier de remise en état du Domaine — ses parents n'y allaient plus depuis longtemps, tout était à retaper. Greg ne travaillait plus à ce moment-là, ils ont pu passer **environ un mois** là-bas tous les deux à tout retaper. Greg a testé l'Aprilia. L'idée : avoir un moyen de locomotion autonome une fois le départ de Greg. Au cours de cet été, ils sont également allés tous les deux faire les **Calanques**.

Mathieu l'utilise toujours au Domaine. **Jamais révisée officiellement** -- entretien assuré uniquement par **Olivier TEDESCO** (mécano local, entre Aix et Jouques). Les scoots vont bien. Stationné dans la **bergerie du Domaine Saint-Antonin** avec le Ludix et les voitures.

##### Époque Lime / DOTT (2018 — 1er septembre 2023) #####
Dès le lancement des trottinettes en libre-service à Paris (été 2018 — Lime, Bird, puis DOTT et Tier), Mathieu prenait régulièrement une trottinette pour emmener ou récupérer **Ambre à l'école Saint-Honoré d'Eylau**. Abonnement mensuel à **~30 €**. Pratique et amusant. Dernière photo connue avec une trottinette DOTT : **octobre 2022**. Après le référendum parisien du **2 avril 2023** (89 % de votes pour l'interdiction), les opérateurs ont cessé leurs services le **1er septembre 2023** — Hidalgo avait encore frappé.

##### INMOTION S1 (09/03/2023 — toujours, Paris) #####
Achetée neuve le **09/03/2023** pour **1.500 €** chez **GYROROUE SHOP**, 101 boulevard Voltaire, Paris. Vendeur excellent, très bons conseils. Achat anticipé avant la fin officielle des trottinettes libre-service, pour continuer à emmener et récupérer Ambre à l'école. Le soir même de l'achat, à **17h45**, Mathieu allait chercher Ambre à Saint-Honoré d'Eylau en surprise, elle a adoré. Stationnée à Paris en permanence : Rentrée dans l'entrée de l'appartement de la Faisanderie (RdC, accès direct depuis la rue). Emmenée une fois à Saint-Antonin (en train Paris-Aix — 25 kg de bonheur dans les bras) : S'est révélée utile pour les courses à Jouques. AnSo elle-même, qui n'apprécie pas les trottinettes, l'a utilisée pour aller à Jouques. Mais sinon, elle reste à Paris à 100 %. Révision annuelle déposée le **7 avril 2026** chez **Repair and Run Paris Étoile**, 1 rue de l'Arc de Triomphe — **2 078,4 km au compteur** alors. Récupérée le 8 avril 2026 ; Mathieu a dû la **redéposer le lendemain** (le pneu continuait à perdre). Récupérée à nouveau après : Réparation finalement réussie, tout semble bon désormais. Depuis, Mathieu l'a redéposée en révision toujours chez Repair and Run le 08/12/2026, pour venir la récupérer le 10/12/2026 avec Ambre (**2486 km au compteur** à ce moment la).

##### KYMCO MXU 250 (2005, acquis 25/04/2017 — toujours) #####
Quad 250 cm³ tout-terrain / route, type LS2000. Numéro de châssis / VIN : **RFB L6000041300379**. Immatriculation : **DF-589-YT**. Date de 1ère immatriculation en France : **29/07/2005**. Plaque retirée par Mathieu (usage exclusif sur le Domaine, non circulable sur route). Depuis, fonctionnel et entretien assuré par **Olivier TEDESCO**.

**Historique de propriété :**
- **21 mai 2014** : Carte grise établie au nom de M. **Jacques SERVOLES**, 29 rue Georges Onslow, 84120 Pertuis.
- **23 mai 2014 à 18h00** : Mention manuscrite "VENDU" + signature de SERVOLES. Le quad passe à un propriétaire intermédiaire (vraisemblablement la femme qui le cédera ensuite à Mathieu, ou son conjoint).
- **25 avril 2017** : Acquisition par Mathieu CHARREYRE. Origine : cherchait un autre engin pour Saint-Antonin (en complément du Peugeot et de l'Aprilia) sur LeBonCoin / Facebook Marketplace, budget max 400 €. Une femme le contacte via Facebook : elle n'a pas un scooter mais un quad à vendre, son mari a bricolé dessus sans pouvoir le réparer, ça traîne dans le jardin familial depuis 1 an, elle en a assez. Elle est à **Pertuis**. Mathieu y va en scooter. À l'arrivée : le quad est **éparpillé intégralement dans le jardin sous la pluie**, en pièces détachées. Mathieu lui signale qu'il n'a pas le permis et qu'il n'a pas que ça à faire. La propriétaire, à bout, lui propose de l'**offrir** et de le **livrer** elle-même tellement elle voulait s'en débarrasser. Mathieu accepte. Livré à Saint-Antonin gratuitement.

Mathieu le remonte entièrement seul : diagnostic — le mari l'avait démonté intégralement pour un simple **carburateur HS**. Carbu remplacé, faisceau électrique et autres pièces commandées en ligne. **Opérationnel en juin 2017** : plein d'essence, démarrage au premier coup. Performant pour un 250 : bonne puissance, bonne compression encore. Carrosserie écaillée (bleu d'origine, repeint gris militaire par l'ancien propriétaire). Révisé entièrement **par Olivier TEDESCO** (mécano local, entre Aix et Jouques) -- une révision complète qui a coûté cher. Il ne manque plus que le **carburateur et le robinet d'essence** à remplacer (vieux et abîmés). Stationné dans la **bergerie**.

##### Yamaha 125 — probablement une DT125 (2022 — toujours, cachée) #####
Achetée au black **début 2022** pour **500 €** à **Emmanuel et Élodie LEROY** (anciens exploitants du Domaine Saint-Antonin qui avaient un projet de ranch — lesquels ont ensuite cambriolé les extérieurs du Domaine ; Mathieu pense qu'ils étaient manouches). C'est probablement une **Yamaha DT125**. Destinée à permettre à **Jean-Michel FRIEDMANN** (Egnee) de faire ses rondes sur le Domaine. Egnee l'utilisait constamment, mais finissait par rouspéter que Mathieu devait payer l'essence, l'huile et l'entretien — foutage de gueule intégral. Jamais révisée sauf à la vente par Emmanuel. Egnee bidouillait dessus mais, comme c'était à sa charge financière, il faisait le strict minimum. Tout est à reprendre dessus -- elle roule, mais à peine. Depuis le départ brutal d'Egnee (novembre 2023), la moto est **gardée cachée** dans la bergerie (Mathieu pense qu'elle est volée à l'origine, vu qui la lui a vendue). Increvable comme Yamaha. Stationnée dans la **bergerie**.

##### VéloSoleX 330 (millésime 1953 — toujours, révisé) #####
Cyclomoteur 49 cm³, monoplace, 2 temps essence + huile. Numéro de série : **352658**. Fabriqué entre septembre 1953 et août 1955. Poids à vide : 28 kg. Roue 650 (spécifique aux premiers modèles). Puissance : 0,795 kW. Niveau sonore : 65 dB. *Note : il n'existe pas de Certificat de Réception Mines pour ce type de Solex.*

Achété en **1953** par **Marie-Thérèse Charlotte Louise BAUDOUIN-THUS** ("Mamoune" / "TOUN"), arrière-grand-mère maternelle de Mathieu, à Aix-en-Provence (Concessionnaire Solex Sextius, au 3 cours Sextius normalement à l'époque). Cyclomoteur familial transmis de génération en génération jusqu’à Mathieu. Entièrement rétaper grâce aux pièces de **VSX France** (site spécialisé dans la refabrication de pièces Solex). En parfait état de marche désormais. Juste le décompresseur à changer.

**Attestation sur l'honneur** établie et signée par Mathieu CHARREYRE à Jouques, confirmant être propriétaire de fait du VéloSoleX 330 n° 352658 et que l'engin n'a **jamais été immatriculé auparavant**. Démarches d'immatriculation **bloquées par la préfecture** malgré l'attestation et les caractéristiques officielles. Stationné dans la **bergerie du Domaine Saint-Antonin**.

##### Motoculteur STAUB années 1950 #####
Outil historique du Domaine Saint-Antonin. Remorque artisanale fixée par un ancien gardien ("Jean ?"). Utilisé depuis 2001 en moyenne par Mathieu pour l'entretien du Domaine. Stationné dans la bergerie. Plus trop utilisé maintenant (nécessite du super AVEC plomb).

##### MTB SUNN Duall Disc 999 (1999 — toujours) #####
VTT de descente acheté **neuf en 1999**, payé **13 490 Frs cash** (+ un petit supplément pour le faire préparer rapidement) chez le concessionnaire. Orange fluo, noir et gris métalisé — ça se voit de loin. Options : fourche hydraulique 150 mm, freins hydrauliques **Magura Louise** à mâchoires, suspension hydraulique centrale 10 cm. 13,5 kg. Mathieu en était extrêmement fier.

Raison de l'achat : Mathieu allait souvent à vélo de la Villa Jacquemont jusqu'aux anciens abattoirs de la Villette (Club-Internet) via la Petite Ceinture. Deux **Rockrider Decathlon beiges** consécutifs lui avaient été volés à Club. Il avait décidé d'acheter un vélo suffisamment impressionnant pour vivre dans son bureau, devant lui — et c'est ce qu'il a fait.

À Paris (~1999-début 2000), Mathieu faisait partie d'une **team de riders nocturnes** se retrouvant au pied de Notre-Dame le vendredi soir à 21h. Ils roulaient toute la nuit dans Paris en faisant figures et cascades. Parmi eux, un rider surnommé **"CT"** (prénom inconnu, black, excellent) lui a appris l'équilibre, les sauts, la descente d'escaliers. Mathieu ne s'arrêtait jamais aux feux rouges avec le SUNN (trop visible, trop facile à intercepter pour un voleur).

Utilisé aussi pour aller voir Julien GAUTIER à Suresnes, et pour des sorties **forêt de Fontainebleau en train avec le vélo**. Un jour à Fontainebleau : Saut raté, trop décollé, une racine l'arrête net. **Vol plané dans un arbre épaule droite. Démis de l'épaule, seul, a dû se la remettre lui-même en forêt.** Séquelle permanente : Le balancement naturel du bras droit n'est plus régulier — il lui arrive de marcher des centaines de mètres sans que le bras droit ne balance.

Emmené rue de l'Opéra puis rue Cardinale à Aix, puis laissé à Saint-Antonin. Actuellement dans la **bergerie du Domaine**. Peu utilisé (vélo de descente de 1999, alu 7005, 13,5 kg).

##### Vélos divers — bergerie Saint-Antonin #####
En plus du SUNN, la bergerie de Saint-Antonin abrite au moins 6-7 vélos : Anciens VTT femme Decathlon de Charles de LEUSSE, ancien vélo VTT d'Antoine VILLIERS, ancien Rockrider 18 vitesses première génération rouge de Mathieu (Saint-Antonin), ancien vélo de Fanette BOIZARD années 1950, et d'autres.

##### Bilan garage bergerie Saint-Antonin #####
Neuf engins motorisés y stationnent. Le détail est dans les fiches au-dessus.
- Voitures, plus roulées depuis 3 ou 4 ans : R5 "Titine" (WDA), Polo 1.4L grise, Mercedes 231 KAC 75.
- Deux-roues et quad : Peugeot Ludix Trend, Aprilia Rally 50, KYMCO MXU 250, Yamaha 125 (cachée), VéloSoleX 330 (1953).
- Outil : Motoculteur STAUB des années 1950.
- Vélos : SUNN Duall Disc 999, plus ceux du paragraphe **Vélos divers**.
Hors bergerie : l'INMOTION S1 reste à Paris, dans l'entrée de la Faisanderie.

### Matériel Informatique Personnel Historique
Collectionneur depuis l'enfance, Mathieu a accumulé une quantité impressionnante de matériel informatique personnel au fil des ans, souvent récupéré, assemblé ou acheté pour ses besoins professionnels et personnels. Voici la liste exhaustive de ses machines, consoles et mobiles, telle que présentée sur le forum WDA (https://forum.wda-fr.org/viewtopic.php?t=761), avec dates, spécifications et contextes d'acquisition.

#### Machines (Ordinateurs)
##### Obsoletes
- **1984** : Un Oric-Atmos offert par Stéphane VILLIERS. Avec quelques bouquins de BASIC, quelques jeux en cassettes ("FLIPPER", "CHESS"), un moniteur monochrome Zenith Model ZVM-123-EA de chez "General", et un lecteur de cassettes lambda noir. C'est à cause de cette bestiole que Mathieu est tombé dans la marmite du numérique.
- **1989** : Un Commodore PC 40 III (Desktop 80286-12 Mhz / 1 Mo RAM / 40 Mo HDD en carte Winchester (ISA 16 Bits)), complet, avec Clavier/souris et moniteur VGA (s'il vous plait) d'origine. Le tout acheté par son paternel à la FNAC (donc très cher... plus de 25.000 Frs de l'époque). Il tournait initialement avec un MS-DOS 4.01 et Geoworks Ensemble 2.0.
- **1992** : Un TARGA Series II (en grande tour) plus ou moins assemblé en magasin sur mesure, grâce à son cher Eric LANGOU et sa fameuse boutique "Computer Workshop" du 3 rue des Petits Hôtels, 75010 Paris (Une grande tour 80486dx2-66 Mhz / 32 Mo RAM / 250 Mo HDD IDE, et un lecteur CD Creative), pour la bagatelle de 14.990 Frs de l'époque. Il tournait initialement sous MS-DOS 5.00 et MS-Windows 3.1. Mathieu cherche à refaire cette config.
- **1996 (21 Juin 1996 exactement)** : Création de l'association WDA avec Zurmff & Karl, histoire d'officialiser un peu leur petite collection du moment, débutée en 1988.
- **2001 (23/03/2001)** : Un portable SONY VAIO PCG-FX101 Model. PCG-955C (portable Céléron - 600 Mhz / 256 Mo RAM / 10 Go HDD IDE / Lecteur CD / Modem 56K), initialement sous MS Windows 98 SE, puis passé rapidement sous MS Windows XP Pro. avec 256 Mo de RAM supp. (Acheté le 23/03/2001 pour 10.990 Frs à la FNAC d'Orléans, pour aller squatter chez TiChat.)
- **2002** : Un portable DELL Latitude CPxJ Model. PPX (portable Pentium-III - 650 Mhz / 512 Mo RAM / 20 Go HDD IDE / Lecteur DVD), récupéré au travail, il tournait sous MS Windows XP Pro. sans problème.
- **2005** : Un portable Toshiba Satellite Pro SP6050 Model. PS605E-00004-FR (portable céléron - 1,2 Ghz / 512 Mo RAM / 40 go HDD IDE / Graveur CD-ROM / Modem 56K), sous xUbuntu 6.10.
- **2005** : Un PC d'assemblage made by Mathieu-même (Une tour Antec Sonata II motorisée par un AMD Turion 64 x2 5600 / 4 Go RAM / 800 Go HDD sATA / 2xDVD-RW DL en sATA), sous MS Windows XP Pro. SP3.
- **2007** : Un Apple Mac mini Mid-2007 (A1176) (Intel Core Duo - 1.83 GHz / 2 Go RAM DDRII / 80 go HDD sATA 5400 rpm / DVD-RW) actuellement sous Mac OS X 10.6.8 (Léopard des Neiges). (Donné par cyrille.)
- **2007 (05/09/2007)** : Un Portable Apple MacBook noir 2007 (A1181) (Intel Core2Duo - 2.16 Ghz / 4 Go RAM DDRII / 320 Go HDD sATA 5400 rpm / DVD-RW DL) actuellement sous Mac OS X 10.6.8 (Léopard des Neiges). (Acheté le 05 septembre 2007 pour 1490 euros à la FNAC des Halles, Paris.)
- **2012** : Un PC d'assemblage made by Mathieu-même (Une mini-tour hp dx2300 M, puis Une micro-tour Gateway GT110 F2, motorisée par un Intel Quad core 6600 - 2.4 Ghz / 4 Go RAM DDRII / 2 To HDD sATA / DVD-RW DL en sATA / nVidia GeForce 8800 GT 512 Mo PCI Express), sous MS Windows XP Pro. SP3, puis MS Windows Seven Pro. SP1 64. (Donné depuis à AnSo82.)
- **2012 (29/05/2012)** : Une tablette Apple iPad 3 (Retina) (WiFi / 16 Go) alors sous iOS 5.1.1 / Cydia 1.1.6. (Achetée le 29 Mai 2012 pour 489 euros à la FNAC des Champs-Élysées, Paris. Donnée depuis à AnSo82.)
- **2012** : Un Portable Apple MacBook blanc mi-2010 (Intel Core2Duo - 2.40 Ghz / 4 Go RAM DDR3 / 250 Go HDD sATA 5400 rpm / DVD-RW DL) actuellement sous Mac OS X.9.4 (Mavericks), véritable Frankenstein de l'informatique puisque entièrement monté par ses soins à partir d'une poignée de portables semblables H.S.
- **2013 (10/02/2013)** : Une tablette ASUS Transformer Pad TF300T (16 Go) et son clavier, sous Android 4.2.1 Jelly Bean et rootée. (Achetée le 10 Février 2013 pour 395 euros à la FNAC Digitale, Paris).
- **2013** : Un PC d'assemblage made by Mathieu-même (Une mini-tour Fractal Design Define Mini Noir (FD-CA-DEF-MINI) motorisée par un Intel Core i7 920 - 2.66 Ghz (SLBEJ) / 16 Go RAM DDR3 1333 Mhz / 1.120 To HDD (1 To sATA 7200 rpm WD Green Caviar + 120 Go sATA SSD) / Alim. Corsair VX550W / GeForce GTX 1050 Ti 4 Go PCI Express), sous MS Windows 10 Pro. 64.
- **2017** : Un Portable TOSHIBA Satellite L775-13V (Intel Core i5 2410M - 2.30 Ghz / 8 Go RAM DDRIII / 500 Go HDD sATA 5400 rpm / DVD-RW DL) sous Windows 10 Famille 64.
- **2018** : Un PC d'assemblage made by Mathieu-même (Une micro-tour HP-COMPAQ 500B MT motorisée par un Intel Core i3 2120 - 3.30 Ghz / 8 Go RAM DDR3 1333 Mhz / 440 Go HDD (320 Go sATA 7200 rpm + 120 Go sATA SSD) / Alim. Cooler Master GX 550W / DVD-RW DL en sATA / GeForce GTX 760 Ti 2 Go PCI Express), sous MS Windows 10 Home 64.
- **2018** : Un Portable Apple MacBook Pro 2010 (A1278) (Intel Core2Duo - 2.66 Ghz / 4 Go RAM DDRIII / 320 Go HDD sATA 5400 rpm / DVD-RW DL) sous Mac OS X 10.13.5 (High Sierra).
- **2019** : Un PC hp Z800 (bi-Xeon X5650 - 2,67 Ghz / 32 Go RAM DDRIII ECC / 250 Go sATA SSD + 1 To sATA 7200 rpm / DVD-RW DL sATA / GeForce GTX 1050 Ti 4 Go PCI Express), sous MS Windows 10 Pro. 64.
##### Actuelles
Actuellement, Mathieu utilise en parallèle :
- **2014 (04/09/2014)** : Un Apple Mac mini Late-2012 (Intel Core i7 - 2.30 GHz (3615QM) / 16 Go RAM DDRIII 1600 Mhz / 1 To HDD sATA 5400 rpm) (remplacé depuis par un SSD Crucial 500 Go) actuellement sous Mac OS 12.7.6 (Monterey). (Acheté le 04 septembre 2014 pour 759,95 euros à la FNAC des Champs-Elysées, Paris.). Utilisé actuellement dans la salle des archives de Saint-Antonin (poste de numérisation).
- **2021** : Un ChromeBook Acer Spin CP713 (Intel Core i3 - 2.10 GHz (10110U) / 8 Go RAM / 128 Go SSD HDD sATA), sous ChromeOS. (Acheté le 26 Novembre 2021 pour 599,63 euros à la FNAC des Ternes, Paris.)
- **2022** : Un Apple iMac 27" 2013 (Intel Core i5 - 3.40 GHz / 16 Go RAM DDRIII 1600 Mhz / 1 To HDD sATA 5400 rpm) (remplacé depuis par un SSD Crucial 500 Go) actuellement sous Mac OS 13.7.8 (Ventura) pour Saint-Antonin (Bureau).
- **2025 (06/03/2025)** : Un Apple Mac mini 2024 (Apple M4 - 4.4 Ghz / 16 Go RAM / 256 Go + ext. 512 Go HDD SSD actuellement sous Mac OS 26.7 (Tahoe). (Acheté le 06 Mars 2025 pour 699 euros à l'Apple Store des Champs-Élysées, Paris.). La machine principale de Mathieu à Paris.

Mathieu estime avoir eu une bonne grosse trentaine de machines au total, avec beaucoup de mutations et de frontières floues entre son matériel personnel et celui de la WDA.

#### Consoles
- **1983** : Une ATARI VCS 2600 noire 4 boutons. Avec 3 jeux : "SPACE-INVADERS" (vendu avec), "River Raid", "Berzerk". Quelle tuerie ce Berzerk.
- **1985** : Une Yeno Super Cassette Vision, pour Noël ! Avec 4 jeux : "Astro Wars" (vendu avec), "Wheelie Racer", "Elevator Fight" & "Sky Kid". Mathieu se souvient de "Elevator Fight" et de "Sky Kid" comme étant assez difficiles, mais très prenants.
- **1988** : Une Sega Master System, achetée d'occasion à un copain de classe. Avec quelques jeux comme : "Transbot" (en Sega Card), "Castle of Illusion starring Mickey Mouse", "Out Run", "Sonic the Hedgehog", "Altered Beast".
- **1989** : ENFIN ! Une Sega Mega Drive Japonaise, achetée d'occasion à un copain de classe. La, difficile de lister avec certitude l'ensemble des titres que Mathieu avait récupérés. Dans le lot, les classiques : "ESWAT", "Golden Axe", "QuackShot STARRING DONALD DUCK", "Arrow Flash", "Dangerous Seed", "Michael Jackson's MoonWalker", "Rampart", "RoadBlasters", "Sonic the Hedgehog", "Sonic the Hedgehog 2", "Streets of Rage", "Streets of Rage 2", "Kid Chameleon", "TAZ-MANIA", "Spider-Man". Dès que Mathieu était bloqué dans un jeu, il filait chez son pote José RODRIGUEZ, de la rue du Général APPERT, le "tueur de jeux". Aucun titre ne pouvait lui résister. José habitait au 18 rue du Général APPERT, 75116 Paris — ses parents étaient les gardiens de l'immeuble. Mathieu a passé beaucoup de temps dans sa chambre à le regarder passer des niveaux sur Super Nintendo, Game Boy ou Mega Drive, avant de rentrer chez lui tenter de reproduire. Grande époque. José cachait sous son lit des jaquettes de VHS porno qu'il revendait 5 francs pièce à ses potes, pour éviter que sa mère ne tombe dessus.
- **1990** : Une Nintendo Game Boy (DMG-01). Le bonheur d'emporter ses jeux avec soi, et de commencer à faire du troc entre potes. La, cela devient confus, mais bien sur : "TETRIS" (vendu avec), "Radar Mission", le génialissime "Duck Tales", "Gargoyle's Quest", "The Bugs Bunny Crazy Castle" (j'y jouais même en classe, caché dans le pupitre), "Alleyway", "Bomberman", "The Castlevania Adventure", "Chase H.Q.", "Batman: The Video Game", "The Chessmaster", "Double Dragon", "F1 Pole Position", "Gremlins 2: The New Batch", "Kwirk", "Lemmings", "Nemesis", "Othello", "Paperboy", "Q*bert", "Q*bert", "Qix", "R-Type", "Solar Striker", "Super Mario Land", "Tennis". Les heures passées à l'arrière de la BMW de ses parents, à essayer de jouer à la lueur des lampadaires lors de leurs longs voyages dans l'hexagone.
- **1992** : Une Sega Game Gear, très gourmande en piles. Pas énormément de titres, pour sa part, mais les incontournables : "Columns" (vendu avec), "Marble Madness", "Out Run", les longues parties de "Sonic the Hedgehog" aux sports d'hiver.
- **1996** : Une Sony PlayStation (SCPH-5502). Bon, la, en originaux (ou non, car c'est à cette époque ou Mathieu a découvert les joies des copies illicites...), cela devient très, très brouillon, mais de façon sure : "Rage Racer", "Bloody Roar", "Bloody Roar 2", "Cool Boarders", "Crash Bandicoot", "Crash Bandicoot 2: Cortex Strikes Back", "Devil Dice", "Destruction Derby", "Dead or Alive", "Dino Crisis", "Driver", "Hydro Thunder", "The Misadventures of Tron Bonne", "Need for Speed", "Need for Speed III", "Pandemonium", "Parasite Eve", "Rapid Racer", "Re-Volt", "Resident Evil", "Resident Evil 2", "Resident Evil 3: Nemesis", "Ridge Racer", "Road Rash 3D", "Syphon Filter", "Tekken", "Tomb Raider", "Tony Hawk's Skateboarding", "Vigilante 8", "wipEout".
- **1996 (21 Juin 1996 exactement)** : Création de l'association WDA avec Zurmff & Karl, histoire d'officialiser un peu leur petite collection du moment (depuis 1988 !).
- **2000** : La Sony PlayStation 2, achetée neuve à la FNAC ET puçée sans l'avoir déballée.
- **2008** : La Sony PlayStation 3 ("Fat") 40 Go, dans le pack "Grand Theft Auto IV", achetée neuve à la FNAC.
- **2008** : La Nintendo Wii, achetée neuve à la FNAC, pour ne pas mourir idiot, et puçée immédiatement.
- **2012** : La Sony PlayStation 3 "Slim", achetée d'occasion, et qui est restée plus de 10 ans sa dernière console salon.
- **2012** : La Sony PlayStation Vita "Pack Presse", récupérée neuve, et qui est restée plus de 10 ans sa dernière console portable.
- **2019-2022** : Plusieurs exemplaires (5 ou 6) de Google Stadia (dont la "founder édition"). Une de ses meilleures expériences consoles.
- **2021** : Une Nintendo Game Boy (DMG-01) customisée avec une coque transparente et écran IPS rétroéclairé (kit Shenzhen). Parfait pour ses parties solo de "TETRIS", "Duck Tales", "Gargoyle's Quest", "The Bugs Bunny Crazy Castle", "The Chessmaster", "Double Dragon", "Gremlins 2: The New Batch", "Qix", "Super Mario Land", "Tennis".
- **2022** : La Nintendo Switch "OLED", achetée neuve sur Amazon le 20/11/2022 pour 310,49 euros, pour pouvoir jouer avec sa fille.
- **2023** : La Microsoft Xbox One + HDD USB 2.0 de 2 To, qui lui a été gracieusement offerte par un fan de l'association.
- **2025** : La Microsoft Xbox Series X (Édition numérique 1 To blanche), achetée neuve le 17/03/2025 à la Fnac des Ternes pour 499,99 euros + Carte d'extension WD_BLACK C50 1 To.

- **2026** : Manette sans fil Xbox sur mesure, commandée le 20/06/2026 sur Xbox Design Lab. Commande **XDL-54000080715**, nommée **Casio 1**. Livrée (FedEx 496633974403). C'est désormais la manette unique et principale de Mathieu, sur Mac, sur PC et sur Xbox.
  - Corps : Zest Orange. Dos : Carbon Black. Coques de protection et gâchettes : Mineral Blue.
  - Poignées caoutchoutées à l'arrière. Croix directionnelle : Carbon Black métallique. Joysticks : Carbon Black.
  - ABXY : couleurs d'origine sur fond noir. Touches Affichage, Menu et Partager : noir sur blanc.
  - Prix de la manette configurée : 89,97 €, options comprises. Réduction GAMEPASS15 : 13,50 €. Port offert. Payé : 76,47 €. Paiement ESW Online. Livrée au 44 rue de la Faisanderie.

Actuellement, Mathieu utilise en parallèle la Nintendo Switch OLED et la Microsoft Xbox Series X.

#### Mobiles & GSM
- **1995** : Un MATRA 2050, acheté une fortune (un peu plus de 3500 Francs) avec son abonnement Itineris au BHV Hôtel de ville (Paris). 250 Francs par mois et environ 3 à 5 Francs la minute, en fonction de l'heure de la journée. Son numéro de l'époque, qui est toujours le même depuis ... Mais ici encore à 8 chiffres : 11.53.30.69.
- **1999** : Un Ericsson T28s. INCASSABLE et qui captait PARTOUT ! Mathieu venait de passer chez SFR avec un forfait "soir et week-end illimité", renommé par le grand public "Millenium". 175 Francs par mois, appels illimités le week-end et 2 à 3 Francs par minute de hors-forfait. Son numéro de mobile venait de se voir rajouter un 06 devant : 06.11.53.30.69.
- **2001** : Un Motorola V550.
- **2002** : Un Nokia 7210 rouge. Mathieu a ADORE cet appareil. Quelle qualité.
- **2008** : Un Nokia N95 8Gb. Quelle tuerie celui-ci. Mathieu a lâché à ce moment le "Millenium" pour le forfait SFR "Illymithics 3G+ 2H".
- **2010** : Un HTC Desire premier du nom. Premier vrai smartphone pour Mathieu.
- **2012** : Un LG Nexus 4. Juste PARFAIT. Mathieu venait de passer chez Free mobile, chez qui il est toujours depuis ! 19,99 € par mois (15,99 € en fait, car couplé avec son offre Freebox), appels illimités, SMS/MMS illimités et 3 Go de data, à l'époque.
- **2015** : Un HTC Desire 626, loin d'être son préféré.
- **2015** : Un LG Nexus 5X. Belle continuité du Nexus 4. Premier mobile de Mathieu avec un capteur d'empreintes.
- **2018** : Un Samsung Galaxy S6 (SM-G920F). Quelle saloperie, celui-ci. Grande déception.
- **2018** : Un OnePlus 6T MacLaren edition. Quel raffinement et quelle qualité ! Toujours chez Free mobile, mais tout en illimité (y compris les datas).
- **2022** : Un OnePlus 10 Pro qui est resté un de ses mobiles actuels, jusqu'a ce que OnePlus le paume en SAV en Septembre 2025.
- **2025** : Un Nothing Phone 3 Black. Quelle belle bête cet appareil. Pour le coup, Mathieu est passé en eSIM, toujours chez Free mobile.
- **2026** : OnePlus 13 Arctic Dawn envoyé le 13/02/2026 gratos par le SAV OnePlus en dédommagement de la perte du 10 Pro. OnePlus s'est emmelé les pinceaux (encore ...), et lui en a envoyé un second OnePlus 13 Arctic Dawn le lendemain (14/02/2026) qu'il à donné à AnSo.

Actuellement, Mathieu utilise le OnePlus 13 pour la gestion du Domaine Saint-Antonin, et le Nothing Phone 3 comme mobile principal et personnel.

#### Domotique : écosystème Google Home
Mathieu est utilisateur de l'écosystème Google Home depuis ses débuts et ne l'a jamais quitté. Il a successivement acquis des Google Home classiques, des Google Home Mini, des Nest Hub (1re et 2e génération) et plusieurs enceintes Nest Mini. En parallèle, il déploie massivement des ampoules connectées — souvent de marques chinoises moins chères : Hello, Calex, Kozii, Meross, Nous Smart. Les lumières de la Faisanderie et du Domaine Saint-Antonin sont très souvent pilotées en mode connecté.

Répartition par lieu :
- **Studio Villa Jacquemont (AirBnB)** : 2 assistants (Nest Mini + Nest Hub 2e génération), sonnette vidéo Google Nest Doorbell, détecteur WiFi CO/fumée X-Sense, radiateur connecté NOIROT à inertie sèche. La TV Sony Bravia est également intégrée à Google Home via un dongle Google TV — dans 22 m², les locataires sont aux anges et l'apprécient énormément.
- **44 rue de la Faisanderie** : au moins 5 appareils Google (Nest Mini, Nest Hub, Google Home). Parmi eux, le **Google Nest Hub Max** (le plus grand modèle, 299 €), que Mathieu avait acheté à l'époque pour sa mère Anne en fin de vie, lorsqu'elle était alitée à la Faisanderie. Elle s'en servait pour appeler Mathieu en visio ou regarder la météo. Elle aimait particulièrement la petite grenouille de l'animation météo Google. Un souvenir chargé d'émotion.
- **Domaine Saint-Antonin** : au moins 10 appareils Google répartis dans les différentes pièces du mas.
- Un dongle **Google TV** est branché à l'arrière de tous les téléviseurs des trois sites (Villa, Faisanderie, Domaine Saint-Antonin).
- Mathieu possède également **2 Google Nest Audio** — ces dongles audio WiFi qu'il regrette de voir abandonnés par Google sans raison apparente, tant ils sont utiles. Il s'en sert principalement pour caster Spotify depuis son mobile vers de vieux amplis : un à **Saint-Antonin** branché sur l'ampli **Pioneer** de son bureau, un à la **Faisanderie** branché sur l'élégant ampli **Yamaha à lampes** de son père.

Mathieu adore le concept et vit avec H24 — mais reconnaît que Google laisse malheureusement mourir l'écosystème petit à petit, et le déplore. Depuis le passage de Google Home sous Gemini, Mathieu dénote une profonde instabilité de ses réseaux domotiques.

#### Caméras de surveillance IP
Mathieu déploie un nombre important de caméras IP sur l'ensemble de ses propriétés, toutes connectées (WiFi, filaire, 4G/solaire ou WiFi+solaire pour l'extérieur) :

- **Studio Villa Jacquemont** : Sonnette vidéo Google Nest Doorbell (caméra intégrée).
- **44 rue de la Faisanderie** : 4 Caméras intérieures iMOU + 1 caméra Google Nest à l'entrée.
- **Domaine Saint-Antonin** : 26 caméras extérieures (marques Ctronics, iMOU, Foscam — certaines WiFi, certaines filaires, certaines 4G/solaire ou WiFi+solaire) + 11 caméras intérieures (iMOU principalement). Soit un total de 37 caméras sur le seul Domaine. En forêt, Mathieu avait auparavant déployé plus de 25 **caméras de chasse** autonomes (piles + carte SD, ~100 € pièce) — mais les chasseurs lui en ont volé **18 rien qu'en 2024**. Il les remplace progressivement par des **Ctronics 4G solaires** : si elles sont volées, il a en temps réel la tête des voleurs sur son mobile.

Toutes les caméras (Domaine Saint-Antonin, Villa Jacquemont, Faisanderie) poussent photos et vidéos en **FTP en temps réel** sur un **NAS Synology DS214** déployé à la Faisanderie, équipé de 2 × 6 To en **RAID miroir** (6 To utiles, redondants), jamais éteint. Ainsi, même en cas de vol ou de déconnexion d'une caméra (notamment lors d'un cambriolage), les dernières images sont déjà sauvegardées à Paris et consultables à distance via les applications Android Synology.

### Matériel HiFi Personnel
#### Villa Jacquemont
- Téléviseur Sony Bravia KDL-40W5710 fonctionnel

#### Faisanderie
**Salon**
- Amplificateur Yamaha
- Platine CD Marantz
- 2 Enceintes Cabasse Sloop 321-1 Suspensions HS
- Téléviseur Sony Bravia KDL 40W fonctionnel

#### Saint-Antonin (Jouques)
**Bureau**
- Amplificateur Pioneer VSX-505RDS fonctionnel
- Platine CD Sony CDP-309 fonctionnelle
- Platine Cassette Sony TC-K630ES fonctionelle
- Platine Vinyle Garrard GT35P-1 fonctionnelle
- 2 Enceintes Lonpoo LP-42 fonctionnellles
**Chambre 3**
- Amplificateur Pioneer VSX-709RDS fonctionnel (mais bouton du volume à réparer et télécommande HS)
- Platine Blu-ray Panasonic DMP-BDT460 fonctionnelle
- 2 Enceintes Canon S-50 fonctionnelles
- 2 Enceintes Canon 200 DH (pas sur du modele) fonctionnelles
- Enceinte Celestion IMPACT C1 fonctionnelle
- Caisson Pioneer S-W200 fonctionnel
- Videoprojecteur ViewSonic PX701HD fonctionnel
**Chambre Bleue**
- Téléviseur Blaupunkt 32/233I-WW-5W2FHP-EU
**Studio**
- Platine Blu-ray Panasonic DMP-BDT310EF fonctionnelle
- Téléviseur Sony Bravia KDL-40W5500 fonctionnel
**Marie-Louise**
- Platine Blu-ray Panasonic DMP-BDT360EF sans télécommande
- Platine CD Technics SL-PG490 Non testée et sans télécommande
- Platine CD Sony CDP-M25 Non testée, manuel présent
- Manuel de la platine Cassette Technics RS-BX404
- Platine Cassette Technics M205 non testée
- Platine MiniDisc Sony MDS-JE320 qui ne s’allume pas et sans télécommande
- Tuner Sony ST-V902 non testé
- 2 Platines DVD Toshiba SD-2109 mais une seule télécommande
- Platine DVD Thomson DTH195 non testée
- Platine DVD Sony DVP-LS785V Fonctionnelle
- Amplificateur Nikko TRM-600 non testé
- 2 Enceintes Denon USC-60 a réviser (suspensions HS)
- 2 Enceintes Braun AG L620/1 Abîmées
- Videoprojecteur Optoma EH330UST fonctionnel

### Philosophie Tech
Anti-obsolescence, performance, légèreté. "Savoir ce qui se passe sous le capot". Déteste l'incompétence déguisée en autorité.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 6. Vie Sociale : Relations, Amitiés et Communautés

### Cercle Familial
Proche d'Ambre et AnSo. Famille harmonieuse, intellectuelle : Mathieu, AnSo et Ambre forment une unité familiale soudée, où les backgrounds culturels (journalisme, tech, art) s'entremêlent harmonieusement.

### Communautés
- Anciens Club-Internet via Club-Replugged.
- Membres WDA, TOUN, FSS.
- Réseau artistique (photographie, aquarelle).
- Pas de vie sociale "mondaine" ; plutôt communautés engagées.

### Amitiés Clefs

#### Virginie FLORAND aka "Vivi"
Fille de l'ami de fac des parents, **Olivier FLORAND**, médecin généraliste vivant dans le XVIe arrondissement. Mathieu était ami avec Virginie, la plus proche de lui parmi les 3 filles d'Olivier et de sa femme. Leurs familles se croisaient notamment l'été : Les FLORAND louaient une grande maison à Cavalaire (à prix fort, Olivier vivait au-dessus de ses moyens, sa femme pompant ses finances), tandis que les CHARREYRE séjournaient dans les hauts de Gigaro à La Croix-Valmer. Contact perdu, mais Virginie est réapparue bien plus tard à l'**enterrement du père de Mathieu à Saint-Honoré-d'Eylau** : elle est venue d'elle-même lui présenter ses condoléances, à lui et à sa mère. Mathieu ne l'avait pas reconnue.

#### Charles aka "Carolus", "Karl" ou "Le Baron"
Mathieu rencontre Charles de LEUSSE de SYON de BUISSON de COURSON en 8ème au collège Gerson (vers 1986-1987, âge 9-10 ans), baron par sa mère décédée dans les années 2000, surnommé 'quadri noble' ou 'le Baron' ou encore "Le Fameux" dans le cadre de leurs balades Urbex du GAN. Mathieu le considérait comme son frère, lui étant fils unique. Charles de LEUSSE a cessé tout contact avec Mathieu en 2009, après la querelle entre Mathieu et Julien, prétextant aux copains de Mathieu que ce dernier lui doit de l'argent. Mathieu a entendu que Charles a eu un fils nommé Childéric, mais n'a pas eu de nouvelles depuis. Mathieu a connu Charles à Gerson, et en même temps Étienne de Sainte-Marie. Ils formaient un trio. La Mère de Mathieu appelait Charles "Le Factotum", ce qui avait le don de particuliérement l'énerver.

#### Étienne de Sainte-MARIE
Étienne de Sainte-MARIE est l'un des amis d'enfance de Mathieu, connu à l'école Gerson (Paris XVIe) en même temps que Charles de LEUSSE — tous trois dans la même classe, formant un trio. Projet de vie dans le numérique et l'entrepreneuriat, il est aujourd'hui co-fondateur (avec Julien Gerardot) et CEO de **Republike** (www.republike.io), un réseau social crypto basé à Paris, dont le financement a été assuré notamment par Charles-César d'AMAT.

**Le projet Republike** est décrit comme un réseau social "Pay-to-Own" visant à libérer les utilisateurs de l'économie de l'attention. Le modèle renverse le paradigme habituel (où l'utilisateur est le produit) : les utilisateurs paient pour accéder à la plateforme mais deviennent en retour **copropriétaires** de celle-ci, via des tokens AURE (à terme : un security token). Le système de modération est unique : au lieu de juger le contenu brut, il analyse l'intention et le contexte émotionnel derrière chaque publication ("analyse de sentiments"), avec un panel de 7 utilisateurs tirés au sort pour chaque contenu signalé — et récompensés s'ils se rangent du côté majoritaire. L'intégration Web3/blockchain est stratégique et strictement réservée aux cas où elle apporte une valeur réelle (modération transparente, engagement, réputation, NFT de profils à terme). L'idée est née lors des élections présidentielles américaines de 2020, en sondant des utilisateurs sur les problèmes profonds des réseaux sociaux. Lors de la phase Alpha, environ 20% des utilisateurs ont spontanément choisi l'option payante. La V1 a été lancée en février 2024. CA prévisionnel à 5 ans : entre 2 et 5 millions EUR. Étienne est décrit sur LinkedIn comme "l'un de ces rares visionnaires qui tiennent bon quand tout pousse à renoncer".

#### Julien aka "Zurmff"
Mathieu rencontre Julien GAUTIER en 6ème au Lycée Charles de Foucault de Neuilly (vers 1987-1988, âge 11-12 ans). Cours d'informatique en 1988 à Charles de Foucault. En 2009, Mathieu a arrêté de parler à Julien GAUTIER après que celui-ci a tenté de vendre une grande partie de la collection WDA stockée dans l'usine familiale à Chartres (sur sa décision), pour environ 75.000 euros. Mathieu a réagi en excluant Julien de l'association, mais sans porter plainte. Mathieu reproche surtout à Julien d'avoir embrigadé là-dedans le père de ce dernier, Pierre GAUTIER (décédé depuis), avec qui Mathieu s'entendait bien. Julien a une fille, Lison, avec sa compagne Emilie, que Mathieu n'a jamais vue. Julien avait pour habitude de dire "Meek Meek".

#### Anouck HAUTBOIS
Anouck HAUTBOIS est une camarade de classe de Mathieu au lycée Charles de Foucault (Neuilly). Surdouée : 20/20 dans quasiment toutes les matières, sans effort apparent. Elle faisait partie du comité de rédaction de **L'Écho de Foucault** (1990), le fanzine lycéen créé par Mathieu avec sa mère. Elle a ensuite fait carrière comme comédienne et **comédienne de doublage**, devenant l'une des voix françaises les plus reconnues de sa génération. Ses rôles emblématiques : **Marinette Dupain-Cheng / Ladybug** dans *Miraculous : Les Aventures de Ladybug et Chat Noir* (depuis 2015), **Trunks enfant** et **Chi-Chi** (2e voix depuis 2015) dans *Dragon Ball Z Kai* et *Dragon Ball Super*, **Usagi Tsukino / Sailor Moon** dans toutes les adaptations depuis *Sailor Moon Crystal* (2015), notamment *Sailor Moon Eternal* (2021) et *Sailor Moon Cosmos* (2023-2024). Elle double également Alicia Clark (Alycia Debnam-Carey) dans *Fear the Walking Dead*, Petra Solano (Yael Grobglas) dans *Jane the Virgin*, Judith dans *Vikings*, Barbara Gordon / Batgirl dans *DC Super Hero Girls*, et Péridot dans *Steven Universe*. En jeux vidéo : Coco Bandicoot (*Crash Bandicoot N.Sane Trilogy*, *Crash Team Racing*, *Crash Bandicoot 4*) et Wave dans la franchise *Sonic*. Première expérience de tournage à l'âge de 6 ans. Parle anglais. Tonalité : medium. Considérée comme une figure incontournable du doublage français. Contact perdu après le lycée, mais renoué via Facebook il y a une petite dizaine d'années — échanges de souvenirs ("Remember"). À Noël 2024 (environ), elle a enregistré pour Ambre une **dédicace audio spéciale avec la voix de Ladybug** pour lui souhaiter un joyeux Noël — cadeau très apprécié d'Ambre, qui adorait Ladybug à l'époque (moins maintenant, elle grandit).

#### Jean-Baptiste aka "JB" ou "Baleinos" ou "MythoMan" ou "Sergio"
Jean-Baptiste ASLANIAN (ou aussi ASLAN) est ami avec Alexandre TAITTINGER, fils de la famille de champagne TAITTINGER, lui aussi copain de Mathieu. Mathieu a rencontré Jean-Baptiste dans le XVIème, à côté de chez ses parents (rue de la Faisanderie, car Jean-Baptiste habitait au 4 Square Thiers, chez ses grands-parents). Il traînait avec un de ses potes "Pascal MOTTOT" (orthographe incertaine) avec qui il a fini par se brouiller.

Mathieu et JB se sont rencontrés lors d'une soirée d'anniversaire de **Stéphane PELLERIN** (peut-être un seul L, orthographe incertaine) à Boulogne, dans un grand appartement en lotissement privé — rencontre datée approximativement de **fin 1992 / début 1993**, Mathieu et Charles ayant alors environ 16 ans. La rencontre avec Stéphane lui-même avait eu lieu quelques jours auparavant à Méribel, dans des circonstances improbables : Mathieu et Charles (invité cette année-là par les parents de Mathieu à passer des vacances au ski ensemble, au Chantemerle) descendaient des pistes en luge à toute vitesse et s'étaient arrêtés pour construire un tremplin en neige. Un inconnu a alors foncé dans leur luge et est reparti avec. Ils lui ont couru après et l'ont retrouvé dans un chalet privé. En sonnant, une très belle femme leur a ouvert : "Je suppose que cette luge est à vous ?" Elle leur a offert un coca et les a invités à l'anniversaire de Stéphane la semaine suivante à Boulogne. Mathieu et Charles y sont allés, sans vraiment connaître le garçon.

L'anniversaire lui-même était décevant : Stéphane ne faisait que montrer ses jouets hors de prix à tout le monde. Son père était manifestement très aisé. Il venait notamment de lui offrir une **Mega-CD Sega japonaise**, pas encore sortie en France à ce moment (sortie Japon : décembre 1991, USA : octobre 1992, France : 1993 — ce qui date cet anniversaire approximativement vers fin 1992/début 1993, soit environ 16 ans pour Mathieu et Charles). Le jeu phare présenté par Stéphane à ses potes était **Road Avenger** ; il y avait probablement aussi **Batman** dans le lot. Pendant que Stéphane et ses potes s'agglutinaient autour de la console, Mathieu et Charles s'ennuyaient ferme. C'est en squattant le salon des parents qu'ils ont croisé JB et Pascal MOTTOT, qui faisaient les idiots dans la pièce pour s'amuser (camemberts cachés sous les coussins, alcool bu en douce, bières ouvertes...) — c'est ainsi que l'amitié avec JB a démarré.

Jean-Baptiste ASLANIAN fait la gueule à Mathieu depuis que Charles-César d'AMAT a appris que Mathieu l'appelait devant lui **"Baleinos"** — surnom dont JB n'apprécie pas que la diffusion dépasse le cercle initial.

#### Vincent BAUDIN
Vincent BAUDIN est une figure majeure de l'adolescence de Mathieu. La mère de Mathieu tombe sur des annonces placardées dans la rue (Paris XVIe) de Vincent qui proposait des cours de rattrapages en mathématiques et physique à domicile. Mathieu n'était pas au niveau attendu dans ces matières. Vincent intervient à domicile, chez Mathieu, vraisemblablement à partir de la 4ème, puis la 3ème, et peut-être encore en seconde. Vers la fin, c'est Mathieu qui allait chez Vincent. C'est alors que Vincent le met aussi dans les pattes de sa mère, qui donnait des cours de français — Mathieu allait donc régulièrement chez les BAUDIN une, voire plusieurs fois par semaine.

Vincent est **métis** : sa mère est blanche, et son père était noir. Mathieu n'a jamais connu le père de Vincent — il lui a toujours été présenté comme décédé.

Vincent habite avec sa mère au **24 rue Félicien DAVID, 75016**, **5ème étage sans ascenseur, porte droite**. Son appartement était légendairement bordélique : jamais de ménage, des caisses de merdier empilées partout. Sa chambre était entourée d'un **gigantesque circuit de train électrique au mur**. Sous le train, un petit lit dans un coin. Au centre, son bureau. La chambre de sa mère était quasiment aussi bordélique, mais avec des livres. Le père de Mathieu, Henri, n'aimait pas Vincent, qu'il trouvait « fou ».

Vincent BAUDIN fait découvrir à Mathieu de nombreuses choses extra-scolaires : la **duplication VHS** (il lui faisait des copies de films — c'est ainsi qu'il lui fait découvrir **Les Blues Brothers** vers ses 15 ans, en lui prêtant la VHS ; Mathieu hallucine devant le film et en reste marqué à vie), l'**électronique** (en complément de ce que lui avait déjà appris avec Jean-Jacques DANGLARD, le mari d'Yvette AUBREE, gardiens du Domaine Saint-Antonin à l'époque), et les **trains électriques américains**, pour lesquels ils commandaient par correspondance des pièces depuis des catalogues reçus par la poste chez Vincent. Vincent venait également donner des cours à la Faisanderie (domicile de Mathieu, rue de la Faisanderie, Paris XVIe), dans sa chambre côté cour. Le bureau de Mathieu était sous la fenêtre de la cour ; son chat de l'époque, **Tonin**, venait souvent s'y poser. Vincent était très curieux des chats, lui qui ne connaissait que les chiens. Son chien, décédé et qu'il adorait, s'appelait **Dagobert** — un prénom qu'il utilisait aussi comme base pour tous ses mots de passe.

Au fil du temps, Mathieu glisse progressivement de l'élève vers le bidouilleur info : il ne fout plus grand-chose côté apprentissage scolaire, et vient surtout bricoler des ordinateurs chez Vincent, en montant des machines pour lui.

Vers ses 15-16 ans, Mathieu et Vincent font partie ensemble du **MKSB (Model Kit Static Boulonnais)**, un club de modélisme basé à Boulogne-Billancourt (92 et 78), avec de beaux locaux. Association loi 1901 fondée en **1975** par une bande de fanatiques sous l'impulsion de son premier président **Jacques NOCLAIN**. Le club pratique officiellement toutes les formes de modèles réduits : maquettisme statique, train et radiocommande — mais à l'époque où Mathieu y était, il comptait davantage de maquettes statiques que de trains, et conservait un beau réseau de train électrique dans une grande pièce dédiée. En 2026, le site (https://mksb.org, à l'abandon depuis 2023, WordPress) et ce qui transparaît de l'activité actuelle du club laissent penser qu'il est désormais principalement orienté **aéromodélisme** — les autres disciplines étant nettement moins documentées.

L'**épisode Replay** (2012-2013) ternit définitivement la relation : non seulement Lionel BOYON trahit Mathieu en revendant du matériel WDA dans son dos, mais Vincent tente lui aussi d'évincer Mathieu de la WDA pour conserver le partenariat avec Lionel sans lui — lui qui ne connaissait rien aux ordinateurs. Mathieu le qualifie de « naze ». Contact rompu depuis.

#### Thierry de KERSABIEC
Thierry de KERSABIEC est une connaissance de seconde rencontrée à l'IPME. Un gars un peu paumé, ils ont sympathisé surtout autour de ses soucis informatiques. Thierry vivait chez ses parents rue Fourcroy, quartier Wagram, dans un appartement étrange avec un duplex au fond, au-dessus de la cuisine ; son micro-appartement se trouvait dans ce duplex. Son ordinateur était un **IBM PS/1** offert par ses parents. Il voulait installer des jeux sous DOS mais ne maîtrisait rien des réglages de `autoexec.bat` et `config.sys`. Mathieu passait beaucoup de temps chez lui et Thierry l'appelait quand il avait besoin d'aide. Ce n'était pas vraiment une amitié forte, plutôt une relation d'entraide scolaire.

#### Damien ANSTETT aka "Doo" ou "Dam's"
Mathieu rencontre Damien ANSTETT à l'ECCIP en 1993, sympathie mutuelle. Présentation à Julien GAUTIER, qui devient alors immédiatement son meilleur pote (pseudo "Doo"). Julien lâche Mathieu en 2009, mais reste meilleur ami avec Damien. Mathieu pense que Damien l'a monté contre lui. Damien devient même agressif à l'encontre de Mathieu depuis 2009.

#### Fanny CALVEZ
Fanny CALVEZ est une amie connue en **1995**, le même soir que Clément BARATIER, à la Locomotive (La Loco). Mathieu et Clément tentaient de la draguer en même temps — ils ont échoué à deux, mais Mathieu et Fanny ont sympathisé immédiatement. Elle était alors en couple avec **Mathias**, un musicien exceptionnel : auteur-compositeur-interprète, chef d'orchestre classique, jouant d'une quarantaine d'instruments. Il habitait dans un studio au rez-de-chaussée de l'**impasse Lepic**, en face du bar rendu célèbre par *Amélie Poulain* — donc à deux pas de la Loco. Dans son studio, des instruments recouvraient tous les murs ; un présentoir exposait des gants blancs et des baguettes (attributs de chef d'orchestre). Il travaillait sur Atari pour le MIDI. Cheveux longs et frisés, très sympa. Mathieu a gardé contact avec Mathias quelque temps après leur séparation.

Fanny était un peu paumée à leur rencontre. Brune, cheveux très longs et noirs lisses, souriante et intelligente. Sa mère, très pauvre, habitait un logement sordide en grande banlieue parisienne ; Fanny passait sa vie à venir sur Paris pour zoner. Elle aurait pu mal tourner — mais forte de caractère, elle s'en est sortie. Mathieu l'a hébergée à ses débuts, avec Charles, à la Villa Jacquemont (hébergement en 2001 notamment). Elle a fait quelques sorties de GAN avec eux au tout début. Il y a eu un projet farfelu, avec JB et elle, d'acheter un vieux manoir en grande banlieue — rien n'en est sorti.

Anecdote marquante : un jour, Mathieu l'a emmenée chez ses parents rue de la Faisanderie (raison oubliée). Là, la conversation est venue sur la musique classique avec Henri CHARREYRE. Fanny, sans aucune formation musicale, s'est alors levée et a chanté a cappella **l'Air de la Reine de la Nuit** (opéra *La Flûte Enchantée*, Mozart) avec un coffre sidérant. Henri, qui n'était pas homme à se laisser facilement impressionner, en a parlé longtemps à Mathieu : *"Elle est sidérante ta copine, elle chante l'Air de la Reine de la Nuit avec un coffre..."* Un souvenir que Mathieu chérit.

Elle a commencé à chanter dans des bars, formé un puis plusieurs groupes. Elle a fini par sortir avec **Franck**, avec qui elle a cofondé **Ambre 9**, groupe qui se produisait régulièrement à l'ancienne **Guinness Tavern** des Halles. Ils se voient encore après leur rupture. Mathieu a suivi Ambre 9 de très près en 2012-2013 comme photographe bénévole : concerts à la Guinness Tavern les 07/07, 17/07, 26/07, 27/07, 30/08, 07/09/2012, puis le 29/01/2013. Il a également couvert **Captain FraPat** -- formation parallèle fondée par Franck et **Patrick** ("Fra" pour Franck, "Pat" pour Patrick), ancien guitariste d'Ambre 9 -- le 06/10/2012 au **Glazart** dans le cadre du premier tour du **Fallenfest**, puis au festival **Fallenfest** le 15/02/2013 au **Petit Bain** et le 22/02/2013. Pour ces dates, il a assuré les sélections du Fallenfest, les a supportés et a réalisé des photos bénévoles. Enfin, il a photographié **Heavy Rotation** le 09/04/2013 à la **Scène Bastille**, 19h30, invitation (première partie : le groupe **Arrogant Criminals**) : autre formation avec Fanny, dont le leader (ancien guitariste d'Ambre 9) a pris la grosse tête, ce qui a provoqué la séparation du groupe. Un flyer de l'événement portait d'ailleurs l'une des photos qu'il avait prises, avec ses crédits sur l'image. Pour toutes ces dates, Mathieu a les photos. Il a également réalisé des photos promotionnelles pour elle. Ambre et AnSo l'ont accompagné à un concert. Mathieu a connu plusieurs de ses ex -- elle a même eu une relation avec une fille à un moment.

Aujourd'hui, Fanny et Franck ont fait d'Ambre 9 une véritable structure événementielle professionnelle, gérée comme une grosse société. Le groupe couvre mariages, soirées d'entreprise et tout type d'événement, avec animations, danseurs et techniciens -- pouvant se retrouver jusqu'à une vingtaine de personnes sur scène. C'est le métier de Fanny, dont elle vit pleinement. Mathieu n'a plus trop de nouvelles depuis 2013 : elle bosse énormément et l'a un peu oublié, ce qu'il regrette sincèrement.

#### Clément BARATIER
Clément BARATIER est un pote **brésilien**, rencontré en **1995** à la Locomotive (La Loco), le même soir que Fanny CALVEZ — ils tentaient de la draguer ensemble. Cheveux frisés longs à l'époque -- courts en 2026. Son père est mort (jamais connu). Il vivait chez sa mère dans **l'ancienne maison de BALZAC** à Paris (5e arrondissement) — une maison où rien n'était droit, ce que Mathieu trouvait marrant.

**Soirée chez sa mère — 17 novembre 2001** (ancienne maison de BALZAC, Paris 5e) : dernière soirée que Mathieu aura jamais dans cet appartement. Ambiance mixte -- garçons et filles, tous potes à Clément. Une blonde monopolisait l'attention générale, Clément inclus. Mathieu avait amené Charles de LEUSSE. Dernière fois que Mathieu a vu la mère de Clément. Photos existantes.

Clément était présent à l'**apéro du 17/06/2006 sur le Pont des Arts**.

Très dragueur — *"Brésilien oblige"*, dit Mathieu. Sa mère était tout pour lui. Quand elle est décédée (vers 2015-2016), Clément a été totalement abattu et le contact s'est perdu. **Reprise de contact le 7 avril 2026 via LinkedIn** : Clément a transmis son nouveau numéro WhatsApp (changement de numéro). Il a maintenant une femme et une fille. Il a les cheveux courts.

#### Annick SAGHATELIAN
Mathieu rencontre Annick SAGHATELIAN en 1995 dans la boîte de nuit "La Locomotive". Elle emménagea au studio de la Villa Jacquemont.

**Famille d'Annick (confié par elle-même, avril 2026)** : Son père avait fait l'**École Boulle** -- il faisait de la marqueterie sur des meubles anciens et en concevait de nouveaux. Il continua à créer des meubles **Louis XV et Louis XVI** tout en se lançant dans le commerce (d'où la société d'import-export de vêtements et lingerie que Mathieu avait en mémoire, avec notamment des contrefaçons de polos Lacoste dans le garage). La mère, elle, avait appris le commerce avec son propre père (le grand-père maternel d'Annick) ; ils habitaient l'**île Saint-Louis**. Leur maison y fut détruite pendant la **Seconde Guerre mondiale**.

Au début de leur relation, Annick, qui vivait au crochet de Mathieu, achète avec la carte bleue de Mathieu un Labrador noir dans une animalerie des **quais de la Mégisserie**. Baptisé par la suite "Nuts" : Le chien avait mangé un billet d'argent de Julien posé sur une table basse en verre à la villa, et le nom est un clin d'oeil à "fous" et "Argent" en verlan d'argot (Thunes/Nuts). Le garder au bureau (MAthieu est hotlineur PC chez Club-Internet à l'époque) provoque des frictions répétées avec GrandSeb. Mathieu finit par confier Nuts à Julien, qui l'emmène chez son père (d'abord rue des Petits Buissons à Suresnes sur le Mont Valérien, puis à Chartres). Selon Annick (2026, formelle) : c'est Mathieu qui l'a souhaité, ils y sont allés ensemble et elle a payé avec sa carte bleue (à Mathieu), se souvenant d'un bonheur immense en repartant avec le chien. Mathieu a plutôt le souvenir de le découvrir en rentrant le soir à la Villa — les deux versions coexistent sans trancher.

#### Houcine KACHTI aka "le Klingon" ou "HK"
Houcine KACHTI est un technico-commercial de **CalvaCom**, connu pendant le passage de Mathieu chez **CalvaNet** (1994-1995). Tunisien. Surnommé "le Klingon" par Mathieu en raison de ses grosses rides profondes sur le front. C'est l'un des rares collègues de l'époque **CalvaCom** avec qui Mathieu avait sympathisé : ils allaient déjeuner ensemble de temps en temps, et Houcine le ramenait aux portes de Paris en voiture — Mathieu n'ayant pas le permis et subissant métros et RER quotidiens pour rallier Vélizy.

Le contact reste vivant bien après la liquidation de **CalvaCom**, traversant les périodes Club-Internet et les différentes relations de Mathieu : Houcine a notamment connu la Strasbourgeoise, **Céline THOMAS** (aka "Linece"), **Laetitia LAMY** (aka "TiChat") et **Eva SALOMON**, ainsi que **Charles de LEUSSE**.

La relation tourne court début 2003 : Houcine tente de monter avec Mathieu et Charles une version commercialisée de la WDA sous le nom **WDA+**, cherchant à en faire un business lucratif sur le dos de la collection. Mathieu, pour qui la WDA est une cause patrimoniale et non une source de revenus, ne s'implique pas trop. Brouille définitive. Derniers éléments datés : une photo prise par Charles lors du lancement de la WDA+ le 15/01/2003, et une dernière photo connue de Houcine datée du 17/02/2003. Aucun contact depuis.

#### Gaël MARTINEZ
Gaël MARTINEZ était sysadmin à Club-Internet depuis quasiment les débuts (~1995-96). Vit aux États-Unis depuis. À l'époque ne rentrait jamais chez lui, sentait mauvais, était très corpulent, toujours en jogging dégueulasse, les yeux rivés H24 sur les serveurs SUN gérant le Centre Serveur (7e étage avenue Charles de Gaulle à Neuilly). Il a obtenu son poste de façon peu orthodoxe : il avait piraté www.club-internet.fr et remplacé pendant 2 à 3 jours la page d'accueil par le message *"Si vous voulez revoir votre site, voici mon CV. Signé : Gaël."* Il a été embauché sur-le-champ. Le site n'a plus jamais été piraté par la suite. Brute technique absolue. Contact maintenu en 2026 : il a récemment aidé Mathieu à se faire livrer un tensiomètre introuvable en France, en profitant d'une visite à sa mère (restée en France) pour le lui rapporter dans ses bagages.

#### Pascal DUBUS
Pascal DUBUS n'a jamais vraiment été un ami — plutôt un contact récurrent et récidiviste, issu du milieu Club-Internet. Pas vraiment un ami, mais une présence quasi quotidienne pendant plusieurs années de la vie de Mathieu.

**Origine** : élevé par des filles de joie du centre de Paris. Ses parents étant absents ou décédés, des prostituées l'avaient pris en charge gamin. Il leur faisait les courses, les petits travaux, le ménage parfois. Il leur en gardait une forme de reconnaissance sincère — il en parlait à Mathieu quand il squattait la WDA.

**Vie personnelle** : il avait eu une femme — MEGA obèse — qui l'a plaqué. Célibataire endurci et assumé. Petit studio miteux. La galère ordinaire d'un homme sans filet.

**Caractère** : soumis à l'extrême — incapable de dire non, d'imposer quoi que ce soit — mais quand la pression accumulée devenait trop forte, il pétait un plomb sans prévenir et partait en gueulant sur tout le monde, à tort. Ce grand écart entre la docilité totale et l'explosion soudaine lui "faisait grave" dans les services info de Club-Internet.

**Paranoïa technologique** : convaincu que tout le monde l'espionnait en permanence. Entourait son clavier d'aluminium pour éviter les "rémanences magnétiques" — *"Tu sais Mathieu, les gens peuvent intercepter les actions de tes touches à distance..."* Mathieu écoutait, acquiesçait, et passait à autre chose.

Voir section Club-Internet (1995-2001) pour les anecdotes professionnelles Club, section Associations et Bénévolat (WDA) pour la période villa Jacquemont, et section OGER International (2008) pour la suite et le fin mot de l'histoire.

#### Pierre-Jean SAUVÉ aka "PJ", "Schlum" ou "Action-Man"
Pierre-Jean SAUVÉ est un ami rencontré lors du déménagement des locaux de Club-Internet de Neuilly-sur-Seine (Avenue du Général de GAULLE) vers Paris, dans le complexe des anciens abattoirs de la Villette, **rue Corentin CARIOU**, vers **1998**. Ce grand ensemble de bâtiments abritait également le siège de Club Med (dans le Bâtiment 024 ou 025, Mathieu ne se souvient plus exactement -- juste en face du 026) ; les locaux y étaient spacieux et splendides, bien différents de ceux de Neuilly. PJ était **cuistot** au restaurant d'entreprise de Club-Internet, situé en sous-sol du **Bâtiment 026**. Ce restaurant comportait 4 pôles de cuisine (poisson, viandes, etc.). PJ officiait également comme **barman** du bar du RdC du Bâtiment 026, juste en face de l'accueil. Architecture des locaux : à l'arrivée en 1998, hotline et service commercial au 2ème étage du Bat.026, "Le Garage" au RdC. Puis migration de tous les services online au **Bâtiment 033** : service commercial au RdC, hotline et bunnies au 1er étage (open space), bureau fermé de Mathieu au centre de ce même étage.

Mathieu mangeait toujours très tard — vers 15h, quand le restaurant était fermé. PJ lui gardait alors pizzas et snacks, **gratuitement**, par sympathie. Une amitié rapide et sincère s'est nouée de cette façon. Vif, bavard, toujours prêt à faire des conneries, PJ a rapidement été embarqué dans le **GAN** (Gang Antin-Nains, voir section dédiée). Charles de LEUSSE l'appréciait ; Julien GAUTIER, moins.

**Garde à vue et TIG** : Pris en flagrant délit avec Mathieu, Charles et Jean-Baptiste ASLANIAN (alias SennaIsAlive), PJ a écopé — comme ses comparses — d'une **garde à vue de 8 heures** et d'un **travail d'intérêt général (TIG) de 40 heures** pour *"vols d'extincteurs en réunion"*. Casier judiciaire temporaire à la clef, pour toute la bande.

Parmi les exploits du GAN auxquels il participate : la visite par les **toits de l'ancien cinéma Le Louxor** (alors à l'abandon), les Carrières de Paris (multiples fois), et l'**Île Seguin** (ancienne usine Renault à Boulogne-Billancourt, face à Meudon, abandonnée avant d'être rasée en 2004-2005 — Mathieu en a des vidéos sur YouTube).

PJ est ensuite parti vivre à **Annecy**, où il réside encore. Plus de contact depuis. "Il était cool."

#### Cyrille ROBIN
Cyrille ROBIN est un ami de Mathieu, connu dans le contexte de la WDA dont il est devenu membre le 27/01/2006 (pseudo forum WDA : **cyrille**, pseudo général (Discord, etc.) : **lelutin**, secteur 05/NE, tél. 0762596492, cyrillerobin@gmail.com). Bidouilleur rétro dans l'âme, il ne conserve pas : il teste des choses puis passe à autre chose, à l'opposé de l'approche patrimoniale de la WDA. Il est déjà venu au Domaine Saint-Antonin. Il connaissait également Jean-Michel FRIEDMANN, étant lui aussi un peu cataphile ; Mathieu a fait des sessions d'urbex (GAN) avec lui. C'est également Cyrille qui a prêté à Mathieu un appareil reflex Canon de secours (en plus de son propre Canon EOS 450) pour sa toute première prestation professionnelle en tant que photographe événementiel en 2008. Cyrille a également été très présent pour Mathieu lors de la rupture avec Eva SALOMON (2007) : ne voulant pas rester seul rue Brochant ou ensuite villa Jacquemont, Mathieu allait squatter au Forum des Halles en journées, et Cyrille venait le retrouver là-bas le soir après son travail. Suite au clash avec Julien GAUTIER et Charles de LEUSSE en 2009, Cyrille a préféré prendre du recul vis-à-vis de l'association. Il est resté officiellement adhérent (il figure encore dans la liste officielle en 2026) mais son implication active est nulle. Il reste pote avec Charles de LEUSSE.

#### Jean-Michel FRIEDMANN aka "Egnee" (ou "L'Araignée Noire")
Jean-Michel FRIEDMANN est né le **6 avril 1974**. Il se fait appeler "L'Araignée Noire" ou "Egne" dans le milieu cataphile (il est totalement illettré — des fautes à chaque mot écrit). C'est Mathieu qui a orthographié son pseudo "Egnee", avec un E final, comme dans "araignée". Mathieu le rencontre pour la première fois le **6 avril 2001** dans les Catacombes de Paris, Grand Réseau Sud (GRS), XIVe arrondissement, secteur derrière la Salle Z (grande salle à 30 mètres sous terre). Détail découvert 25 ans plus tard : c'était le jour même du 27e anniversaire d'Egnee — il fêtait vraisemblablement ça dans les katas ce soir-là. Il fait partie de la "Cour des Fous", une team de Katastars (habitués qui entretiennent les katas et y squattent régulièrement, parfois y dormant). Ce soir-là, lors d'une descente avec le GAN (Mathieu aka LGF, Charles aka "Le Fameux", Julien et JB aka "SennaIsAlive"), Egnee leur fournit un accès PS (Puits de Service, plaque d'égout) pour ressortir plus vite du réseau. Ils rencontrent également son ami "Barbotte", un autre katastar qui travaille à la Voirie de Paris en journée, se soûle consciencieusement et finit ses sorties dans les galeries avec une poule d'eau, sans plan ni lampe.

Quelques semaines plus tard, Mathieu recroise Egnee en pleine nuit devant les fenêtres de son studio de la Villa Jacquemont : il faisait fondre du béton à l'acide chlorhydrique pour ouvrir des PS dans l'impasse, cherchant le Grand Réseau Nord (accès vers les souterrains des Abbesses). Ils apprennent ce soir-là qu'il habite non loin, rue Nollet (75017), dans un grand appartement de fonction de son père, cheminot alcoolique SNCF.

Caricature du punk anarchiste, Egnee a arrêté l'école très tôt, est totalement illettré et a des opinions anarchiques sur tout. Il apprend à Mathieu et au GAN à fabriquer des fumigènes au chlorate de soude, sucre et farine — sans mentionner qu'ils peuvent aussi servir d'explosifs si compressés. Mathieu en balade pendant des mois dans les galeries (bouteilles de Coca 1,5L vides), gagnant le surnom d'"enfumeur fou", et enfumera même Egnee lors de l'un de ses anniversaires fêtés dans le GRS des Katas. Les sorties GAN deviennent plus délirantes : Descente en rappel dans l'ancien entrepôt SERNAM de Cardinet (rasé depuis — devenu le Parc Martin Luther King) avec l'ex Céline, exploration et rappels dans un gigantesque vide SNCF au nord de Paris, visite des carrières de Saint-Cloud avec Jean-Baptiste et Jessie JACOB JULY (fille de la créatrice de Gotcha, connue via Jean-Baptiste). Egnee était également présent le soir où Mathieu drague la "Strasbourgeoise".

Mathieu et Egnee se voient quasiment toutes les semaines de 2001 à 2005, puis Egnee fait quelques années de prison : il a fait exploser son propre scooter au C4 (on le lui avait volé), mais une voisine l'a vu poser l'explosif. Mathieu le retrouve en 2012, avec AnSo — Egnee avait alors une rate. Il part ensuite squatter chez un ami en Belgique, revient à Paris en 2019 en galère.

Le **8 juillet 2020**, après avoir été mis à la porte de chez sa compagne du moment, Egnee se retrouve sans adresse. Mathieu l'héberge au Domaine Saint-Antonin, dans la chambre Rose, et paie son déménagement les 7-8 juillet (800€). Egnee devient "garde forestier" du Domaine. Les **3 et 4 décembre 2020**, Mathieu lui paie une formation de Garde Particulier à Marseille (400€) afin qu'il puisse devenir garde assermenté du Domaine. En 2020, grâce à Mathieu, il obtient également un petit rôle dans le film *JEANNE* de Fabien REMBLIER (50€ TTC — dont il se plaint, estimant avoir mal été payé). En **2022**, Mathieu lui offre un mobile OnePlus (200€) et, n'ayant jamais eu de compte bancaire ni de RSA, Mathieu effectue toutes les démarches pour lui ouvrir un compte N26 et activer son RSA — Egnee commence à percevoir 550€ par mois.

Il a un frère, **Aurélien FRIEDMANN** (pseudo "**Aurel**"), dont il est l'aîné. Ils ne se parlaient plus depuis longtemps ; Mathieu a tenté à plusieurs reprises de les réconcilier, en vain — Aurélien estimait qu'Egnee était un con et refusait tout contact. Le **24 novembre 2023**, alors que Mathieu est à Paris, les caméras du Domaine montrent à 11h l'arrivée d'une camionnette conduite par Aurélien. Egnee et lui chargent toutes les affaires et partent sans prévenir. Lorsque Mathieu l'appelle, Egnee lui rétorque qu'il l'a "trop pris pour un con". Il laisse le Domaine sans surveillance, emporte environ 5.000€ de matériel électrique (perceuses, scies, etc.) et une ardoise EDF de 600€ (il consommait énormément d'électricité ; Mathieu lui demandait 200€/mois de remboursement, qu'il a finalement refusé de payer). Depuis, Egnee appelle Mathieu "Le Connard" auprès de leurs contacts communs. Mathieu ne l'a plus jamais revu. Depuis, Mathieu appelle ce jour "Le Jour d'Egnee", un jour ou "on ne fait rien, et on se plaint de tout !".

#### Chaabane HARZALLAH
Chaabane HARZALLAH est un ami et voisin de Mathieu à la villa Jacquemont. Il a aidé Mathieu à faire des travaux (il est entrepreneur, possède une société de travaux nommée CHDeco (CH pour Chaabane HARZALLAH), située au 10 rue Jacquemont, 75017 Paris). Il est Tunisien. Il est né en 1966, à Monastir — ville qu'il adore.

#### Cédric DONNARD
Cédric DONNARD est un pote rencontré dans le cadre de la **WDA**, à la **Maison Orangina** à Marseille, à l'époque où Mathieu habitait à Aix-en-Provence. Il était présent au pique-nique du **17/06/2006 sur le Pont des Arts** à Paris. Il a depuis été victime d'un **AVC** sévère : une partie du cerveau a dû être retirée, le laissant dans un état très diminué — presque légume. Il vit chez lui à Aix. Mathieu passe le voir à chacun de ses passages au Domaine Saint-Antonin.

#### Fabien REMBLIER aka "Fab"
Fabien REMBLIER est un acteur et réalisateur Français, connu pour ses rôles dans les sitcoms d'AB Productions à l'époque du Club Dorothée. Ayant été grillé dans la profession par Dorothée elle-même, il est revenu par la petite porte en devenant responsable informatique chez BAREJO Prod., une grosse société de production, lui permettant de conserver ses contacts dans le milieu audiovisuel. Il est également auteur du livre *Les années Sitcom* (Mediacom Promotion, 2006).

Mathieu l'a rencontré vers 2004-2005 (au retour d'Aix-en-Provence sur Paris), via la WDA : BAREJO Prod. voulait faire enlever du matériel Apple, et Fabien gérait leur parc informatique. Depuis, ils sont restés très proches et se voient régulièrement, notamment en famille (dîners avec AnSo et Ambre chez Fabien et Hind).

La femme de Fabien se prénomme **Hind** ; son nom professionnel est **Hind R. BOUKLI** (elle signe ainsi au générique, nom de jeune fille). Sur le film *JEANNE*, elle était **directrice de la photographie** et **décoratrice**. *JEANNE* est un moyen métrage écrit et réalisé par Fabien REMBLIER, tourné au Domaine Saint-Antonin du 18 au 25 novembre 2020, toutes les journées de très tôt à très tard (certaines prises de vues réalisées de nuit dans la forêt du Domaine). Le film s'appelait initialement *JEAN*, avec Patrick CHESNAIS pressenti pour le rôle principal — mais CHESNAIS a annulé au dernier moment, atteint du Covid. Fabien a dû changer le personnage principal et renommer le film : *Jean* est devenu *Jeanne*, avec Myriam BOYER dans le rôle titre. Lors du tournage, Mathieu a hébergé deux membres de l'équipe : Minh HOANG, ami de Fabien, concepteur de la Miniring (la caméra qui a filmé *JEANNE* en 3D natif) ; et Naime HAINE, acteur tenant un second rôle dans le film. Naime HAINE a multiplié les allusions salaces à l'encontre de Mathieu tout au long de la semaine — homosexuel, il avait visiblement tenté de le draguer, ce que Mathieu a vécu avec amusement. En partant, Naime lui a laissé une sorte de lettre d'amour accompagnée d'un paquet de M&Ms (il savait que Mathieu les adore). Productions déléguées : Groupe d'AMAT et 3IND. Coproduction : Je Dirais Même Plus. Producteurs délégués : Charles-César d'AMAT et Fabien REMBLIER. Scénariste : Fabien REMBLIER. Directrice de la photo & Décors : Hind R. BOUKLI. Musique : Stephan May et Tarik Chaouach. 1er assistant réalisateur : Quentin Rivet. Monteur : Jean-Marie Lengellé. Ingénieur du son : Gaël Eléon. Costumes & Maquillage : Sarah Habib. Coproducteur & Directeur de production : Bruno Gantelet. Assistant opérateur : Jean-Claude Flaccomio. Cadre : Jean-Marie Boulet et Fabien REMBLIER. Monteur son : Walter Laguerre. Effets spéciaux : Jean-Michel Tari. Etalonneur : Fabien REMBLIER. Mixeur : Pablo d'YVOIRE. Mathieu y a participé bénévolement en tant que photographe plateau, script adjoint, régisseur adjoint attaché au Domaine, et bien entendu propriétaire du lieu de tournage. Fabien est passionné de 3D, en est un fervent défenseur, et produit des petits films en 360°/VR et 3D.

Fabien REMBLIER est aujourd'hui l'ami de confiance le plus proche de Mathieu (en tout cas, Mathieu le considère ainsi), celui qui lui reste vraiment. Avant l'opération du pacemaker en 2025, Mathieu lui avait expressément demandé de veiller sur AnSo et Ambre au cas où il lui arriverait quelque chose. C'est un homme droit. Né le 14 janvier 1970. Il habite avec Hind et leur fils Noha au 3 rue Desnouettes, Paris 15e arrondissement, 6e étage gauche (pas d'ascenseur !).

- **2026 (27 septembre)** : Tournage d’un court métrage d’Hind R. BOUKLI (réalisatrice) dans la rue de la Villa de la Faisanderie (75116 Paris). Mathieu y interprète un « bug récurrent dandy » vu par un adolescent trop addict aux jeux vidéo (rôle principal tenu par Noha REMBLIER, fils de Hind et Fabien REMBLIER). Trois passages dans la même rue (marche simple / glisse une lettre dans une boîte aux lettres posée au sol / marche droit et traverse un mur sans se cogner). Réplique à l’arrivée près de la caméra : « Je n’ai rien contre les chasseurs, ils font ce qu’ils veulent, mais pas chez moi ! ». RdV 19h30, première prise à 19h44, lumière tombante. Le tournage initialement prévu le 26 septembre a été reporté d’un jour pour cause de souci technique sur la caméra de Fabien (câble USB de son HDD HS). Repérage effectué le 24 septembre par le couple dans le quartier (la rue initialement choisie dans le 1er arrondissement ayant été annulée à cause de la venue du Pape). Mathieu avait accepté le petit rôle quelques semaines plus tôt à la demande de Fabien. Quelques semaines de montage post-prod restent à faire. Durée prévue : une dizaine de minutes. Pas de titre pour l’instant.

#### Lionel BOYON
Lionel BOYON est une relation amicale de la période 2011-2013, rencontrée dans le cadre des démarches de Mathieu pour le compte de la BNF (Bibliothèque Nationale de France), via son ami **Jean-Philippe HUMBLOT** (aka "JpH"), fonctionnaire BNF en charge de la collection **Charles CROS**. Le fonctionnement était le suivant : Mathieu se rendait dans des boutiques de retro-gaming avec une liste de demandes de la BNF, se présentait comme apporteur d'affaires d'un gros client institutionnel (la WDA, partenaire BNF), et proposait des lots jusqu'à 1 000 euros. Il avançait lui-même la trésorerie, remboursé par la BNF sous 60 jours. En échange, il demandait au magasin un dessous de table en matériel pour la WDA. Côté BNF, une réputation en béton. Côté WDA, du matos rentré gratuitement. Lionel tenait l'une de ces boutiques, rue des Écoles (Paris 5e).

**La famille BOYON** : Le père de Lionel est **Michel BOYON** (né le 30 avril 1946, Paris 17e), haut fonctionnaire et conseiller d'État — Président-directeur général de **Radio France** de **1995 à 1998** (Mathieu pensait "directeur", c'était en fait PDG), puis Président du **CSA** de 2007 à 2013, Officier de la Légion d'honneur. Un grand ponthe, effectivement. Lionel était au garde-à-vous en présence de son père. Celui-ci lui avait financé de nombreuses études, dont Lionel a fini par se lasser. La **soeur de Lionel, Isabelle BOYON**, grande, brune, baraquée, motarde, gérait un second magasin rue des Écoles : **Score Game** — en face de Replay, de l'autre côté de la rue, une sorte de fausse concurrence entre frère et soeur. Isabelle était totalement désabusée et passait sa vie à se faire sauter dans sa boutique par son mec motard et chauve. Elle a un peu chauffé Mathieu en fin de période Replay, puis disparu.

**L'épopée Replay/WDA** : Mathieu et Lionel ont sympathisé rapidement. Quand Vincent BAUDIN voulut bosser ensemble sur une version lucrative de la WDA (à ses crochets), Mathieu proposa d'en parler à Lionel pour squatter ses sous-sols en échange d'un pourcentage sur les maintenances. Les maintenances n'ont jamais vraiment décollé (environ 5 en tout), mais la cohabitation a bien fonctionné : Mathieu a retapé les sous-sols de Replay à ses propres frais. La WDA n'a jamais été aussi active qu'à cette époque : visites, interviews, reportages. Pignon sur rue, quasi 7 jours sur 7.

**Lionel lui-même** : Une tignasse mi-longue à l'époque, genre beau gosse naturel, teint constamment bronzé (artificiel — orangé, bizarre). Sur des photos ultérieures, Mathieu a constaté qu'il s'était fait faire des implants capillaires — résultat : ressemblance frappante avec un Elon MUSK jeune. Sur le moment, le contraste entre l'implant et la peau orangée formait un ensemble franchement raté. Un sacré canaillou, tout de même. Il habitait Suresnes. Sa compagne de l'époque est restée amie avec AnSo.

**Chronologie de la relation** :
- **17/12/2011** : Première photo en mode ami.
- **31/12/2011** : Réveillon chez Lionel à Suresnes (photos).
- **09/01/2012** : Expo des partenaires MO5.com ensemble.
- **04/04/2012** : Disneyland avec AnSo et Lionel.
- **12/05/2012** : Invité à une prestation du Rocky Horror Picture Show.
- **05/02/2013** : **France Ô** vient à la boutique Replay pour les prémices d'un reportage sur le rétro-gaming, via le réseau de Mathieu. Lionel BOYON est interviewé. Mathieu a les photos.
- **09/06/2013** : Session GAN avec Lionel et Cyrille ROBIN — **bunker EDF sous la place des Victoires** (vide EDF souterrain, accès trouvé par Mathieu via un cataphile se faisant appeler **"Korbo"**). Mathieu y était déjà allé plusieurs fois seul ou avec des stagiaires PhotoMat pour des séances photo. Ce soir-là, dernière visite avant que l'accès ne soit muré.
- **29/06/2013** : Dernière photo connue de Lionel.

**Rupture** : Vols répétés de matériel WDA dans les boutiques. Le vendeur de Score Game (la boutique d'Isabelle), surnommé "Rantanplan" par Mathieu (gueule de con), a beaucoup chapardé, dont une caméra numérique achetée par Mathieu qui a simplement disparue. Lionel lui-même revendait dans son dos du matériel WDA. Mathieu perd Lionel et **Vincent BAUDIN** quasi simultanément, à la même époque, dans les mêmes circonstances.

#### Grégoire DELOEUVRE aka "Greg" ou "Caféine"
Grégoire DELOEUVRE est un ami de Mathieu rencontré dans le contexte de la WDA et habitant à Rouen. En **été 2014**, il est venu passer **environ un mois** à Saint-Antonin avec Mathieu pour **remettre le Domaine en état** — les parents de Mathieu n'y allaient plus depuis longtemps et tout était à retaper. Greg ne travaillait plus à ce moment-là, ce qui leur laissait le temps. C'est au cours de ce même séjour que Mathieu a acheté l'**Aprilia Rallye 50** (21/07/2014) — Greg l'avait testée. Ils ont également fait les **Calanques** ensemble cet été. Greg est ensuite reparti avec son fils **Arthur** — il était alors séparé de sa femme **Virginie**, qui traversait une période d'instabilité psychologique (non encore sous traitement à l'époque). Depuis, le contact n'a jamais été rompu. Depuis 3 à 4 ans, Mathieu et AnSo les reçoivent chaque été au Domaine Saint-Antonin, **généralement en août** : Grégoire, Virginie (revenue et désormais sous traitement, la famille s'est reconstituée) et Arthur. C'est lors de l'un de ces séjours, dans la nuit du 12 août 2025, que Mathieu a créé le site sardines-haricots.fr à 2-3h du matin pendant que tout le monde dormait — et c'est Greg (avec les autres) qui s'est moqué de lui le lendemain matin : *"Sérieusement, arrête le sucre la nuit."* Ses pseudos : **Greg** au quotidien, **Caféine** (ou Cafeine) dans le milieu WDA. Il est **partenaire WDA depuis le 01/11/2017** via le **Musée BIOS** dont il est responsable (secteur 02/NO), pseudo forum WDA : **Asso BIOS** (Facebook : MuseeBIOS). Tél. 0671700800 et 0651733109. Email : gdeloeuvre@gmail.com.

#### Esther MERCIER aka "Esther Youpla Boum" comme ironise Mathieu.
Esther est une amie proche du Domaine Saint-Antonin et d’AnSo qui habite à Jouques, sur le bas du quartier du Deffend (chemin de la colle). Mathieu l’a rencontrée via Facebook (certainement du groupe Facebook du village "Tu es de Jouques quand ..." que mathieu administre avec Marielle MAZOUILLER), avec des premiers échanges Messenger datant du **10 juillet 2018**. Esther MERCIER a aujourd’hui une soixantaine d’années (née le 22 juin). Elle a grandi au château de Lachassagne, en Rhône-Alpes. Elle travaille dans le secteur comptabilité d’un hôpital d’Aix-en-Provence.
Elle a été, à une époque, trésorière (ou secrétaire) de la société de chasse de Jouques, ce qui lui permet par exemple de très bien connaître Marilys CINQUINI (propriétaire du Domaine de la Sicarde à Jouques) ou le réseau de chasseurs du village.
Esther chasse, mais de manière respectueuse : Elle ne chasse que ce qu’elle va manger et ne fait pas sa viandarde. Elle possède un double des clefs du Domaine Saint-Antonin et rend de très nombreux services avec gentillesse. Elle vient régulièrement chercher Mathieu et AnSo à la gare d’Aix-en-Provence TGV. C’est également elle qui a géré la restitution des clefs d’Yvette, l’ancienne gardienne du Domaine, lorsque sa mère l’a placée en hospice.
Ambre l’apprécie beaucoup.

#### Olivier ANDRE
Olivier ANDRE est connu de Mathieu via la WDA, rencontré le 20 décembre 2018 et habitant en banlieue Parisienne. Dès le début, le courant est très bien passé : homme sympathique, fiable, discret, il inspire immédiatement confiance. Professionnellement, il est aménageur de cuisines (concepteur et installateur d'espaces sur mesure pour particuliers et professionnels).

Olivier a rendu de nombreux services à la WDA, notamment en participant à de multiples débarras informatiques (DEEE) et en organisant des transferts de matériel de collection entre Paris et le Domaine Saint-Antonin. Il a joué un rôle clef lors du sauvetage de la collection CPC-Hardware (matériel Amstrad de Gérard NICOLAS) le 14 avril 2019.

Le 1er mars 2023, il est venu retrouver Mathieu à Méribel Mottaret pour une session de ski (lui était en surf), renforçant leur amitié autour de moments conviviaux.

Avec le temps, il est devenu un membre actif du bureau de la WDA, nommé Secrétaire de l'association par Mathieu.

#### Charles-César aka "Charly"
Mathieu a un ami nommé Charles-César d'AMAT, du groupe d'AMAT, qui est Business Angel. Originaire de Paris mais habitant maintenant entre Cagnes et Greoux. Il est devenu Business Angel après avoir vendu une généalogie murale trouvée chez lui pour plus de 7 millions d'euros. Charles-César s'est installé dans le Sud en 2020, avec sa femme, du côté de Vallauris. Vers 2022, il a acheté une propriété à Gréoux-les-Bains appelée « Le Clos Devançon », qu'il utilise maintenant comme outil pour la réintroduction de la pistache : il a fait planter plus de 15 hectares de pistachiers et il passe régulièrement en interview sur le sujet. Il a aussi attaqué le vendeur du Clos Devançon pour des problèmes dans le bâti, notamment des défauts dans les poutres, avec l'aide de M. **Claude PASCAL**. Claude PASCAL est expert judiciaire, architecte DPLG, urbaniste FNAIM, du Cabinet DAUM, et il est de Gap. Ce dernier est devenu par la suite l'expert juridique immobilier de Mathieu pour le dossier CHARREYRE/VILLIERS, et son rapport d'expertise de 2022, payé 5000 €, estimait que Saint-Antonin valait environ 900 000 €.
Il est marié à **Caroline d'AMAT**, que Mathieu n'avait jamais rencontrée avant d'avoir connu Charly. Caroline est adjointe au maire de Cagnes-sur-Mer et élue à la Métropole Nice Côte d'Azur. Quand Charly a commencé à se rapprocher de Mathieu, il a émis pour rigoler l'hypothèse de créer une association des super domaines, qu'ils appelleraient « LSD » (jeu de mots pour Les Super Domaines / Drogue).
Charles-César habite dans le Sud et subventionne de nombreux projets, y compris celui de l'ami d'enfance de Mathieu, **Étienne de Sainte-MARIE**, un de ses nombreux cousins, co-fondateur (avec Julien Gerardot) et CEO du réseau social crypto Republike (www.republike.io). Sur LinkedIn, il se présente comme Président GROUPE d’AMAT‑Family Office à Impact, Propriétaire-Exploitant du Domaine du Clos Devançon 04800 Gréoux-les-Bains, Membre fondateur IMPACT BUSINESS ANGELS, Vice-Président INNOV’ALLIANCE, et Membre d’honneur MEDEF.
Il est toujours à l'écoute de moyens de faire travailler son argent. Il voudrait actuellement louer des champs à Mathieu pour étendre son travail de Gréoux à Saint-Antonin. En 2024, Charly a présenté à Mathieu un gars nommé **Valentin GINEFRI**, de Manosque, présenté comme un expert du bio et des cultures en PACA, spécialisé dans les appels d'offres et la génération de revenus agricoles. Valentin est venu deux fois : une première fois pour prendre la température du Domaine Saint-Antonin, une deuxième pour expliquer la marche à suivre à Mathieu et préparer la création d'une structure agricole destinée à financer Saint-Antonin via TOUN et cette future structure. Charly a intégré Valentin dans son business plan. Mathieu a créé ce projet en MicroBA, encore en cours de validation INPI, sous le nom **Terres Saint-Antonin**.
Quand il a acheté le Clos Devançon, il y avait un gars qui habitait dedans, « Philippe », devenu en quelque sorte son majordome. Philippe vit dans le grenier, fait la cuisine, l'accueil et l'intendance ; Charly doit certainement le payer. Charly a aussi gardé un gars en bas des champs qu'il appelle « le Clodo » (Alain ?), qui semble habiter dans une épave de voiture et à qui il file de temps en temps de l'argent pour tondre ou faire d'autres petites tâches.
Il a beaucoup de rendez-vous avec des gens stratégiquement placés : le maire de Gréoux, des acteurs politiques, et des personnes du bio...
En 2024, Charly a arrêté de boire ; il buvait beaucoup et commençait à faire des bêtises. Mathieu pense que Caroline est derrière Charly pour l'aider à garder le cap et faire fructifier son patrimoine (le truc à 7 millions l'a sauvé ; s'il ne fait pas fructifier ce capital, il n'aura pas de seconde chance).
Charles-César est également ami intime de **Jean-Baptiste ASLANIAN**, un autre ami d'enfance de Mathieu. Il connaît aussi **Alexandre TAITTINGER**, né sous les soins du père de Mathieu et ami très proche de **Jean-Baptiste ASLANIAN**. Mathieu a rencontré Charles-César en 2020 lors du financement du film *JEANNE*, tourné au Domaine Saint-Antonin par Fabien REMBLIER. Charly dit qu'il a trouvé Mathieu odieux quand il l'a rencontré ; il ne comprenait pas comment quelqu'un pouvait être aussi odieux.
Mathieu l'appelle "L'**Arriviste**". De son côté, Charles-César appelle Mathieu **"Le Zadiste Gay"**.

### Le GAN (Gang Antin-Nains)

Le GAN est l'une des périodes les plus intenses et les plus fondatrices de la vie de Mathieu — *"ça m'a coûté des couples et un casier judiciaire"*, dit-il avec sa franchise habituelle. Fondé informellement avec Charles de LEUSSE dès que Mathieu vivait seul à Théophile GAUTIER puis à la Villa Jacquemont, le GAN est né de montées sur les toits et de petites balades nocturnes parisiennes avant de devenir une véritable équipe d'urbex pionnière. Quasiment tous les soirs, ils partaient faire les cons dans Paris ou la proche banlieue. TDAH oblige : aucun sens du risque.

#### Roster du GAN (par ordre)

1. **LGF — La Grande Folle** : **Mathieu CHARREYRE**. Pseudo dû à ses cheveux longs. Sinon appelé **l'Enfumeur Fou** dans les carrières. Fondateur et seul gardien du GAN.
2. **Le Fameux** : **Charles de LEUSSE** de SYON de BUISSON de COURSON. Pseudo inventé par Pierre-Jean SAUVÉ aka PJ en référence à sa noblesse. *"Il était fameux."*
3. **Zurmff** : **Julien GAUTIER**. Valeureux au sol, beaucoup moins en altitude — vertige prononcé, ce qui limitait sa présence sur les toits.
4. **SennaIsAlive** : **Jean-Baptiste ASLANIAN** (aka **JB** dans la vie privée). Chauffeur de légende, passion absolue pour la conduite rapide (pseudo hommage à Ayrton SENNA). Il les a tirés d'affaire plus d'une fois lors de poursuites en voiture avec les flics. Lui aussi sujet au vertige — moins présent sur les toits.
5. **Action Man** : **Pierre-Jean SAUVÉ** (aka **PJ** ou **Schlum** dans la vie privée). Vif comme l'éclair, toujours partant pour la prochaine connerie.
6. **Egnee** : **Jean-Michel FRIEDMANN** (né le 6 avril 1974 — rencontré par Mathieu le jour même de son 27e anniversaire, dans les katas). Spécialiste des Carrières de Paris, a fait connaître de nombreux spots remarquables au GAN. (Voir section dédiée dans Amitiés Clefs.)

*Et quelques autres…*

#### Mode opératoire

La base d'opérations : le studio de Mathieu à la Villa Jacquemont — tout le monde se retrouvait là, souvent tard. JB arrivait parfois en pleine nuit dans sa voiture, récupérait Mathieu et Charles, et ils repartaient illico vers un nouveau spot. Les toits de Paris — accessibles en passant illégalement par les soupiraux ou vasistas — étaient monnaie courante. JB et Julien, tous deux sujets au vertige, participaient surtout aux descentes en Carrières plutôt qu'aux exploits en hauteur.

#### Identité GAN

- **Cartes de visite** imprimées avec logo GAN (créé par Julien GAUTIER)
- **KataTracts** : flyers pour les Carrières (également par Julien), pointant vers le site GAN géré par Mathieu — épopées, photos, vidéos — **un des premiers sites d'urbex français**
- Verbe inventé : **"Ganner"** — ex. *"On va Ganner ce soir l'Île Renault"*
- Signature emblématique : **"The GAN was here !"**
- Chaîne YouTube avec des vidéos GAN (peu mise à jour faute de temps)

#### Hauts faits

- Toits de Paris (nombreuses nuits), accès par soupiraux et vasistas illégalement
- **Cinéma Le Louxor** (Paris, Xe) : Visite par les toits (abandonné à l'époque)
- **Carrières de Paris** (multiples sessions, notamment grâce aux spots d'Egnee)
- **Île Seguin** (ancienne usine Renault, Boulogne-Billancourt, face à Meudon) : visitée plusieurs fois avec PJ, JB, Charles, Julien, avant sa démolition (2004-2005). Vidéos sur YouTube.
- **Bunker EDF sous la place des Victoires** (Paris 1er) : Ancienne usine EDF/GDF désaffectée, 6 rue d'Aboukir (vide souterrain). Plan fourni par **Anthony RAUCHEN** alias **"Le Korbo"** (lekorbo.be), urbexeur belge. Premières visites : 27/03/2013 avec Le Korbo, puis 18/04/2013 seul (séances photo). Session GAN post-revival 09/06/2013 avec Lionel BOYON et Cyrille ROBIN. Accès muré peu après.
- **Restaurant L'Orée du Bois** (Porte Maillot, Paris XVIe) : Visité de nuit après l'incendie qui l'avait ravagé — exploit qui coûtera cher à JB (voir ci-dessous).

#### Les TIGs — quand le GAN a croisé la justice

Le **7 mars 2000, vers minuit trente**, dans le cadre d'une patrouille du **GAN** (*Gang Antin-Nains*), Mathieu CHARREYRE — alors connu sous les pseudonymes **LGF** ou **L'Enfumeur Fou** —, J-B (**SenniaIsAlive**), Pierre-Jean (**ActionMan**) et Charles (**Le Fameux**) ont été interpellés par la **BAC** dans le **XVIe arrondissement de Paris**.

L'interpellation intervient dans un contexte plutôt chargé : un incendie venait de se déclarer non loin de leur position et le groupe était également soupçonné d'une action de **gazage** visant l'**Église du Christ Scientiste**, située boulevard Lannes, à Paris XVIe.

Les enquêteurs ont rapidement fait le rapprochement avec une précédente opération d'**urbex**, menée plus tôt dans la journée sur les ruines de l'ancien restaurant **L'Orée du Bois**, près de la **Porte Maillot**. Lors de cette exploration, une alarme silencieuse avait été déclenchée et J-B, resté sur place dans un état de panique, avait été identifié par les forces de l'ordre. Sa **Polo noire**, dont la plaque d'immatriculation avait été relevée, a permis d'établir le lien entre les différents épisodes.

Le groupe s'est ainsi retrouvé au poste, avec notamment **huit heures de garde à vue** pour Mathieu, Pierre-Jean et Charles.

La procédure qui a suivi concernait notamment la **soustraction de sept extincteurs** au préjudice de la **Société GODO et ENSCH-GF**, dont les locaux étaient situés **51 avenue de la Bourdonnais, à Paris VIIe**. Les faits étaient qualifiés de **vol aggravé par la réunion des auteurs**, sur le fondement des **articles 311-1, 311-4 et 311-14 du Code pénal**.

Mathieu CHARREYRE a reçu un **procès-verbal de convocation**, émis le **17 mars 2000** par le **Tribunal de Grande Instance de Paris**, le convoquant devant le **Tribunal correctionnel de Paris**, le **2 mai 2000 à 9 heures**, au Palais de Justice, **14 quai des Orfèvres**. La convocation tenait lieu de **citation à personne** et précisait que le jugement pourrait être rendu contradictoirement, y compris en cas d'absence.

Au final, **Mathieu, Pierre-Jean et Charles ont été condamnés à 40 heures de Travaux d'Intérêt Général**, tandis que **J-B a écopé de 100 heures de TIG**, qu'il a effectuées au sein de l'**association François DOLTO**.

Mathieu, pour sa part, fut affecté comme **technicien informatique** dans une association. Et là, le système judiciaire avait manifestement sous-estimé la vitesse d'exécution du bonhomme : il accomplissait les tâches qu'on lui confiait tellement rapidement qu'il s'est retrouvé en quelque sorte en **« chômage technique » de ses propres TIG**. Faute de travail à lui donner, il n'aurait finalement effectué que **16 heures sur les 40 prescrites**.

Cet épisode est resté dans le folklore du GAN comme l'un de ses rares véritables passages par la case justice : entre explorations nocturnes, extincteurs « empruntés » en réunion, interpellations et gardes à vue, le **Gang Antin-Nains** avait fini, pour une fois, par sortir du virtuel pour se retrouver face à une administration nettement moins joueuse.

#### Dissolution et revival

Le GAN s'est étiolé avec le départ de Mathieu pour Aix-en-Provence. Revival partiel entre 2005 et 2008/2009 : Mathieu amenait des collègues d'OGER dans les Katas avec Charles. En 2013, une session one-shot post-revival : **bunker EDF sous la place des Victoires** avec **Lionel BOYON** et **Cyrille ROBIN** (accès via **Anthony RAUCHEN** alias **"Le Korbo"**, urbexeur belge) — voir Hauts faits. Depuis, **Mathieu est le seul gardien du GAN**. Il en est à la fois le mémoire et le dernier survivant actif. Même après tout ce temps, le GAN continue de faire des vagues.

#### Anthony RAUCHEN alias "Le Korbo"
Anthony RAUCHEN est un urbexeur belge se faisant appeler **"Le Korbo"** -- site : https://lekorbo.be. Connu de Mathieu via les SubParty. Se prend très au sérieux dans son rôle d'urbexeur : jamais un sourire, toujours un peu de hauteur, genre "Monsieur Urbex". Avec lui, Mathieu a effectué trois sorties en 2013 : le **sanatorium d'Angicourt** (Oise, 03/03/2013) avec la copine de Le Korbo et la stagiaire PhotoMat de Mathieu -- plan de Le Korbo, toute l'après-midi, très grand bâtiment, Mathieu a les photos ; une tentative infructueuse au **sanatorium de Saint-Martin-du-Tertre** (Val-d'Oise, 10/03/2013, avec la stagiaire, pas réussi à rentrer dans le coeur du bâtiment) ; et l'**ancienne usine EDF/GDF désaffectée du 6 rue d'Aboukir** (Paris 1er, place des Victoires, 27/03/2013). Mathieu y est retourné seul le 18/04/2013 pour des séances photo, avant d'y amener **Lionel BOYON** et **Cyrille ROBIN** le 09/06/2013 (session GAN, dernière visite -- accès muré peu après).


### Avatars
#### Rebecca aka "Rebbye"
Mathieu utilise un avatar nommé "Rebecca STAINFLOR", née le 15 juin 1982 à Avallon et habitant Paris, membre de la WDA. Elle est connue sous les pseudonymes "Rebbye" ou "Rebbye75" selon les réseaux. Elle est grande et brune. Ses réseaux incluent : - Facebook : https://www.facebook.com/Rebbye75 - Twitter : https://x.com/Rebbye75 - Linkedin : https://www.linkedin.com/in/rebbye75/ - Republike : https://www.republike.io/fr/u/Rebbye/ Son apparence a été générée par IA.
Sa description physique :
Sexe : Femme
Age apparent : 28-40 ans
Taille : ∼1m70-1m75, silhouette élancée / fine
Teint : Clair, peau uniforme
Visage : Ovale allongé, menton fin
Front : Hauteur moyenne
Yeux : En amande, couleur noisette / vert-gris clair
Nez : Droit, fin, longueur moyenne
Bouche : Lèvres moyennes, bien dessinées
Sourcils : Brun moyen, arqués naturels, fournis
Cheveux : Châtain clair / brun clair à reflets dorés
Longueur cheveux : Longs, sous les épaules, mi-dos
Texture cheveux : Ondulés, volume naturel important
Coiffure habituelle : Raie au milieu, lâchés, parfois queue de cheval basse
Signes particuliers : Aucun visible (pas de tatouage, grain de beauté marqué)
Allure générale : Soignée, élégante, belle
#### Jerome
Mathieu utilise aussi l'identité d'un certain Jérôme, membre bénévole virtuel de la WDA.
#### Olivier
Mathieu utilise aussi, mais bien moins souvent, l'identité d'Olivier SINCLAIR.
#### David
Mathieu utilise aussi l'identité de David WINTER. Au sujet de David WINTER, c'est même à cause de cet avatar que la WDA s'appelle ainsi : Winter Development Association (1996). Par la suite, Mathieu a découvert qu'il existait un vrai David WINTER, et lui aussi collectionneur Français du patrimoine numérique, ami de Philippe DUBOIS (président de MO5.com — partenaire et adhérent WDA depuis le 07/06/2011, secteurs 01+04, tél. 0609560738, association@mo5.com / samurai@mo5.com, Facebook : AssoMO5 / profil perso).

### Pseudonymes
Mathieu utilise plusieurs pseudos :
1. **Casio** : Surnom donné par son professeur de Français en 1991, car il passait beaucoup de temps à programmer sur des calculatrices graphiques Casio (dans un langage dérivé du BASIC pour Casio). Le professeur le surnommait ainsi et le faisait sortir du cours en disant : "Bonjour à Tous, Casio : Dehors !". Ce surnom n'était pas usurpé : vers 1992, Mathieu tenait depuis son domicile du 44 rue de la Faisanderie un véritable commerce informel de programmes Casio — catalogue de plusieurs dizaines de titres tapé à la machine, envoyé par courrier avec une lettre-type, tarif unitaire 4 francs, paliers de remise, vente compète du catalogue à 400 Frs, contact téléphonique (45-53-98-81). Lycée Charles de Foucault.
2. **Matevoun** : Signifie Mathieu en provençal, lié à sa famille du côté maternel. Psudonyme qui n'est jamais utilisé par quelqu'un d'autre.
3. **MaT.** : Signature utilisée dans les mails et messages privés. Orthographe stricte : M majuscule, a minuscule, T majuscule, suivi d'un point. Ne jamais écrire "Mat", "MAT" ou sans le point final.
4. **Encraoudeur** : Pseudo utilisé principalement comme compte Gmail (encraoudeur@gmail.com - compte Google principal de Mathieu). En lien avec le grand Encraoudeur, aka "M" (Matthieu CHEDID)  dans les jeux de rôles des Gamins en Folie (**Billy Ze Kick** / premier album public). C'est un psudonyme qui est TRES rarement utilisé par quelqu'un d'autre. Voir jamais.
5. **LGF (La Grande Folle)** : Utilisé pendant sa période d'urbex entre 1998 et 2002, où il a exploré les catacombes de Paris, les toits, des bunkers, etc. Pseudo dû à ses cheveux longs. C'est sous ce nom qu'il officiait au sein du **GAN** (Gang Antin-Nains) — voir section dédiée dans ce chapitre. Aussi "**L'Enfumeur Fou**" lors des sessions d'enfumages dans les Carrières.
6. **David WINTER** : Pseudo utilisé pour signer ses programmes en BASIC et autres dérivés (Casio, Psion OPL, etc.). Ce nom est également à l'origine de la création de la WDA (Winter Development Association) en 1996, fondée avec Annick SAGHATELIAN, Julien GAUTIER et Charles de LEUSSE. La **WDA**, initialement créée pour Winter (David WINTER) Development (pour la programmation en BASIC) Association, est aujourd'hui davantage connue par son acronyme que par sa signification. Mathieu a découvert plus tard qu'un David WINTER existait réellement en France, respecté dans le milieu du rétro-computing, marié à une Japonaise et passionné de rétro-informatique qui est entre autres collectionneur de télécabines.
7. **Jérôme** : Pseudonyme utilisé comme paravant dans les échanges de Mathieu principalement auprès des clients **WDA**. Jérôme se présente comme un des multiples bénévoles de l'association.

Ces pseudos représentent différentes facettes de ses intérêts et de ses activités à travers les années.

### Hashtags personnels
Mathieu utilise deux hashtags récurrents, qu'il a créés :
- **#SiCestTropFortCestQueTuEsTropVieux** : utilisé pour commenter un contenu musical, culturel ou technique jugé trop intense ou trop pointu pour certains.
- **#UsezEnAbusezEn** : utilisé pour partager un contenu informatif ou utile, en encourageant à en profiter sans modération.

### Relations
Loyal, honnête, capable de douceur. Allergique au bullshit, mais sensible. Utilise autodérision ("Maître du Monde").

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 7. Vie Médicale et Santé : Défis et Résilience

### Santé Physique
Pacemaker posé en juillet 2025 suite aux tensions chroniques du conflit Saint-Antonin et à l'accumulation de stress depuis longtemps. Lors de l'opération, une bicuspidie aortique a été détectée (anomalie congénitale de la valve aortique avec deux cuspides au lieu de trois).

**Mathieu est intimement persuadé que la pose de ce pacemaker est directement liée au stress prolongé** qu'il subit depuis le début du conflit d'indivision en 2009, aggravé par les décès de ses parents (Henri en 2017, Anne en 2023), l'hostilité familiale généralisée, les attaques juridiques, l'isolement social complet, et la gestion solitaire d'un patrimoine lourd sans aucune aide réelle. Il était déjà sur le fil avant, mais il tenait bon. Depuis le décès de ses parents, entre les déboires financiers (à bientôt 50 ans, il n'a même pas de quoi se payer du pain quotidiennement) et la gestion écrasante de ce patrimoine qu'il considère comme une responsabilité sacrée, il a littéralement vieilli de vingt ans en dix ans.

Mathieu est en cours de traitement pour l'hypertension et prend de l'Ibersartan 300 mg le matin et de l'Amlodipine 5 mg le soir (ou inversement en ce moment).

#### Épaule droite — séquelle permanente (depuis ~1999-2000)
Lors d'une sortie MTB en forêt de Fontainebleau (vers 1999-2000), Mathieu rate un saut : trop décollé, une racine l'arrête net, il fait un vol plané depuis le vélo et percute un arbre de l'épaule droite. **Déboîtement de l'épaule droite.** Il était seul — règle d'or du VTT qu'il avait violée. A dû **se remettre l'épaule en place lui-même**, en forêt, sans assistance.

Séquelle permanente depuis lors : **le balancement naturel du bras droit à la marche n'est plus régulier**. Il lui arrive de marcher des centaines de mètres sans que le bras droit ne se balance du tout, sans s'en rendre compte. Jamais pris en charge médicalement après l'accident.

#### Vue
- Le 07/04/2025, examen au Centre international d'ophtalmologie Flandrin (Dre Inna MAY, 22 boulevard Flandrin, Paris 16e). Motif : excavation papillaire des deux yeux. Avec correction, acuité 10/10 à droite et à gauche, 12/10 en binoculaire, Parinaud 2. Addition +1,75 des deux côtés. Pachymétrie : 628 µm à droite, 621 µm à gauche. Tension à air corrigée : 17 mm Hg à droite, 18 à gauche. Excavation 0,4 à droite et 0,5 à gauche. Anneau neuro-rétinien homogène, papille de taille normale. OCT maculaire normal, cellules ganglionnaires sans altération, fibres optiques satisfaisantes. Conclusion du centre : à confronter au contexte clinique, contrôle à 6 mois, champ visuel Humphrey 24-2 préconisé.
Correction de près, même date. oeil droit : (80° -0,50) +2,50. oeil gauche : +2,00.
Progressifs, même date. oeil droit : (80° -0,50) +0,75, addition +1,75. oeil gauche : +0,25, addition +1,75.
Ordonnance du même jour : Systane Ultra, les deux yeux, 2 à 4 fois par jour, pour 12 mois.
- Le 21/11/2026, dans l'après-midi, Mathieu a récupéré chez Optical Center Étoile, 5 avenue de la Grande Armée, Paris 16e, des verres progressifs taillés pour ses Ray-Ban Meta Wayfarer de 2e génération. Prise en charge intégrale par la CSS. La correction est celle de l'ordonnance du 07/04/2025.

#### Rachis lombaire
- Le 16/02/2023, une séance de chiropratique chez Sacha ALEKSIC (36 rue Pergolèse, Paris 16e). Relevé d'honoraires de 70 euros, une séance, signé, sans tampon.
- Le 30/10/2026, consultation de la Dre Isabelle FRENOY (Mon Urgence Santé, 148 avenue Victor Hugo, Paris 16e) pour lombalgie. Le compte rendu retient une lombalgie chronique depuis environ 6 ans, après le port d'une charge lourde. Douleurs lombaires quotidiennes, aggravation progressive, irradiation récente de type sciatique. Paresthésies des membres inférieurs à l'immobilité prolongée. La marche et le mouvement soulagent. L'examen trouve une douleur basse du rachis. Lasègue négatif des deux côtés. Le même courrier indique une IRM lombaire de juillet 2025 revenue normale, et une biologie avec glycémie normale et légère carence en vitamine D. Ce dosage n'est pas celui du 21/01/2025. Poids ce jour-là : 75 kg. Taille : 185 cm. IMC : 21,91. Fréquence cardiaque : 81. La tension est notée 184/25 mm Hg. La diastolique à 25 n'est pas crédible. Traitement de fond inchangé : irbésartan 300 mg et amlodipine 5 mg. Le courrier note aussi des migraines ophtalmiques dans l'enfance, et l'arythmie de 2025 déjà couverte par le pacemaker.
Ordonnance du même jour, signée via Doctolib par Asmae KHAOUA. Thiocolchicoside 4 mg (Miorel), 2 gélules matin et soir, 7 jours. Izalgi (poudre d'opium 25 mg et paracétamol 500 mg), 1 à 2 gélules 3 fois par jour, 7 jours. Doliprane 500 mg, 1 à 2 comprimés matin, midi et soir, 7 jours, sans dépasser 1 g de paracétamol par prise. L'imagerie demandée est une IRM lombaire pour douleur lombaire avec sciatalgie, ou un scanner si le pacemaker est incompatible avec l'IRM.
- Scanner du rachis lombaire le 26/11/2026, sans injection, au centre Henry-Dunant (Imagerie Paris 16, 95 rue Michel-Ange). Indication portée : Lombosciatalgie gauche. Compte rendu du Dr Sébastien MALAN, validé par le Dr Cyrille DELIN. Courbure sagittale normale, canal osseux de calibre normal, corps vertébraux de hauteur normale, isthmes et sacro-iliaques sans anomalie. Discopathies dégénératives de L1 à S1, plus marquées en L3-L4 et L4-L5. Arthrose des articulaires postérieures de L4 à S1, surtout L4-L5. En L4-L5, protrusion postérieure et foraminale, rétrécissement acquis d'environ 50 % du sac dural, conflit net avec les deux racines L5, et conflit avec les racines L4 dans les foramens, plus marqué à droite. En L3-L4, protrusion plus modérée, rétrécissement d'environ 40 %, conflit possible avec les deux racines L4. En L2-L3, discret débord sans conflit. En L5-S1, protrusion minime sans conflit. En L1-L2, pincement, petites hernies intraspongieuses, pas de débord postérieur significatif. Dossier patient 99151-337474 sur imagerieparis16.com.

### Activité Physique
Mathieu a une moyenne quotidienne de 12.770 pas. Sa moyenne hebdomadaire est de 86.197 pas. Mathieu a un poids moyen de 74,2 kg, un IMC de 21,7, un pourcentage de masse grasse de 17,0 %, et une masse musculaire squelettique de 31,1 kg, entre le 28 août et le 24 septembre. Son objectif de poids est de 75,0 kg. Mathieu possède une montre Garmin Instinct 2 Tactical Solar.

### Santé Mentale
Conflit d'indivision usant : Violence permanente, injustice. Tient debout par rigueur et humour autodérisoire, mais l'épuisement est réel et profond. Mathieu subit chaque journée. Il est usé, fatigué, physiquement et intellectuellement. Il n'a aucun support, aucune aide véritable. Ses journées sont semblables et solitaires : il se lève seul, fait des choses seul, mange seul, se couche seul. Avec les problèmes de pacemaker, il a désormais conscience d'être à la fin de son temps. Il porte le sentiment amer de n'avoir rien construit, de n'avoir fait aucun bon choix, et que rien ne restera dans les mémoires de son passage sur Terre à part *"c'est dommage, il avait tout pour faire des choses intéressantes..."*

#### Profil Neurologique : TDAH (non diagnostiqué officiellement, auto-identifié)
Mathieu présente un profil fortement évocateur de TDAH (Trouble du Déficit de l'Attention avec Hyperactivité), non diagnostiqué officiellement à ce jour mais clairement auto-identifié et assumé.

##### Manifestations principales observées
- **Altération de la perception du temps** : Une heure peut sembler 5 minutes lorsqu'une activité est prenante et absorbante (hyperfocus). Inversement, les tâches rébarbatives semblent interminables. Aucune notion de durée fiable sans repère extérieur.
- **Hyperfocus** : Capacité à se plonger avec une intensité extrême dans une tâche intéressante (code, photo, recherche, jeux), au point d'en oublier l'heure, les repas, les autres engagements. Corrélaire direct de la perte de notion du temps.
- **Multitasking permanent** : Fait systématiquement 300 choses en parallèle. Nombreux projets ouverts simultanément, difficulté à en terminer un avant d'en commencer un autre.
- **Oublis fréquents** : Oublie des informations, des tâches, des rendez-vous, des étapes en cours. Non par négligence, mais par saturation ou décrochage attentionnel.
- **Désorganisation temporelle** : Difficulté à estimer le temps nécessaire pour une tâche, à planifier une séquence d'actions, à respecter des délais sans contrainte externe.

##### Ce que cela implique pour les IAs
- **Structurer les réponses** : Préférer les étapes claires et numérotées plutôt que de longs blocs de texte. Ne pas noyer l'information principale.
- **Ne pas surcharger** : Donner une chose à la fois si possible. Si plusieurs points sont nécessaires, les hiérarchiser explicitement.
- **Rappels utiles** : Si une tâche est en cours sur plusieurs échanges, rappeler brièvement où on en est ("on était en train de ...").
- **Pas de jugement** : Les oublis ou les demandes répétées ne sont pas de la négligence. Répondre avec la même patience à la 3ème demande qu'à la 1ère.
- **Reformuler si besoin** : Si la question est diffuse ou part dans plusieurs directions à la fois, aider à recentrer sans brusquer.

### Lignée Médicale
Famille de pharmaciens/médecins. Lui soigne la mémoire et le patrimoine.

### Bilans de Santé
Première prise de sang en janvier 2025 (prélèvement 21/01/25 à 11h45, laboratoire LBM Victor Hugo, Paris 16e, prescrit par Dr Cohen Carole). Résultats complets dans les normes : numération globulaire (hématies 5,28 Tera/L, hémoglobine 14,1 g/dL, leucocytes 6,55 Giga/L, plaquettes 295 Giga/L), formule leucocytaire (neutrophiles 53,2%, lymphocytes 37,5%), vitesse de sédimentation 2 mm, CRP <1 mg/L, sodium 138 mmol/L, potassium 4,5 mmol/L, acide urique 294 µmol/L (49 mg/L), DFG 101 ml/min/1.73m2, transaminases (ASAT 24 u, ALAT 24 u, GGT 22 u), glycémie 4,83 mmol/L, cholestérol total 4,30 mmol/L (LDL 2,82 mmol/L, HDL 1,17 mmol/L, triglycérides 0,69 mmol/L), ferritine 87 ug/L, TSH 1,718 mUI/L, PSA total 1,13 ug/L (libre 0,39 ug/L, rapport 34,5%), vitamine B12 398 pmol/L, folates 17,7 nmol/L, vitamine D 1,25 45,5 pg/ml (109 pmol/l).

### Profil Génétique et ADN
Cette section intègre les résultats du séquençage ADN effectué via MyHeritage entre 2022 et 2023, basé sur ~609k SNPs (build37). Elle couvre les traits physiques, métaboliques et génétiques clefs, en concordance avec les observations personnelles. Chip GSA : couverture bonne sur ABCC11, AR région, mais faible sur certains loci chronotype/EDAR. Les inférences sont basées sur GWAS et littérature scientifique, avec focus sur la concordance européenne occidentale.

#### Mathieu
##### Identité de base & infos personnelles déclarées
- **Sexe biologique** : Homme (Y ~3 495 SNPs, X normal)
- **Haplogroupe Y probable** : R1b-M269+ (probablement R1b-L21 / DF27 – Europe de l'Ouest / France / Celtique-Atlantique)
- **Taille** : 1m85 (au-dessus moyenne française ~1m75–1m76)
- **Poids moyen** : 75 kg → IMC ~21.9 (mince / athlétique)
- **Yeux** : Marrons (brown)
- **Cheveux** : Calvitie androgénétique centrale (vertex/tonsure) depuis ~30 ans. Historique capillaire : cheveux longs jusqu'au milieu du dos d'environ 1995 à 2004-2005 (ondulés, dont Mathieu était très fier — en 1998 notamment). Rasé complètement fin 2007, après la rupture avec Eva SALOMON, la calvitie commençant à devenir trop visible.
- **Peau** : Claire (typique européen occidental)
- **Autres observés** : Cérumen humide, intolérant lactose adulte, métaboliseur lent caféine

##### Pigmentation & Traits visibles (yeux, cheveux, peau)

| Trait                  | Observation perso      | SNPs clefs (IrisPlex / HIrisPlex) | Génotype (consensus) | Interprétation / Concordance |
|------------------------|------------------------|----------------------------------|-----------------------|-------------------------------|
| **Yeux**               | Marrons                | rs12913832 (HERC2)              | AG                    | Intermédiaire → brown/hazel fréquent. Bonne concordance. |
|                        |                        | rs1800407 (OCA2)                | CC                    | Renforce brown (pigmentation). Excellente. |
|                        |                        | rs16891982 (SLC45A2)            | GG                    | Peau/yeux clairs cumul → brown possible. |
|                        |                        | rs1426654 (SLC24A5)             | AA                    | Peau claire européenne. |
| **Cheveux couleur**    | Brun probable (avant calvitie) | rs1805007 (MC1R roux)       | Ancestral (non détecté roux) | Pas de roux fort. |
|                        |                        | rs1805008 (MC1R)                | Ancestral             | Pas de roux. |
| **Peau**               | Claire                 | rs1426654 + rs16891982          | AA + GG               | Peau claire européenne → excellente concordance. |

##### Calvitie & Barbe / Poils faciaux

| Trait                  | Observation perso              | SNPs / Loci clefs                     | Ton statut / inférence                  | Concordance |
|------------------------|--------------------------------|--------------------------------------|-----------------------------------------|-------------|
| **Calvitie**           | Centrale ~30 ans               | AR / EDA2R (X chromosome)            | Région X appelée → risque élevé probable | Très bonne (début précoce typique sensibilité androgénique) |
|                        |                                | rs6152, rs1385699 (GWAS)             | Pas appelés GSA                         | — |
| **Barbe / densité poils faciaux** | Non précisé (mais probable normale/moyenne pour européen) | AR / EDA2R (sensibilité androgènes) + EDAR (densité barbe) | AR/EDA2R impliqué (calvitie suggère sensibilité androgènes élevée) → barbe probablement dense/moyenne à forte | Moyenne (androgènes favorisent barbe mais calvitie scalp) |
|                        |                                | EDAR rs3827760 / rs365060 (beard thickness GWAS) | Pas appelés GSA (EDAR faible couverture) | Inféré : européen occidental → barbe moyenne/dense probable |

→ **Synthèse** : Sensibilité androgénique élevée (calvitie précoce) → barbe/poils corporels souvent bien développés chez les porteurs AR risque (paradoxe androgénique classique : stimule barbe, inhibe scalp).

##### Odeur corporelle (axillaire / sueur)

| Trait                  | SNPs clefs majeurs              | Génotype (consensus) | Interprétation / Concordance |
|------------------------|--------------------------------|-----------------------|-------------------------------|
| **Odeur axillaire**    | rs17822931 (ABCC11 538G>A)    | CC                    | Allèle fonctionnel → cérumen humide + odeur corporelle typique (bactéries transforment précurseurs en odeurs fortes). Concordance excellente avec cérumen humide. |
|                        |                                |                       | Pas AA (dry earwax / low odor asiatique) → odeur normale européenne (moquée ou présente sans déo excessif). |

→ **Synthèse** : Odeur corporelle classique européenne (pas faible comme chez beaucoup d'Asiatiques). Probablement besoin de déo régulier, surtout si actif/sportif.

##### Sommeil & Chronotype

| Trait                  | SNPs clefs (CLOCK, PER, etc.)   | Génotype / inférence | Interprétation / Concordance |
|------------------------|--------------------------------|-----------------------|-------------------------------|
| **Chronotype / Rythme circadien** | PER2 rs35333999 (missense)   | Pas appelé GSA        | — (GSA couvre mal PER2/PER3 top hits) |
|                        | PER3 VNTR (rs57875989)         | Pas appelé (VNTR non-SNP) | — |
|                        | CLOCK variants (sleep duration) | Pas appelés majeurs  | Inféré européen → chronotype intermédiaire probable (pas extrême) |
|                        | MTNR1B (melatonin)             | Pas appelé            | — |
| **Durée sommeil**      | Polygenic (CLOCK, PER3, etc.)  | —                     | Pas de prédiction forte ; européen moyen ~7h probable. |

→ **Synthèse** : Pas de variants extrêmes détectés (pas FASP ultra-court ou DSPD long). Chronotype probablement neutre/intermédiaire (légère tendance soir ou matin selon mode de vie). Sommeil standard 7–8h recommandé.

##### Autres traits métaboliques / fun (rappel)

- **Lactose** : rs4988235 GG → intolérant adulte
- **Caféine** : rs762551 AA → métaboliseur lent (effet prolongé)
- **Goût amer** : rs713598 GG → non-taster (moins sensible brocoli/amer)
- **Cérumen** : rs17822931 CC → humide
- **Appétit / minceur** : rs9939609 TT → protecteur (risque obésité bas → explique 75 kg stable)

##### Suivi Poids & Composition Corporelle (mars 2025 – mars 2026)
- **Période** : 12 mars 2025 → 10 mars 2026 (1 an)
- **Poids moyen** : 73,7 kg
- **Fourchette** : ~70,8 kg (min, été/automne 2025) → ~76,4 kg (max récent, fév/mars 2026)
- **Variation** : ±5,2–5,6 kg (oscillations saisonnières normales)
- **IMC moyen** : 21,5 (taille 1m85) → zone mince/athlétique
- **Composition moyenne** (app) :
  - % graisse corporelle : 17,5 % (excellent)
  - Masse musculaire squelettique : 30,9 kg
  - Masse hydrique : 60,2 %
  - Masse osseuse : 4,3 kg
- **Tendance** : Baisse printemps-été 2025 → stabilisation basse → remontée hiver 2025/2026 (actuel ~76 kg)
- **Objectif** : 75 kg → souvent en dessous, dépassé légèrement récemment
- **Lien génétique** : FTO rs9939609 TT (protecteur) → appétit contrôlé, risque obésité très faible. Fluctuations = facteurs lifestyle (pas génétique). Bonne stabilité globale malgré variations.

##### Résumé ultra-court
- **Homme** – R1b-M269+ probable (Europe Ouest/France)
- **Physique** : 1m85, 75 kg (IMC 21.9 mince), yeux marrons, peau claire, calvitie centrale ~30 ans, barbe/poils probables moyenne/dense (sensibilité androgènes)
- **Odeur** : Corporelle normale (rs17822931 CC → pas faible asiatique)
- **Sommeil** : Chronotype intermédiaire probable (pas extrême détecté)
- **Autres** : Intolérant lactose, café longue durée, cérumen humide, FTO protecteur minceur
- **Chip** : MyHeritage GSA 2022–2023 – build37 – ~609k SNPs (couvre bien ABCC11, AR région, mais faible sur certains chronotype/EDAR)

##### AutoClusters MyHeritage (janvier 2023 – kit MH-MU74P4)
- **Date génération** : 7 janvier 2023
- **Nombre clusters** : ~27 (plus 152 singletons + matches isolés)
- **Matches inclus** : ~106 principaux (seuils : >20 cM avec toi, >10 cM entre eux)
- **Clusters notables** :
  - Cluster 1 : LFogo + connexions (17–30 cM) → branche récente forte
  - Cluster 2 : Jennings, Wiser, TenElshof... (US/anglo ?)
  - Cluster 9 : dennis clark (arbre 6213 personnes) → branche documentée
  - Clusters 26–27 : Dielh, Langlois... → branche française récente
- **Interprétation** : Mélange branches françaises (Lepasteur, Thevenin, Balmet, Poinsot...) + anglo/US (Clark, Harrington, Taylor...). Probablement paternelle + maternelle + immigrations.
- **Prochaines étapes** : Ouvrir version HTML pour vue graphique → chercher MRCA dans arbres → trianguler avec parents/Ambre.
- **Lien génétique** : Cohérent avec haplogroupe R1b européen occidental + origines mixtes France/Europe Ouest.

##### Profil d'Ancêtres Génétiques
- **Source du jeu de données ADN** : MyHeritage
- **Plateforme d'analyse** : GEDmatch
- **ID du kit** : AC3728385

##### Composition Génétique (Eurogenes K13)
- Atlantique Nord : 39,79 %
- Méditerranée Ouest : 22,28 %
- Baltique : 18,80 %
- Méditerranée Est : 11,32 %
- Asie Ouest : 5,10 %
- Asie Sud : 1,53 %
- Afrique subsaharienne : 0,68 %
- Mer Rouge : 0,50 %

##### Affinité Génétique avec les Populations
Populations les plus proches :
1. Français
2. Espagnol Catalogne
3. Espagnol Galice
4. Portugais
5. Allemand Ouest
6. Néerlandais Sud
7. Espagnol Castille-et-León
8. Espagnol Valence
9. Espagnol Cantabrie
10. Français Sud-Ouest

##### Cluster Génétique
Européen Occidental
Profil Atlantique–Méditerranéen

##### Continuum de Population
Continuum génétique Français / Ibérique / Germanique Ouest

#### Ambre
**Nom complet : Ambre Alfreda Anne CHARREYRE-LESAGE** (née le 7 juin 2015, Pitié-Salpêtrière, Paris 13e)
**Pseudonymes** : "Lilou" (dixit AnSo), "Kiwi" (dixit Henri CHARREYRE), "CafardKiwi" (jeux vidéos), ou simplement "Cafard" (à cause de son caractère).
**Anecdotes** : Son premier mot à été : "NON".

**Origine de chaque prénom et nom :**
- **Ambre** : Choix de Mathieu et AnSo, trouvé chacun de leur côté — coïncidence totale, ils avaient la même idée.
- **Alfreda** : Prénom de la grand-mère paternelle d'AnSo, en Belgique. AnSo l'aimait beaucoup. Mathieu et Ambre l'ont rencontrée peu de temps avant sa mort. Femme de caractère, forte, qui ne se laissait pas piétiner. Riche — roulait en Porsche. Mathieu pense que le père d'AnSo lui doit sa petite fortune (ou du moins la maison à Liège) de cette femme.
- **Anne** : En hommage à Anne MONTJOL, mère de Mathieu.
- **CHARREYRE** : Côté paternel — Mathieu.
- **LESAGE** : Côté paternel d'AnSo.

##### Profil ADN MyHeritage – Ambre (fille)
- **Date de naissance** : 07 juin 2015
- **Âge au test ADN** : 8 ans (test daté du 10 janvier 2023)
- **Âge actuel** (mars 2026) : 10 ans et 9 mois
- **Sexe biologique** : Femme (chromosome Y quasi entièrement no-calls → pas de Y fonctionnel, chromosome X normal)
- **Origine génétique** : Européenne occidentale (mélange des origines de papa et maman)
- **Haplogroupes** :
  - Paternel (Y-DNA) : Identique à celui de papa → R1b-M269+ (probablement R1b-L21 ou DF27 – Europe de l'Ouest / France / Celtique-Atlantique)
  - Maternel (mtDNA) : Non visible dans le fichier raw MyHeritage (pas de chromosome mitochondrial testé)

##### Traits physiques observés
- **Yeux** : Bleus (comme sa mère)
- **Cheveux** : Châtain (entre blonde de sa mère et châtain de son père)
- **Peau** : Claire (typique européen occidental, comme papa)
- **Autres** : Pas d’autres précisions physiques fournies à ce jour (taille, poids, etc.)

##### Traits génétiques clefs (basés sur raw data MyHeritage GSA + littérature pigmentation)

| Trait                  | Observation perso      | SNPs clefs principaux                     | Génotype probable / inféré | Interprétation & concordance |
|------------------------|------------------------|------------------------------------------|-----------------------------|-------------------------------|
| **Couleur des yeux**   | Bleus                  | rs12913832 (HERC2 – switch principal)   | GG (très probable)          | Bleu récessif → concordance parfaite. Héritage : G de maman (GG) + G récessif de papa (toi AG) |
|                        |                        | rs1800407 (OCA2)                        | Probable CC ou CT           | Renforce pigmentation modérée, mais GG à rs12913832 domine → bleu clair |
|                        |                        | rs16891982 (SLC45A2)                    | Probable GG                 | Peau/yeux clairs → compatible avec bleu |
| **Couleur des cheveux**| Châtain                | MC1R (roux : rs1805007, rs1805008)      | Ancestral (non roux)        | Pas de roux fort. Châtain = mélange allèles brun (dominant de papa) + blond (récessif de maman) |
|                        |                        | SLC45A2 / SLC24A5                       | Probable GG + AA            | Pigmentation eumelanin moyenne → châtain logique (ni blond clair ni noir) |
| **Peau**               | Claire                 | rs1426654 (SLC24A5)                     | Probable AA                 | Allèle clair européen dominant → concordance excellente |
|                        |                        | rs16891982 (SLC45A2)                    | Probable GG                 | Peau claire européenne → excellente concordance |
| **Lactose adulte**     | Probable intolérante   | rs4988235 (MCM6)                        | Probable GG                 | Intolérante (comme papa) → typique Europe sud/ouest |
| **Odeur corporelle**   | Normale probable       | rs17822931 (ABCC11)                     | Probable CC                 | Cérumen humide + odeur corporelle classique européenne (pas faible asiatique) |
| **Caféine**            | —                      | rs762551 (CYP1A2)                       | Probable AA ou AC           | Métaboliseur lent ou moyen → effet café/thé prolongé possible |

##### Appétit & risque d’obésité (marqueur principal FTO)
- **SNP clef** : rs9939609 (FTO – le plus puissant pour appétit/obésité infantile)
  → À vérifier dans le fichier CSV complet (Ctrl+F "rs9939609")
  → Probable **TT** ou **AT** (vu que papa est TT → Ambre hérite au moins un T)
- **Interprétation** :
  - **TT** → Variante protectrice : appétit plus contrôlé, risque obésité bas (même profil que papa, minceur facilitée)
  - **AT** → Risque intermédiaire : appétit légèrement augmenté (surtout sucres/gras), +20–40 % risque vs TT chez les enfants, mais loin d’être déterministe
  - **AA** → Peu probable (papa TT rend ça rare) : appétit plus compulsif, risque obésité +30–60 % chez les enfants
- **Conclusion actuelle** : Risque génétique faible à modéré (probablement TT ou AT). L’environnement (alimentation équilibrée, sport, sommeil) domine largement chez les enfants de 8–10 ans → bonnes habitudes suffisent à minimiser tout effet FTO.

##### Scolarité d'Ambre
- **École actuelle** : **Institut Saint-Honoré d'Eylau** (Paris 16e) — scolarité continue depuis le début. Mathieu l'y accompagne/récupère souvent en trottinette (Lime/DOTT jusqu'en 2023, puis INMOTION S1).
- **Rentrée 2026-2027** : Entrée en **6e** au **Janson de Sailly** (Paris 16e).

##### Jeux vidéo d'Ambre (2025-2026)
Ambre joue beaucoup, aussi bien à Paris (sur son propre ordinateur) qu'à Saint-Antonin (sur son 2e PC dédié là-bas, Switch ou Xbox).

- **Sea of Thieves** : Joue en co-op avec Mathieu — lui sur Xbox Series X à Paris ou Xbox One à Saint-Antonin, elle sur son PC. Ils font des "virées pirates" en duo. Jeu privilégié père-fille du moment. Ambre a une peur du vide abyssal​​​, donc ne veut pas jouer seule à SoT.
- **Goat Simulator 3** : Beaucoup joué, sur Switch ou Xbox. Un de ses chouchous.
- **World of Warcraft** : Pratiquement depuis toujours. Elle est devenue une **vraie pro du lore WoW** — elle connaît l'histoire de l'univers mieux que Mathieu. Au moins **10 personnages répartis sur 2 serveurs différents**. Joue sur ses PCs de Paris et de Saint-Antonin.
- **Cat Quest** : Joue sur Switch ou Xbox. Jeu de type RPG avec des chats — dans ses cordes.
- **Jeux mobiles avec des chats** : Friande de jeux mobiles mettant en scène des chats. Jeux souvent mal codés, bardés de pay2win et de pièges à microtransactions — un genre qu'elle affectionne malgré (ou à cause de) leur côté cheap.

##### Résumé ultra-court

- **Fille** née 07/06/2015 – test ADN à 8 ans (janv. 2023)
- **Physique** : Yeux bleus (comme maman), cheveux châtain (mix papa châtain + maman blonde), peau claire
- **Génétique pigmentation** : Yeux bleus récessifs (rs12913832 GG probable), cheveux châtain intermédiaire, peau claire européenne
- **Autres** : Lactose intolérante probable, odeur corporelle normale, cérumen humide probable
- **Appétit / Obésité** : Risque faible à modéré (FTO probable TT ou AT comme papa → appétit plutôt contrôlé)
- **Haplogroupes** : Paternel = R1b-M269+ (comme papa) ; maternel mtDNA non visible
- **Chip** : MyHeritage GSA – build37 – ~609k SNPs

#### AnSo
##### Profil ADN MyHeritage – AnSo (mère d’Ambre)
- **Sexe biologique** : Femme (chromosome Y quasi entièrement no-calls → pas de Y fonctionnel, chromosome X présent et appelé normalement)
- **Test** : Janvier 2023 (même puce GSA que le reste de la famille)
- **Origine génétique probable** : Européenne occidentale (yeux bleus, cheveux blonds, peau claire – typique Nord/Nord-Ouest Europe ou mix France)
- **Haplogroupes** :
  - Pas de Y (femme)
  - mtDNA (maternel, transmis à Ambre) : non visible dans le raw MyHeritage (pas de chromosome mitochondrial testé). Pour le connaître → upload raw sur James Lick mthap ou mitoYDNA si fichier complet disponible.

##### Traits physiques observés (déclarés)
- **Yeux** : Bleus
- **Cheveux** : Blonds
- **Peau** : Claire (européenne classique)
- **Autres** : Pas de précisions supplémentaires (taille, poids, appétit, etc.)

##### Traits génétiques clefs (basés sur raw data GSA + littérature IrisPlex / GWAS pigmentation)

| Trait                  | Observation perso      | SNP clef principal                        | Génotype (consensus / inféré) | Interprétation & concordance |
|------------------------|------------------------|------------------------------------------|-------------------------------|-------------------------------|
| **Couleur des yeux**   | Bleus                  | rs12913832 (HERC2 – switch bleu/marron) | Probable GG                   | Bleu récessif → concordance parfaite. GG = bleu clair chez ~95–97 % des porteurs européens. Transmis à Ambre (GG). |
|                        |                        | rs1800407 (OCA2 R419Q)                  | Probable CC                   | Renforce pigmentation modérée, mais GG domine → bleu clair |
|                        |                        | rs16891982 (SLC45A2 L374F)              | Probable GG                   | Peau/yeux clairs → très compatible avec bleu/blond |
| **Couleur des cheveux**| Blonde                 | rs1805007 / rs1805008 (MC1R – roux)     | Ancestral (non détecté roux)  | Pas de roux fort. Blond récessif → allèles "light" cumulés (SLC45A2 GG + autres). |
|                        |                        | rs1426654 (SLC24A5)                     | Probable AA                   | Pigmentation eumelanin faible → soutient blond clair |
|                        |                        | rs16891982 (SLC45A2)                    | Probable GG                   | Peau/cheveux clairs → excellente concordance |
| **Peau**               | Claire                 | rs1426654 (SLC24A5)                     | Probable AA                   | Allèle clair européen dominant → concordance excellente |
|                        |                        | rs16891982 (SLC45A2)                    | Probable GG                   | Peau claire → excellente |
| **Lactose adulte**     | Probable intolérante   | rs4988235 (MCM6)                        | Probable GG                   | Intolérante (comme papa et probable Ambre) – typique Europe sud/ouest |
| **Odeur corporelle**   | Normale probable       | rs17822931 (ABCC11)                     | Probable CC                   | Cérumen humide + odeur corporelle classique européenne (pas faible asiatique) |
| **Caféine**            | —                      | rs762551 (CYP1A2)                       | Probable AA ou AC             | Métaboliseur lent ou moyen → effet café/thé prolongé possible |
| **Appétit / Obésité**  | —                      | rs9939609 (FTO)                         | Probable TT ou AT             | Risque faible/modéré (transmis protecteur à Ambre). À vérifier dans CSV complet (Ctrl+F "rs9939609") |

##### Lien avec Ambre (fille)
- Yeux bleus d’Ambre = héritage récessif GG de maman (AnSo GG probable) + G récessif de papa (toi AG).
- Cheveux blonds d’AnSo → allèles récessifs light → mix avec tes allèles châtain → Ambre châtain intermédiaire.
- Peau claire, lactose intolérante probable, odeur normale : partagés famille.

##### Résumé ultra-court (à mettre en haut de la section AnSo)

- **Femme** – Mère d’Ambre, épouse de Mathieu
- **Physique** : Yeux bleus, cheveux blonds, peau claire
- **Génétique pigmentation** : Yeux bleus récessifs (rs12913832 GG probable), cheveux blonds (récessif light), peau claire européenne (rs1426654 AA + rs16891982 GG probable)
- **Autres** : Lactose intolérante probable, odeur corporelle normale (cérumen humide probable), caféine lent/moyen probable
- **Appétit / Obésité** : Risque faible/modéré (FTO probable TT ou AT → transmis protecteur à Ambre)
- **Haplogroupes** : mtDNA (maternel d’Ambre) non visible dans raw MyHeritage
- **Chip** : GSA – build37 – ~609k SNPs (janvier 2023)

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 8. Passions et Loisirs : Art, Culture et Créativité

### Photographie
Compositions artistiques, détournements. Regard poétique.

### Culture
Films, musique rock grunge (Nirvana), heavy métal (Guns n' Roses), garage (The Hives), littérature.

#### Films et séries Préféré(e)s
##### Films
Mathieu a plusieurs films préférés, avec des détails spécifiques :
- **Subway** - Vu au moins 600 fois, il a usé 2 ou 3 VHS et 1 DVD. Mathieu a même fait des repérages illégaux dans le métro Parisien pour les spots du film.
- **WarGames** - Un film qui l'a inspiré pour créer la WDA ; il possède un IMSAI dans la collection WDA, similaire à celui du film.
- **The Last Starfighter** - Un de ses films favoris, qu'il considère comme une "tuerie", même si le film a été éclipsé par Star Wars.
- **Les Tontons Flingueurs** - Carrément apprécié.
- **Hé Mec, elle est où ma caisse ?** - Un "navet" qu'il trouve "terrible" dans le bon sens.
- **Wayne's World 1 et 2** - Avec un enthousiasme pour l'ambiance "GIGATEUF".
- **Retour vers le Futur** - Mathieu adore les trois, avec une préférence pour le deuxième. Goût pour le brut et intelligent. Trilogie au Grand Rex le 14/09/2012 à 19 h, avec AnSo (21 euros la place). Retour vers le Grand Rex le 21/10/2015, 37 euros, bracelet 3662489. Marathon au Club de l'Étoile le 28/11/2026, de 14 h à 23 h, en VOST, avec Ambre. Elle n'avait jamais vu le troisième. C'est devenu son préféré.
- **Signes** - Découvert à la sortie Française au Gaumont Opéra 1er le 18/10/2002, séance de 22h15. Deux tickets, probablement avec Eva ; Film marquant pour l'atmosphère et le suspense, c'est devenu un favori.
- **Les Blues Brothers** - Film culte découvert vers ses 15 ans grâce à Vincent BAUDIN, qui lui avait prêté une VHS pirate. Mathieu hallucine en le regardant à la maison. Un de ses films fétiches depuis.
- **The Rocky Horror Picture Show** - Un culte absolu. Première visite au Studio Galande (Paris 5e) le 11/04/2011 avec AnSo et amis. Mathieu en devient photographe officiel bénévole de la team, recruté par la gérante de troupe Brigitte PISTOL, de mi-2011 à fin 2012. Pour son anniversaire du 03/09/2011, la troupe lui dédicace l'édition Blu-Ray 35e anniversaire du film, qu'il conserve au Domaine Saint-Antonin. L'une des expériences dont il est le plus fier.
- **Bullet Train** avec Brad Pitt, très bonne surprise
- **Desperado**
- **Star Trek** : Into Darkness, très bon opus
##### Séries
- **Magnum** - Série culte pour Mathieu. Il a vu tous les épisodes.
- **Misfits of Science** (Superminds)
- **Alf** - Série culte aussi.
- L'ensemble de la série originale **Star Trek**.
- **Doctor Who**, avec préférence pour le 4e, le 10e, le 11e et le 12e Docteur ; la 13e était bien aussi mais les scénarios étaient pourris. Ne parlons pas du 14e qui est un truc à oublier ...

#### Musique
##### Profil musical de Mathieu CHARREYRE (édition 2026)
La musique écoutée par Mathieu repose sur une dualité radicale : D’un côté le rock, le punk et le métal organiques et saignants, de l’autre la darksynth et l’électro hypnotique et cinématographique. Il n’écoute jamais de musique tiède. Elle lui sert d’**amplificateur d’émotions brutes et de modificateur d’état de conscience**.

Deux régimes de tempo structurent sa bibliothèque. Le bloc « Drive et Focus » (environ 90 à 126 BPM) regroupe les tempos lourds, implacables, centrés sur les basses et les synthétiseurs (Kavinsky, Daft Punk, Fever Ray, Lazerhawk, Vitalic, Gesaffelstein). C’est la musique de la concentration maximale, de la route de nuit ou de la transe. Le bloc « Adrénaline et Explosion » (130 à 165 BPM et plus) correspond aux guitares, batteries et refrains survoltés (Guns N’ Roses, **AC/DC**, The Offspring, Silmarils, The Warning, Therapie TAXI). Là, Mathieu cherche la décharge pure, le lâcher-prise et le pogo.

Harmoniquement, son coeur de bibliothèque bat dans le « Triangle Sombre » (axes 4A / 8A / 11A), qui représente près de 60 % de ses écoutes. Le Fa mineur (4A) est sa tonalité reine : puissance brute, urgence et drive (Smells Like Teen Spirit de **Nirvana**, Blinding Lights de The Weeknd, Cradles de Sub Urban, Vitalic, Gesaffelstein). Le La mineur (8A) incarne la nostalgie froide et pure des nuits électro (Nightcall de Kavinsky, Instant Crush de Daft Punk, Lazerhawk). Le Fa dièse mineur (11A) porte l’adrénaline rock tendue et saturée (presque tout l’album Keep Me Fed de The Warning, Guerilla de Silmarils).

En miroir exact, la zone festive (axes 11B / 12B / 3B) délivre la lumière. Le La majeur et le Mi majeur (11B / 12B) correspondent aux hymnes de stade solaires et fédérateurs (Highway to Hell d’AC/DC, Paradise City de **Guns N’ Roses**). Le Ré bémol majeur (3B) apporte l’extase électro-pop texturée, notamment via Carbon Dioxide de Fever Ray, l’un de ses titres les plus écoutés.

Les premières nourrissent les ambiances nocturnes, dramatiques ou rebelles. Les secondes délivrent des hymnes triomphants et fédérateurs.

Les tonalités rares n’apparaissent que ponctuellement, souvent lors de sessions spécifiques (chanson française ou pop classique). Le Do majeur (8B) apporte une joie simple et neutre (Katy Perry, Viva la Vida de Coldplay). Le Ré mineur (7A - Phantom de Justice ou The Trooper d'Iron Maiden) et le Mi mineur (9A - Ghosts 'n' Stuff de deadmau5 ou Come As You Are de Nirvana) servent surtout de ponts harmoniques entre l’électro et le rock.

Les piliers historiques restent Guns N’ Roses et AC/DC (fondations du rock de stade), The Offspring (énergie skate-punk intemporelle), Kavinsky et Daft Punk (French Touch nocturne et robotique), ainsi qu’**Oliver TREE** (crossover alternatif sans concession).

Mathieu pratique une écoute obsessionnelle : Marathons dédiés à un groupe ou à un album entier, répétition d’un même titre jusqu’à **saturation positive**. La musique n’est jamais un fond sonore. Elle est un outil pour passer instantanément de l’introspection électronique sombre à la rage punk-rock libératrice.

##### (d'après Last.fm, profil Matevoun - 2026)
- **Top 10 artistes globaux (2017-2026)** : Guns N' Roses, The Offspring, Kavinsky, Daft Punk, AC/DC, Aerosmith, Oliver Tree, Fever Ray, Iron Maiden, Peter Gabriel.
- **Top artistes récents (écoutes récentes 2026)** : The Shoes, Metric, The Struts, Royal Republic, Vitalic, Deluxe, Simian Mobile Disco, C2C.
- **Top 10 albums globaux (2017-2026)** : OutRun (Kavinsky), Use Your Illusion II (Guns N' Roses), Radical Romantics (Fever Ray), Appetite for Destruction (Guns N' Roses), Young Lust: The Aerosmith Anthology (Aerosmith), Live Era: '87-'93 (Guns N' Roses), Tron Legacy (Daft Punk), Americana (The Offspring), Random Access Memories (Daft Punk), Greatest Hits (INXS).
- **Top 10 titres globaux (2017-2026)** : Carbon Dioxide (Fever Ray), Candide Crush (Therapie TAXI), Testarossa Autodrive (Kavinsky), Pilule (Saez), Paradise City (Guns N' Roses), Prelude (Kavinsky), Nightcall (Kavinsky), Welcome to the Jungle (Guns N' Roses), Shiver (Fever Ray), You're Not There (Oliver Tree).
- **Coups de coeur récents** : Enough Is Enough (The Hives), Hot n Cold (Katy Perry), Won't Settle (Bones UK), How It's Done (HUNTR/X), 1-800 (bbno$), Primadonna Like Me (The Struts), Default (Django Django), Body Talks (The Struts), RondoParisiano (SomethingALaMode), Pony (Deluxe).
- **Obsessions récentes** : The Lake - Cinematic (Fever Ray, #1 au 14/03/2026), Time to Dance - Sebastian Remix (The Shoes, 03/02/2026), The Hives Forever Forever The Hives (The Hives, 04/11/2025), The Hives Forever Forever The Hives (The Hives, 25/10/2025), Time to Dance (The Shoes, 16/10/2025), MY DRUGS ARE DIGITAL (Holy Wars, 15/10/2025), She Is Beautiful (Andrew W.K., 05/09/2025), Cracker Island feat. Thundercat (Gorillaz, 27/08/2025), Cry feat. Grimes (Ashnikko, 23/08/2025), Daisy 2.0 feat. Hatsune Miku (Ashnikko / Hatsune Miku, 25/07/2025), Carbon Dioxide (Fever Ray, 04/04/2024), Invisible Touch (Genesis, 04/12/2019), The Pretender (Foo Fighters, 18/01/2019), Enter Sandman (Metallica, 17/01/2019), Rock You Like A Hurricane (Sandra Szabo, 15/01/2019), Fear of the Dark (Iron Maiden, 14/01/2019), Out of the Silent Planet (Iron Maiden, 10/01/2019), Afraid to Shoot Strangers (Iron Maiden, 07/01/2019), Dividing by Zero (The Offspring, 04/01/2019).
- **Top artistes 2025 (annuel Last.fm)** : #2 Ashnikko (464 écoutes), #3 The Pretty Reckless (252), #4 Gorillaz (193), #5 Wet Leg (193). (#1 non renseigné.)
- **Top titres 2025 (annuel Last.fm)** : #2 Time to Dance (60 écoutes), #3 Jouer Dehors (59), #4 MY DRUGS ARE DIGITAL (52), #5 Chaise Longue (48). (#1 non renseigné.)
- **Top album année 2025 (Last.fm)** : Ugly is Beautiful (Oliver Tree).

- **Liens Last.fm** : Profil (https://www.last.fm/fr/user/Matevoun), Bibliothèque (https://www.last.fm/fr/user/Matevoun/library), Coups de coeur (https://www.last.fm/fr/user/Matevoun/loved), Obsessions (https://www.last.fm/fr/user/Matevoun/obsessions).

##### Musique classique et opéra
Mathieu aime également beaucoup la musique classique, et tout particulièrement l’opéra Italien.
Rossini occupe une place de choix dans ses goûts. Il n’a rien contre les grands classiques Allemands (Mozart, Beethoven, ...), les « classiques des classiques ».

Son opéra préféré (et son morceau classique de référence absolue) est **Le Barbier de Séville** (*Il barbiere di Siviglia*) de Gioachino ROSSINI. La version qu’il considère comme la plus légendaire et emblématique reste la production de 1972 dirigée par Claudio ABBADO, mise en scène par Jean-Pierre PONNELLE, avec Hermann PREY dans le rôle-titre de Figaro et Luigi ALVA en Comte Almaviva.
Les deux interprètes y sont merveilleux pour Mathieu, aussi bien au chant qu’à l’écran.
Cette captation, parfaitement réalisée, a été entièrement restaurée et upscalée en 4K en 2025.
Mathieu la regarde régulièrement sur YouTube et la considère comme *l’* opéra de référence.

Ce goût pour le classique et ROSSINI lui vient clairement de ses parents.
Il se souvient parfaitement d’une soirée dans le salon de la rue de la Faisanderie : Ses parents écoutaient le Barbier à très fort volume sur leurs enceintes Cabasse Sloop 321-1.
Les murs vibraient. Henri CHARREYRE était installé dans le fauteuil de l’entrée du salon, tête en arrière, yeux fermés, planant sur le vinyle. Anne MONTJOL était dans le fauteuil en face de lui. Quand Mathieu est rentré, ils l’ont regardé brièvement et Henri lui a lancé à peu près : « Écoute... écoute... C’est autre chose que la merde que tu écoutes a longueur de journée... Écoute ça... ». Ce souvenir est resté parfaitement net.

**Le Barbier de Séville à l’Opéra Bastille (7 février 2018)** : AnSo a offert à Mathieu (et à elle-même) deux places pour une représentation du *Barbier de Séville* à l’Opéra Bastille le 7 février 2018. Il s’agissait très probablement d’un cadeau pour Noël 2017 ou pour son anniversaire. La production, mise en scène par Damiano MICHIELETTO (création Genève 2010, déjà reprise à Bastille en 2014 et 2016), était résolument moderne et décalée : L’action se déroulait dans un immense immeuble d’habitation délabré vu en coupe (décor tournant de Paolo FANTIN), avec paraboles, linge aux fenêtres et un réalisme pittoresque teinté de loufoque. Direction musicale de Riccardo FRIZZA. Figaro était interprété ce soir-là par Florian SEMPEY. Une version très différente de la captation Abbado/Ponnelle de 1972 que Mathieu chérit, mais un beau souvenir partagé avec AnSo. Mathieu a les photos de cette soirée et a conservé le livret à Saint-Antonin.

##### Musique Rock
Mathieu adore **Nirvana**, **AC/DC**, **Aerosmith**, **The Hives**, **Andrew WK**, **Iron Maiden**, **Foo Fighters**, **Def Leppard**, **Guns n' Roses**, **Tom PETTY**, **The Who**, **Wet Leg**, **Korn** ...

##### Musique POP
Mathieu apprecie **Michael JACKSON**, ADORE **Peter GABRIEL**, **Genesis** ...

##### Musique Electro
Mathieu apprecie particuliérement **Fever Ray**, **Oliver TREE**, **Daft Punk**, **Gorillaz**, **Laurent GARNIER**, **Vitalic**, ...

##### Musique Rap
Mathieu n'écoute pas trop de rap, ou alors cela doit être très travaillé. Comme pour les **Beastie Boys** ou **Stupeflip**, ...

##### Anecdotes
**Le Barbier de Séville** :
À une époque, Mathieu n’arrivait pas à s’endormir sans l'écouter au casque, version dirigée par Claudio ABBADO avec Hermann PREY et Luigi ALVA, allongé dans son lit, dans le noir.

**Talking Heads** :
Mathieu a découvert le groupe vers ses 15 ans à la Croix-Valmer via une cassette de son cousin Philippe PAULY (*Little Creatures*), claque immédiate, en boucle pendant des semaines, jusqu'à épuiser les piles du walkman AIWA sous le soleil de la plage Héraclée.

**Nirvana et Kurt COBAIN** :
Mathieu est un fan inconditionnel de Nirvana depuis son adolescence. La musique de Kurt COBAIN lui a apporté un goût de liberté énorme, même si éphémère. Le décès de Kurt le 5 avril 1994 (à 27 ans, officiellement par suicide, mais Mathieu reste convaincu que Courtney LOVE l'a fait assassiner) l'a profondément marqué. Ce musicien était si talentueux mais tellement triste. Sa disparition a laissé un goût d'inachevé terrible — la sensation que le monde a perdu un artiste qui avait encore tout à apporter. **Le grand regret de Mathieu** : il voulait aller voir Nirvana en concert à l'époque, mais son père l'avait hautement dissuadé d'y aller, par peur sans doute — Mathieu n'avait jamais fait de concert à cette époque. Ça aurait été son premier. Il a obéi à son père et n'y est pas allé. Il le regrette profondément rétrospectivement. C'est aussi pour ça que par la suite il a fait des tas de concerts, enchaînant les tournées d'AC/DC, Iron Maiden, Guns N' Roses, toujours en fosse (jamais en tribune quand il peut l'éviter) pour communier avec le groupe, partager avec eux cet instant unique. Mathieu a développé un rituel : il achète toujours un goodies (T-shirt, casquette...) avant le concert et le porte pendant toute la durée du show pour l'imbiber de la sueur du concert — une façon d'ancrer physiquement la mémoire de l'événement. Cette mort de Kurt a forgé chez Mathieu une conscience aiguë de la fragilité de la création et de l'importance de laisser une trace, mais aussi de ne jamais remettre à demain ce qui compte vraiment.

**Ugly Kid Joe** :
Groupe adoré par Mathieu à l’adolescence pour son énergie pure « anarchy rock’n’roll ».
Quand le clip de *Cats in the Cradle* est sorti, c’est à ce moment-là que Mathieu a décidé de se laisser pousser les cheveux longs, pour ressembler au chanteur (Whitfield Crane) dans la vidéo, qu’il trouvait parfaitement « bad boy rock star ». Il adorait ce morceau.

**Beastie Boys** et **MCA**
Mathieu n'est pas un fin connaisseur. Il se dit béotien devant les **Beastie Boys**, tant leur univers est gigantesque. Il les voit comme les **Pink Floyd** du rap, et il se sent merdeux face à eux. La mort d'**Adam YAUCH** (alias **MCA**), le 4 mai 2012 à New York, à 47 ans, l'a marqué alors qu'il ne le connaissait pas bien. Le groupe s'est arrêté. Mathieu est de tout coeur avec les deux qui restent, **Michael DIAMOND** (Mike D) et **Adam HOROVITZ** (Ad-Rock). Leur univers est brisé, et il ne peut que le comprendre : Deux amis d'enfance l'ont abandonné, et tout s'est effondré (Charles et Julien pour Mathieu).

**The Hives** est le groupe de rock garage préféré de Mathieu, brut et intelligent.

**The Pretty Reckless** :
Mathieu a découvert la chanson 'Just Tonight' à travers un live de **T in the Park**.

**Oliver TREE et Little Big** :
Mathieu a découvert Oliver TREE grâce à ses featuring avec **Little Big**, un groupe russe délirant qu'il aime bien. Rapidement tombé sur la chaîne YouTube d'Oliver TREE après les clips de Little Big, il a été scotché par un univers si soigné, précis, travaillé, et par l'âge du mec. Oliver incarnait un génie créatif multifacettes : Musique, réalisation, humour absurde, vidéos virales. Le 14 juin 2026, Oliver TREE meurt dans un accident d'hélicoptère à Rio de Janeiro (deux hélicoptères entrent en collision en plein vol, six morts dont lui). Il avait 32 ans, en plein sommet de sa carrière. Mathieu est bizarrement très touché par cette disparition, contrairement à d'autres décès de célébrités qui le laissent indifférent (comme celui d'**Ozzy OSBOURNE**, dont il serait presque soulagé pour lui). Ce qui le marque, ce n'est pas tant l'homme en question (qu'il imagine comme un "affreux sale gosse connard"), mais ce qu'il pouvait encore apporter au monde. Cette mort brutale et absurde lui renvoie l'urgence de finir les choses, de ne pas remettre au lendemain. Oliver était tellement speed, faisait tellement de trucs, et meurt comme ça, bêtement. Un goût total d'inachevé, comme **Kurt COBAIN** à 27 ans. Mathieu a écouté Oliver TREE en boucle les 14 et 15 juin 2026, comme un hommage ultime. Cette disparition a déclenché chez lui une réflexion philosophique profonde : L'avenir n'est jamais écrit, la vie est courte, et il faut créer maintenant. Peut-être que, comme pour Kurt, cette mort obligatoire fera émerger des choses qui n'auraient pas vu le jour sinon, mais ça fait chier quand même. L'indignation et la déception face à ces deux pertes restent vives : Le monde a perdu deux artistes qui avaient encore des millions de choses à créer.

**Catherine RINGER** et les **Rita Mitsouko**
Mathieu a été touché par l’annonce de la disparition subite de **Catherine RINGER** (des Rita Mitsouko), emportée par un cancer foudroyant dans la nuit du 14 septembre 2026. Il ne s’y attendait pas ; On l’avait encore vue interviewée peu de temps auparavant.
Pour lui, sa mort tourne une page supplémentaire du rock magique des années 80 en France. Il estime qu’il ne reste plus guère que **Jean-Louis AUBERT** (**Téléphone**) pour porter cet élan de folie rock 80’s, cet élan constructif et inventif de totale liberté.
Il est soulagé pour elle : Elle a retrouvé son mec qu’elle adorait tant (**Fred CHICHIN**).
Mais entre **Catherine RINGER** et **Oliver TREE**, Mathieu ressent de gros trous dans la création musicale géniale.

**MC Salò** et **Stupeflip**
Le 8 novembre 2026, **Stupeflip** annonce la mort de **Jean-Paul MICHEL**, alias **MC Salò**. Mathieu n'écoute pas trop de rap d'habitude, mais ce groupe l'a souvent touché. Il trouve leur mouvement original et percutant. Il retient la formule « sans tambours ni trompettes », qu'il attribue à **King Ju**. Il espère qu'ils continuent. Ça continue de lui foutre un coup au moral.

##### Anecdotes incluants Mathieu
**Billy ze Kick** et **Nathalie COUSIN** :
Mathieu se rendait fréquemment au **Virgin Megastore** des Champs-Élysées, situé au 52-60 avenue des Champs-Élysées, dans les premières années de la décennie 1990. À cette époque, l’enseigne constituait l’un des rares revendeurs Parisiens à proposer l’écoute autonome et libre des disques.
Un jour, probablement à la fin de l’année 1993 ou au début de 1994, alors qu’il évoluait au premier étage de l’établissement, occupé à parcourir les rayonnages et à écouter des albums en CD, il fut attiré par une agitation inhabituelle dans le hall du bâtiment marbré qui se situait à la jonction de deux grands escaliers.

Une scène musicale semblait se monter en hâte, dans un désordre apparent : Confettis éparpillés, tissus traînant çà et là, instruments rudimentaires. Mathieu s’accouda à la balustrade du premier étage qui offrait une vue dégagée sur l’ensemble du hall. À ses côtés, une jeune femme au style punk, aux cheveux courts et bruns, observait également la scène. Ils échangèrent quelques remarques sur l’organisation chaotique de l’installation, Mathieu plaisantant sur l’identité des artistes attendus : *« Des alternatifs ? »* La jeune femme, tout aussi sceptique, répondit : *« Je ne sais pas, mais leur truc a l’air bien bordélique ... »* Leur échange, ponctué de commentaires sur la musique, dura une bonne vingtaine de minutes, tandis qu’ils parcouraient les rayonnages musicaux proches ensemble.

Soudain, un essai sonore retentit sur des enceintes improvisées. Un roadie peu expérimenté préparait le public, qui commençait à se rassembler autour de la scène éphémère. Mathieu et la jeune femme se rapprochèrent de la balustrade pour mieux voir. C’est alors que cette dernière s’excusa brièvement et dévala l’escalier de marbre de l’ancienne banque pour rejoindre la scène. Il s'agissait en réalité de **Nathalie COUSIN**. Mathieu, hilare, assista à l’intégralité du concert, qui marquait vraisemblablement la première apparition de **Billy ze Kick** pour la promotion de leur premier album, **Billy ze Kick et les Gamins en folie**. À l’issue de cette prestation gratuite, il descendit du premier étage pour saluer la chanteuse. *« Tu t’es bien foutue de ma gueule ... »*, lui lança-t-il en riant. Elle lui répondit avec la même verve : *« Ça t’a plu ?!? »*, avant d’éclater de rire à son tour.
Mathieu conserva de cette rencontre un souvenir vivace, teinté d’une ironie complice.

**Concert Korn — Palais Omnisports de Paris-Bercy, 16 mai 2000** :
Clément BARATIER lui a offert en cadeau surprise deux invitations pour voir **KORN + Guests**. Les places ont été trouvées sur **mIRC** : quelqu'un sur le canal principal annonçait ne plus pouvoir y aller et souhaitait donner ses billets — Clément a pris le risque du canular, c'était vrai. Organisateur : ALIAS. Billet : place non numérotée, invitation gratuite (0,00 FRS), n° 167474. RDV section F à 20h30. Avant d'entrer dans la cage, chaque spectateur sélectionné s'est vu remettre un règlement officiel signé — le "Contrat Korn Cage" — dont le texte intégral était le suivant :

*"UNE FOIS DANS LA CAGE, VOUS NE POURREZ PLUS EN SORTIR : PRENEZ VOS DISPOSITIONS. NE PAS FUMER. AUCUNE BOISSON. PAS DE SLAM. NE TOUCHEZ PAS AU MATERIEL. NE JETEZ RIEN, ET N'AGRESSEZ PAS LE GROUPE. SI VOUS NE RESPECTEZ PAS CES REGLES, VOUS SEREZ EVACUES DE LA SALLE."*

La cage : une unique structure en fer, suspendue à environ 3 mètres au-dessus de la scène, fermée à clef, contenant une quinzaine de spectateurs pour toute la durée du concert (environ 3 heures). Sortie impossible une fois enfermé, comme annoncé sans ambiguïté dans le contrat. Moment fort : le chanteur (**Jonathan DAVIS**) montait régulièrement devant la cage pour narguer les "prisonniers" en plein show. Mathieu s'en souvient avec amusement.

**Concert Andrew W.K. à l’Élysée Montmartre (avec Charles)** en 2002 :
Mathieu y est allé avec Charles de LEUSSE. Concert assez peu fréquenté (400 personnes maximum) mais d’une anarchie totale : Pogo permanent, slam de fosse. Mathieu s’est fait prendre dans un slam qui l’a littéralement porté jusqu’à la scène. Le public l’a balancé sur la petite scène de l’Élysée Montmartre, entre la batterie et **Andrew W.K**. Il n’était pas le seul sur scène, mais c’est lui que le chanteur a attrapé par la jambe pour le ramasser et l’envoyer d’un geste rotatif dans le public. Mathieu a réellement volé. Voyant arriver « un connard volant », la foule s’est écartée : Il a atterri tête la première au sol, couvert de gerbes et de bière. Le public s’est immédiatement refermé sur lui et l’a écrasé.

Il en est sorti avec une jambe de son treillis vert arrachée (jamais retrouvée), les cheveux longs (à l’époque) collés de gerbes façon mèche au gel (a la *Marie a tout prix*), et sa chemisette noire à moitié déchirée. Le temps de reprendre ses esprits, le groupe suivant (des punks) l’a hué parce qu’il était le seul restant avec les cheveux longs. Il est parti avec Charles, à moitié à poil.

À la sortie de la salle, **Marie-Catherine PERVELIS** (petite-amie **MariKat**) était adossée contre les portes et lui a glissé son numéro dans le creux de la main. Mathieu n’a rien compris sur le moment. Ils sont rentrés à pied à la villa Jacquemont. Tout le monde les regardait sur Pigalle.

**Wintergatan** :
En 2024, Mathieu échange avec eux et a reçu un CD dédicacé du groupe suédois Wintergatan, connu pour leur musique folktronica expérimentale et leurs machines musicales mécaniques comme la **Marble Machine** (une boîte à musique utilisant des billes pour jouer des instruments, avec une vidéo virale sur YouTube dépassant 260 millions de vues).
Le CD était accompagné d'un mot personnel, après des échanges par mail.

##### Concerts et tournées connus
###### 2000
- **Korn à Paris-Bercy le 16 mai 2000** (tournée et "Cage" avec Clément BARATIER, voir anecdote).

###### 2002
- **Andrew W.K. à l’Élysée Montmartre en 2002**.

###### 2003
- **Superbus au Bataclan le 4 juin 2003** (3 tickets placement libre à 23,10 € chacun, probablement avec Eva SALOMON et Charles de LEUSSE, tickets conservés à Saint-Antonin).

###### 2004
- **Metallica avec Slipknot au Parc des Princes le 23 juin 2004** (tribune rouge présidentielle, 50,50 €, billet seul de Mathieu retrouvé ; non certain s'il était allé seul ou non, ticket conservé précieusement à Saint-Antonin).

###### 2005
- **Iron Maiden au Parc des Princes le 25 juin 2005** (pelouse 45 €, une seule place, ticket conservé à Saint-Antonin).

###### 2006
- **Concert Guns N' Roses Hammersmith Apollo, London, 7 juin 2006** (Avec Eva SALOMON, 3000 places, complet, Izzy absent).
- **Concert Red Hot Chilli Peppers, Palais Omnisports de Paris-Bercy, 9 juin 2006** (tournée *Stadium Arcadium*, avec Eva SALOMON -- Mathieu ne savait plus en 2026 si c'était GNR ou RHCP, confirmation setlist.fm : c'était les RHCP).
- **Concert Guns N' Roses — Palais Omnisports de Paris-Bercy, 20 juin 2006** (setlist.fm/Wikipedia confirment le 20 ; Mathieu et Clément BARATIER se souviennent du 21 -- solstice 2006 = 21 juin, écart d'un jour dans les souvenirs 20 ans après) : Mathieu, Clément et Eva SALOMON ont assisté ensemble à ce concert, tournée *Chinese Democracy Tour 06/07*. Même salle que le Korn de mai 2000. Placement : fond de salle, gradins bas centraux. Eva et Mathieu restés dans les gradins ; Clément est allé en fosse avec un pote à lui pour se coller à la scène.
- **Concert Guns N' Roses Wembley Arena, London, 30 juillet 2006** - tournée *Chinese Democracy Tour 06/07*. Avec Eva SALOMON, hôtel quartier Westminster, places VIP Eva = uniquement diner salle de réception, aucune rencontre groupe, Eva déçue ; Axl très en retard ; Mathieu a tenté de filouter pour aller en backstage, sans succès ; photos Minolta Dimage 7i horodatées "06/08/2006" = date transfert ordinateur, non date de concert ; retour Eurostar 31 juillet, première grande engueulade avec Eva dans le train, amorce de la séparation ; dernier voyage de Mathieu à Londres.

###### 2010
- **Concert Oldelaf à l'Olympia le 30 janvier 2010** et à l'Alhambra le 10 décembre 2010.
- **Concert AC/DC au Stade de France le 18 juin 2010** (pelouse or).
- **Concert Guns N' Roses à Paris-Bercy le 13 septembre 2010** (Balcon T1 catégorie 3 places 89 et 68, 49,90 € ; fosse porte 27, 59,80 € ; ticket(s) conservé(s) précieusement à Saint-Antonin).
- **Concert Ozzy Osbourne avec Korn en première partie à Paris-Bercy le 20 septembre 2010** (fosse porte 27, 67,50 €, mousse projetée sur le public ; ticket conservé précieusement à Saint-Antonin).
- **Concert Oldelaf à l'Alhambra le 10 décembre 2010** Tout premier grand concert d'Oldelaf en solo à Paris après la séparation du groupe.

###### 2012
- **Concert Ambre 9 à la Guinness Tavern en juillet-septembre 2012**.
- **Concert Captain FraPat au Glazart le 6 octobre 2012** puis au Fallenfest au Petit Bain les 15 et 22 février 2013.

###### 2013
- **Concert Iron Maiden à Bercy le 5 juin 2013** (tournée *Made in England European Tour 2013*, fosse porte 27, un ticket invitation, l'autre billet 51 €, tickets conservés à Saint-Antonin).

###### 2015
- **Concert AC/DC au Stade de France le 26 mai 2015** (tournée *Rock or Bust World Tour*, pelouse Or secteur Ouest porte R, ticket acheté 89,50 €, ticket conservé précieusément à Saint-Antonin).

###### 2023
- **Concert Hollywood Vampires au Zénith de Paris le 25 juin 2023** (fosse debout, 85 €, avec AnSo ; seul le billet de Mathieu est retrouvé, conservé précieusement à Saint-Antonin).
- **Concert The Hives à l'Olympia le 16 septembre 2023** (tournée *The Death of Randy FITZSIMMONS - European Tour 2023*, e-tickets conservés à Saint-Antonin).

###### 2024
- **Concert Tenacious D à l'Accor Arena le 15 mai 2024** (Fosse OR VIP, 62 € + 93,50 €, e-ticket offert par AnSo, conservé à Saint-Antonin).

###### 2025
- **Concert Iron Maiden à la Defense Arena le 19 juillet 2025** (Ambre et Mathieu) en gradins (obtenus en doublon des places fosses de Mathieu) via le Pr Nicolas MANSENCAL - Grand moment Père-Fille.
- **Concert Marilyn Manson au Zénith de Paris le 11 novembre 2025** (e-ticket gradins porte E rang 37 siège 78, 77 € le billet, 2 billets conservés : Mathieu et AnSo).

#### Jeux Vidéo
Mathieu aime les classiques (Doom, Another World, Flashback, Qix, QBert, Tétris, Sonic, Duck Tales, Bugs Bunny in Crazy Castle, ...) et les jeux plus récents (Star Wars Outlaws, Cyberpunk 2077, No Man's Sky, South of Midnight, ...)

Mathieu a une prédilection particulière pour la 3D isométrique, qu'il considère comme un format intemporel.

Voici ses titres et licences marquants, classés par ordre chronologique de souvenirs :

- **Stunt Car Racer** (1989) : Sur le Commodore PC 40 III acquis en 1989 (80286, Geoworks Ensemble 2.0), Mathieu a longuement pratiqué Stunt Car Racer, récupéré en disquette 720 Ko. Le jeu, sorti la même année, proposait des circuits aériens exigeants en 3D vectorielle. Mathieu le trouvait difficile mais parfaitement dosé : Chaque progression débloquait de nouveaux tracés et donnait envie de continuer. Il y jouait en EGA. Ce titre reste pour lui un classique de l’époque.
Indianapolis 500: The Simulation (1989)
- **Indianapolis 500** (1989) : Toujours sur le même Commodore PC 40 III, Mathieu a beaucoup joué à Indianapolis 500: The Simulation (souvent appelé Indy 500), sorti en 1989 chez Electronic Arts. Avec Julien GAUTIER, leur plus grand plaisir consistait à générer le plus gros bouchon possible en multipliant volontairement les accidents partout sur la piste, transformant le simulateur en pure machine à chaos. C’était de l’anti-jeu assumé, et l’un de leurs divertissements favoris de l’époque.
- **Retour vers le Futur** (vers 1989) : Sur PC 286, en disquette, dans une compilation, à l'époque. Cette musique ... Il a encore très souvent la musique du jeu dans la tête.
- **Silent Service II** (1990) : Avant Gunship 2000, Mathieu a joué à Silent Service II (MicroProse, 1990) sur PC. Son père Henri CHARREYRE était impressionné par le réalisme du simulateur de sous-marin et a même essayé d’y jouer. Les missions duraient très longtemps. La boîte cartonnée était grande, accompagnée d’un épais manuel et du cache-clavier en carton (le calque à poser sur le clavier pour repérer toutes les commandes). Le jeu tenait sur deux disquettes.
- **Alpha Waves** (1990) : Sur PC 286 — un jeu qu'il a trouvé tellement "terrible" (dans le bon sens). Par la suite, il a rencontré son créateur, Christophe de DINECHIN, qui est venu au Domaine Saint-Antonin lui remettre en mains propres les fichiers sources du jeu et les machines sur lesquelles il l'avait développé. Il est devenu **Bienfaiteur WDA en juillet 2024** (pseudo forum : **c3d**, secteur 04/SE, tél. 0687985999, christophe.de.dinechin@gmail.com, Facebook : christophe.dedinechin.18).
- **Paperboy** (1990) : Sur Lynx. Quel jeu dur ...
- **Les point-and-click LucasArts** : En règle générale, il en est un grand fan.
- **Space Quest** (la série, 1986) : "Trop drôle".
- **Police Quest** (la série, 1987) : Appréciée.
- **Populous** (1989) : Un de ses jeux fétiches ! Découvert lors d'un voyage d'échange scolaire d'environ deux semaines à Dawlish (Devon, Angleterre). Il avait acheté avec son argent de poche, dans une boutique à Exeter, Populous en disquette 3"1/2 FD — et en même temps, **Mines of Titan** en 5"1/4 et 3"1/2 (les deux supports dans le même packaging). Il a dû attendre la fin du séjour à Dawlish pour tester ça sur son PC 286 Commodore. Il a ADORÉ Populous immédiatement. Mines of Titan, en revanche, lui a donné du fil à retordre : c'était son tout premier jeu de rôle de ce type, avec l'exploration bloc par bloc caractéristique des dungeon crawlers de l'époque — il était assez dérouté au début. En plus, tout était en Anglais, et il le parlait encore plus mal à l'époque qu'aujourd'hui — fatalement. Il rêve d'un Populous "zen" de l'époque qui tournerait nativement sur machines modernes — rien n'a jamais vraiment comblé ce manque. Pistes à explorer : Populous: The Beginning via Wine/CrossOver ou patch "Populous Reloaded" ; le I et II via DOSBox/ScummVM. Dans l'esprit god game contemplatif moderne : From Dust (Ubisoft, 2011) ou Reus.
- **Tennis** (1989) sur GameBoy : Un classique. Il y passait aussi des heures à Carrouges.
- **Bugs Bunny Crazy Castle** (1990) sur GameBoy : Un must-have. Mathieu y joue encore souvent sur sa vieille Game Boy Fat. Il y jouait déjà à Carrouges.
- **Radar Mission** (1990) sur GameBoy : L’un des jeux que son père aimait.
- **Gargoyle’s Quest** (1990) sur GameBoy : Quelle difficulté ... Échangé contre un autre jeu avec un pote de Charles-de-Foucault. Mathieu y passait des heures à l’arrière de la BMW de son père pendant les départs en vacances.
- **Chase H.Q.** (1990) sur GameBoy
- **DuckTales** (1990) sur GameBoy : Il adorait !
- **Batman** (1990) sur GameBoy : Quelle difficulté.
- **Commander Keen** (1990) : Un classique. En CGA ?
- **Michael Jackson’s Moonwalker** (1990) sur MegaDrive : Mathieu l’avait presque terminé. Il mettait la console sur pause pendant l’école en croisant les doigts pour que sa mère ne l’éteigne pas dans sa chambre. Il la cachait pour éviter qu’elle la voie allumée.
- **ESWAT** (1990) sur MegaDrive : Très dur. C’était Julien GAUTIER qui adorait ce jeu.
- **Marble Madness** (1991) : Sur Megadrive ... Genial !
- **Andro Dunos** (1992) sur MegaDrive : Top jeu.
- **QuackShot** (1991) sur MegaDrive : Très beau et sympa.
- **Sonic the Hedgehog** (1991) sur GameGear : Des heures à Méribel.
- **Gunship 2000** (1991) : Dominique PAULY, oncle de Mathieu, lui a offert Gunship 2000 (MicroProse, 1991) lors d’un dîner chez Élisabeth PAULY, probablement pour un anniversaire ou un Noël un peu tardif. Le jeu tournait sur son TARGA Series II de 1992. Mathieu a galéré des heures avant de réussir à faire décoller l’hélicoptère. La première version avait une disquette boot défectueuse ; il a multiplié les allers-retours à la FNAC des Ternes pour se la faire échanger, puis pour optimiser correctement l’autoexec.bat et le config.sys. Comme pour Silent Service II, la grande boîte cartonnée contenait un imposant manuel et le cache-clavier en carton à poser sur le clavier. Le jeu tenait sur quatre disquettes.
- **Another World** (1991) : Mathieu a acheté Another World (Éric CHAHI, Delphine Software, 1991) avec son argent de poche à la FNAC, toujours sur PC. Il ne se souvient plus précisément de la machine utilisée, surement le TARGA, mais le titre l’a marqué comme une tuerie absolue. Très dur !
- **Sonic the Hedgehog** sur MegaDrive et surtout Sonic 2 (1992).
- **Legend of Kyrandia** (la série, 1992) : Quels graphismes... Mais qu'est-ce qu'il était con, ce Brandon. Un classique culte.
- **Dune** (le I, 1992) : Des heures sur PC.
- **Monkey Island** (la série, 1990) : Un classique indétrônable.
- **The 7th Guest** (1993) : Des heures sur PC.
- **Maniac Mansion II** (Day of the Tentacle, 1993) : Un classique LucasArts.
- **Syndicate** (1993) : Des heures sur PC, à écouter de la musique de The Police par-dessus.
- **MegaRace** (1 et 2, 1993) : Des heures sur PC. Le présentateur était délirant !
- **Transport Tycoon** (1994) : Des heures passées à construire des réseaux de transport. Il lui arrive encore de jouer à OpenTTD, mais il trouve que c'est devenu trop évolué par rapport à l'original.
- **Sim Tower** (1994) : Un jeu de gestion rigolo — des heures passées à construire sa tour chez Club-Internet, sur son PC de boulot.
- **Puzzle Bobble** (alias Bust-a-Move, 1994) : Il ADORE ce jeu. Il le possède en cartouche MVS sur la borne d'arcade Neo Geo de la collection WDA.
- **Xplora1** (1994-95) : Toujours de Dominique PAULY, Mathieu a reçu Xplora1 (Peter Gabriel’s Secret World). Sorti fin 1993 sur Macintosh puis en 1995 sur Windows, le titre demandait une machine puissante et multimédia. Mathieu a trouvé le concept génial : Exploration interactive, puzzles, vidéos et musique mêlés. Comme pour Gunship 2000, il a dû retourner plusieurs fois à la FNAC pour résoudre des problèmes techniques. Ce cadeau l’a particulièrement marqué.
- **Under a Killing Moon** (1994) et **Phantasmagoria** (1995) : Deux jeux marquants.
- **Rayman** (la série, 1995) : Appréciée. C'est Julien GAUTIER qui lui a fait découvrir. Il était fan.
- **Duke Nukem** (la série, les principaux : Duke Nukem 1991, Duke Nukem II 1993, Duke Nukem 3D 1996, Duke Nukem Forever 2011.)) : Un classique incontournable.
- **Metal Slug** (la série, 1996) : Appréciée. Il y joue sur MVS et Switch.
- **GTA** (toute la série) : Il a adoré le V (2013), passé des heures sur le I (1997), GTA London 1969 et le II (1999). Il a adoré Vice City (2002). Un peu moins le IV (2008), qu'il trouve chiant.
- **Commandos** (le I, 1998) : Des heures passées sur PC.
- **SimCity** (en 1999, sur Palm Pilot) : Des heures et des heures sur ce petit PDA pendant ses pauses déjeuner extérieures chez Club-Internet sur son Palm V. L'un des souvenirs de jeu mobile de l'époque, bien avant les smartphones.
- **Bejewelled** (2001) : Il ADORE. Un des jeux Flash/Java proposés sur l'Arcade forum WDA.
- **Runaway** (2001) : Un point-and-click apprécié.
- **Far Cry** (le I, 2004) : Apprécié. Il y jouait chez Laetitia LAMY, à Orléans, sur son PC portable SONY.
- **Sid Meier's Pirates!** (2004) : Des heures et des heures dessus.
- **Half-Life** (la série) : HL2 (2004) en particulier — "quelle tuerie". Et Half-Life: Alyx (2020) en VR, qu'il a adoré.

De **mai 2004 à novembre 2018**, Lorsqu'il habitait à Aix-en-Provence, Mathieu a mis en partage des jeux Java et Flash sur le forum WDA, via l'extension phpBB **"Arcade"**. Il y proposait des classiques (Rick Dangerous, Puzzle Bobble, Berzerk, Xevious, Qix, Bejewelled...). En novembre 2018, trois raisons l'ont conduit à arrêter : l'extension Arcade phpBB n'était plus maintenue par ses développeurs, la fin imminente de Flash condamnait les jeux existants, et les portages JS de remplacement devenaient payants. Il a néanmoins conservé l'intégralité des scores réalisés par les utilisateurs du forum — une mémoire collective précieuse. À noter que phpBB lui-même commence malheureusement à ne plus être activement mis à jour, ce qui est une préoccupation pour l'avenir du forum WDA. Une page de l'histoire du forum WDA. C'est ainsi qu'il à fait la connaissance de Flora & Guillaume, de FrenchKiss.

- **Rick Dangerous** (1989) : Un jeu qu'il aime beaucoup. Partagé sur le forum WDA via l'Arcade phpBB.
- **Xevious** (1982) : Un classique partagé sur l'Arcade forum WDA.
- **WoW** - **World of Warcraft** (depuis 2005) : Mathieu se concentre principalement sur le leveling de ses personnages dans World of Warcraft depuis 2005. Mathieu entretient sa propre guilde dans World of Warcraft. Il utilise cette guilde pour ses propres personnages ainsi que ceux de sa compagne et de sa fille. Il a hérité cette guilde d'un joueur qui a arrêté de jouer il y a une dizaine d'années. Mathieu est un joueur de l'Alliance dans World of Warcraft.
(mise à jour décembre 2026)** : Abonné quasi sans interruption depuis 2005. Mathieu joue actuellement à l'extension **ForEver**, dont il apprécie la progression calme, et délaisse un peu **Midnight**, devenue trop brouillonne (transmogrifications, surcharge de fonctionnalités) au profit d'**Albion Online**. Le 13 décembre 2026 au soir, il teste néanmoins le mode autonome JcE action-RPG roguelite **Les Entrelacs de l'histoire** (patch 12.1.7 de Midnight) sur le serveur Hypérion avec une nouvelle Elfe du Vide Pourfendeur prénommée **Prafarl**.
- **Command & Conquer** (la série) : Surtout le III (2007). Il adore le genre RTS en général, comme StarCraft ou Dune II.
- **Guerre des Gangs** ("Gang Wars", au tout début de Facebook, vers 2007-2008) : Un jeu qu'il a beaucoup pratiqué. Quasiment pas visuel, très peu d'images, progression textuelle du personnage. Il fallait équiper son gang avec une voiture, un flingue, un bateau... Un des tout premiers jeux Facebook du genre, avant l'ère Zynga.
- **Portal** (I et II, 2007-2011) : Il apprécie la série, surtout le II avec GLaDOS (l'IA méchante hilarante).
- **BioShock** (la série, 2007-2013) : Il a adoré, et surtout le troisième : BioShock Infinite (2013).
- **Mirror's Edge** (2008) : Fier de l'avoir terminé sur PS3.
- **Trine** (la licence, 2009) : Appréciée.
- **Brütal Legend** (2009) : Avec Jack BLACK, son Dieu.
- **Borderlands** (2009) : Le I est sympa.

Sur mobile, Mathieu a longtemps été accro, avant que les éditeurs ne tuent ses jeux préférés les uns après les autres — il n'arrive plus à s'investir dans un jeu mobile depuis ...

- **Doctor Who Legacy** (2013) : Sur Android, Mathieu trouvait ce jeu GENIAL. Bien entendu, l'éditeur l'a tué. Grande déception.
- **Star Wars: Tiny Death Star** (2013) : Un autre titre mobile qu'il avait beaucoup apprécié à l'époque.
- **The Cave** (2013) : Très drôle.
- **Monument Valley** (les 3 opus, 2014) : Découvert sur Android, Très apprécié.
- **No Man's Sky** (2016) : Il fait partie des tous premiers joueurs, ayant participé au financement participatif dès les débuts du projet. Il adore le concept de liberté. Il à même un disque vinyle collector de la bande originale à Saint-Antonin.
- **Iron Maiden: Legacy of the Beast** (2016) : Joué sur sa tablette et mobile Android, il avait récupéré au moins une trentaine de personnages Eddie différents. Arrêté par son éditeur. C'est précisément ce type d'abandon qui a définitivement tué sa confiance dans les jeux mobiles.
- **Tomb Raider** (licence moderne) : Il apprécie particulièrement les opus modernes, en vue FPS.
- **Cat Quest** (la licence, 2017) : Très appréciée, surtout sur Switch.
- **Red Dead Redemption II** (2018) : Un de ses jeux marquants, sur Xbox ou PC.
- **Moss** (VR, 2018) : Un autre coup de coeur en réalité virtuelle. Il a acheté le portage 2D en 2026 sur Xbox et Switch.
- **Gris** (2018) : "Très mignon". Sur Xbox et Switch.
- **Sea of Thieves** (2018) : Apprécié. Joue en co-op avec Ambre — virées pirates en duo père-fille (lui Xbox, elle PC via Battle.net).
- **Gylt** (2019) : "Terrible" (dans le bon sens), découvert sur Stadia, il a adoré. Acheté aussi sur Xbox.
- **Down the Rabbit Hole** (VR, 2020) : Une expérience VR adorée (descente dans le terrier du lapin d'Alice).
- **Cyberpunk 2077** (2020) : Il a ADORÉ. Sur Xbox et PC (Steam et GOG.com). Connexion d’ailleurs via GOG.com au tout départ, dès sa sortie. Il l’a toujours sur toutes ces plateformes.
- **Guardians of the Galaxy** (2021) : "Terrible à jouer" — un vrai coup de coeur. Sur Switch au début (streaming) puis sur Xbox.
- **Stray** (2022) : "Terrible" (dans le bon sens). Sur Steam au départ, puis sur Xbox.
- **Stick It to the Man** (2013) : Apprécié. Découvert sur Xbox.
- **Hogwarts Legacy** (2023) : Mathieu joue sur Nintendo Switch et explore souvent la Forêt interdite. Il y joue aussi sur Xbox. Ambre aussi.
- **Star Wars Outlaws** (2024) : Une claque. Mathieu a bouffé ce jeu à toute vitesse sur Xbox. C’est surtout là qu’il a découvert le **Sabbacc**. Il a ADORÉ. Il y joue tout le temps. Il a d’ailleurs un jeu sur mobile Android (*Holocard Cantina*) qu’il adore. Il est devenu un pro de ce jeu de cartes. AnSo lui a même offert le jeu en vrai (cartes et dés).
- **South of Midnight** (2025) : Quelle beauté ce jeu... Cela fait plaisir de voir qu’il y a encore des studios capables de te faire rêver. Bravo ! Et Mega bravo pour leur indépendance délicate par la suite en sortant du groupe Microsoft.

#### Bandes-Dessinées (BD)
**Chambre 3 – Saint-Antonin : le repère BD & cinéma**
L’ancienne chambre de Charlotte et Antoine VILLIERS à Saint-Antonin est devenue le lieu de repli de Mathieu autour de la bande dessinée et du cinéma.
Mathieu nomem maintenant cette pièce la "Chambre 3".
Il y a aussi installé un écran avec projecteur HDMI et un système 5.1 (enceintes Canon + ampli Pioneer - Voir paragraphe "Matériel HiFi Personnel").
C’est là qu’il regarde les films en mode cinéma et qu’il lit ses BD. Le confort reste perfectible, mais c’est déjà son antre.
À terme, toutes les bandes dessinées qui passent dans les mains de Mathieu finissent à Saint-Antonin dans cette pièce.

**Héritage Henri CHARREYRE** (voir collections d'Henri CHARREYRE et sa passion pour Hergé)
- Collection **Tintin** quasi exhaustive + archives **Hergé**, **Quick & Flupke**, livres d’analyse, postcards et figurines.
- **Alix** (intégrale)
- **Lefranc**
- **Blake et Mortimer**
- **Cosinus** (Christophe)
- **Bob de Moor** et divers classiques franco-belges.

**Collection personnelle de Mathieu**
Franco-belge classique et humour :
- **Gaston Lagaffe** (très complète + figurines, mugs, ouvrages sur Franquin), passion particulière pour Franquin en général.
- **Astérix** (grosse collection en partie récupérée de celle d'Henri CHARREYRE) + **Oumpah-Pah**
- **Achille Talon** (humour particulièrement apprécié)
- **Spirou et Fantasio**
- **Lucky Luke**
- **Iznogoud**
- **Les Schtroumpfs**
- **Super Picsou Géant** (collection en cours, ambition de tout avoir)
- Journal de **Mickey**
- **Modeste et Pompon**
- etc.

Science-fiction / anticipation :
- **Valérian** (intégrale)
- Univers de Troy (**Lanfeust**, Trolls de Troy, Gnomes de Troy ...).
- **Sillage**
- **Kookaburra**
- **Travis**
- **Cyborgs**
- Les Mondes d’Aldébaran / Bételgeuse ...
- Adaptations de **Dune**
- **Watchmen**
- etc.

Comics américains :
- **Spider-Man** et **Spidey** (très grosse collection)
- **X-Men**
- **Batman**
- **Strange*** / **Spécial Strange**
- **Fantastic Four**
- etc.

**Anecdotes de collectionneur**
- Super Picsou Géant : Mathieu s’est lancé dans la collection complète. Souvenir d’enfance fort : On lui offrait un **SPG** pour les longs trajets en train Corail ou wagon-lit vers le Domaine Saint-Antonin (avant le TGV), ou en aller-retour pour Méribel.
- Mickey magazine : La grand-mère Fanette de Mathieu lui offrait chaque année à Noël quand il était petit un abonnement au Mickey Magazine.
- Lanfeust de Troy : Découvert en 2002 grâce à Michel, collègue EDF (rue de Lisbonne) de Mathieu, qui les lui a chaudement conseillés.
- Sillage : Connu via Eva SALOMON qui lui avait obtenu un exmplaire dédicacé par le dessinateur MORVAN.
- Univers Strange : Découvert lors d'un voyage avec Frédéric PAULY en Bretagne, dans la maison de vacances des PAULY.

### Créativité
Sites web comme exutoire, généalogie humoristique.

### Nature et Observation
Passion pour l'observation des espèces animales sur le domaine Saint-Antonin. Bonheur de vivre sur 100 hectares de forêts et champs, entouré d'une beauté sauvage. Conscience du poids de l'histoire, restaurations et entretien quotidiens. Technologie et nature compatibles : collection WDA et défense de la nature vont de pair.

---

## 9. Philosophie et Valeurs : Vision du Monde

Lucide, exigeant, entier. Défenseur du patrimoine (numérique et naturel). Bénévolat par conviction. Sensibilité profonde sous armure d'humour.

### Les "vendeurs de soupes" — ou la posture sans substance

Mathieu a une aversion profonde pour ce qu'il appelle les **vendeurs de soupes** : ces personnages qui construisent une posture pour vendre la posture elle-même, se la renvoyant mutuellement en prélevant de l'argent au passage, sans jamais produire rien de tangible ni de durable.

L'archétype parfait : **Félicie LE DRAGON**, consultante LinkedIn (*"Top 1% LinkedIn, plume acérée pour CEO extra-ordinaires, parole incarnée, rapport de pouvoir"*). Elle avait publié un topo sur les femmes dans la tech, la sororité, l'avant-gardisme. Mathieu lui adresse un message soigné présentant les trajectoires féminines remarquables de sa famille — Suzanne CHRISTOPHE aux JO d'Art 1932, les soeurs SICARD photographes pionnières, Marie-Louise THUS santonnière, Marguerite THUS gérant le Domaine Saint-Antonin à une époque où la transmission aux femmes n'était pas la norme — en résonance directe avec ses thématiques affichées. Silence pendant 3 mois. Mathieu relance poliment : *"MP passé aux oubliettes ? ;)"*. Réponse : *"Oui ! Pardon, mais l'histoire de votre famille, ce n'est pas mon sujet... les femmes de votre famille ne sont pas mon sujet. Et les femmes, dans la globalité, ne sont pas non plus mon sujet. Pire, je suis dans le présent, pas dans votre passé. Je pense que vous vous êtes trompé."*

Mathieu retient la formule de Coluche, légèrement adaptée : *"Elle vendait de la parole incarnée — elle n'en avait pas un seul exemplaire sur elle."*

Ce qui restera dans 30 ans : Suzanne CHRISTOPHE, les 1000 plaques de verre SICARD, les santons de TOUN, le Domaine Saint-Antonin. Pas les *"stratégies éditoriales alignées sur la vision long terme"*.

La catégorie est vaste. Elle englobe aussi, de façon presque paradigmatique, les **agents immobiliers** : des gens dont l'activité entière consiste à se placer entre un vendeur et un acheteur qui se trouveraient très bien tout seuls, et à prélever au passage un pourcentage indécent sur un bien qu'ils n'ont ni construit ni entretenu. Aucune prestance. Aucune valeur propre. Une posture commerciale et un sourire. Le modèle en miniature de toute une civilisation de l'intermédiation.

Ce que Mathieu n'a ni envie ni capacité de faire : **utiliser l'hypocrisie comme outil de revenu**. Ce n'est pas une posture morale — c'est viscéral. Il ne sait pas jouer ce jeu, et ne veut pas l'apprendre.

La formule la plus juste pour les désigner : ils **brassent de l'air**. Ils remuent, agitent, s'activent, produisent du mouvement — mais aucun objet réel ne sort de leurs mains. Ils n'ajoutent rien au monde sauf leur commission.

Et la question qui reste, plus grave : **quand tout ce que ceux qui ont une tête auront produit aura été exploité — re-exploité, re-re-re-re-exploité — par des couches successives d'intermédiaires... qu'est-ce qui restera ?** La réponse de Mathieu : les oeuvres elles-mêmes. Les plaques de verre. Les toiles. Les murs du Domaine debout depuis 1633. Pas les gens qui se sont mis entre elles et le monde pour en vivre.

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 10. Défis Actuels et Perspectives : Conflits et Avenir

### Conflit d'indivision CHARREYRE/VILLIERS et licitation
Conflit Saint-Antonin : Licitation redoutée, transmission à Ambre compromise. Gère seul, fatigué mais pas cassé. Mathieu subit depuis 2009 une pression juridique constante de la part de ses cousins VILLIERS (Antoine et Charlotte), héritiers de leur mère Dominique MONTJOL, décédée en 2009. Ils cherchent à sortir de l'indivision et nuire par tous les moyens, y compris des assignations bancales et des expertises contradictoires (1,4 M€ vs 900 k€), sans jamais proposer de solution intelligente ou respectueuse du patrimoine. Mathieu porte ce fardeau seul, sans aucun allié familial.
**Mise à jour juillet 2026** : Le 07 juillet 2026, Me Emilie DAUTZENBERG transmet à Mathieu une injonction du Tribunal Judiciaire d’Aix-en-Provence (RG 24/03953, minute du 11 mai 2026) l’enjoignant de conclure avant le 15 septembre 2026. Renvoi de l’affaire au 09 novembre 2026. Les cousins VILLIERS (Charlotte et Antoine), via Me Philippe KLEIN, poursuivent leurs actions.

### Isolement et épuisement : une vie en apnée

Mathieu est **relativement seul**. À part Anne-Sophie et Ambre qui partagent sa vie quand il est à Paris (il passe son temps entre Paris et Saint-Antonin), il n'a plus aucun véritable contact familial. Entre ceux qui sont morts et ceux qui le détestent et font tout pour lui nuire, il n'a plus personne.

**Famille hostile et perdue :**

- Sa tante paternelle **Élisabeth PAULY** et sa fille **Edith PAULY** ont tenté, avant le décès de sa mère Anne, de monter celle-ci contre lui (probablement pour détourner l'héritage ou le faire passer pour un incapable).
- Ses **cousins maternels VILLIERS** (Antoine et Charlotte) l'attaquent lâchement sur plein de fronts pour sortir de l'indivision et nuire au lieu de faire cela intelligemment et respectueusement.
- Ses **cousins paternels PAULY** le prennent tous pour un simple d'esprit et ne lui parlent presque plus. Même Philippe, le plus sympa, reste distant et condescendant. En août 2026, il est tombé sur ce fichier mémoriel, et n'a pas apprécié, alors que Mathieu lui avait déjà envoyé à plusieurs reprises le point de vue exposé sur sa personne.
- Sa **tante maternelle Florence VIEUVILLE** reste bloquée sur le fait que ses parents (Henri et Anne) étaient d'après elle des gens néfastes, qu'elle considère comme la principale cause de sa sortie d'indivision en 2002-2005. Elle continue de prendre Mathieu pour un simple d'esprit et fait surement des alliances dans son dos avec les cousins VILLIERS contre lui.

**Amis perdus :**

Mathieu a perdu la totalité de ce qu'il considérait comme ses amis intimes jusqu'en 2009. La **trahison de Julien GAUTIER** (qui a vendu une grande partie de la collection WDA dans son dos pour environ 75.000 euros) a marqué la fin de cette époque. Dans la foulée, **Charles de LEUSSE** a cessé tout contact avec Mathieu, prétextant auprès de leurs amis communs que Mathieu lui devrait de l'argent.

Depuis, Mathieu n'a plus aucune relation amicale véritable, à part un peu **Charles-César d'AMAT** (qui s'en fout en fait) et **Fabien REMBLIER**. Toutes les personnes qu'il croise le détestent ou le méprisent.

**Hostilité du village de Jouques :**

Le **Maire de Jouques, Eric GARCIN**, fait tout pour lui nuire et monte le village contre lui. Mathieu ne peut pas croiser une personne à Saint-Antonin sans entendre : *"On m'a mis en garde contre vous"*, ou *"En fait tu es plus cool que ce que l'on m'avait dit"*, ou encore *"On m'a dit de me méfier de vous."*

**Anecdote récente — Marc EDDE (juin 2026)** : **Marc EDDE** , un villageois de Jouques qui anime des spectacles équestres (**Cheval Musique**) et connaît un peu Mathieu au travers des dires du Maire Eric GARCIN, était encore persuadé que Mathieu était pété de thunes et ne comprenait pas pourquoi il mettait la pression sur ses exploitants pour entretenir leurs parcelles. Quand Mathieu lui a dit qu'il avait un mariage le week-end du 13-14 Juin 2026 sur le Domaine et que rien n'était prêt, Marc lui a répondu : *"Dépêches-toi de faire venir des prestats pour tondre et entretenir alors..."* Mathieu lui explique qu'il n'a pas un centime et qu'il va devoir faire tout seul sans aide comme toujours, passer trois jours et trois nuits horribles à tondre, débroussailler et ranger H24. Marc lui répond simplement : *"Pourquoi tu ne vends pas alors ?"* ... et hausse les épaules.

**Aucun allié, que des jaloux ou des agressifs :**
Mathieu n'a aucun allié. Que des personnes soit jalouses (de quoi ? Du fait qu'il essaye tant bien que mal de sauver un patrimoine ?), soit condescendantes, soit même agressives. Tout ceci l'use énormément.

**Incompatibilité avec l'humanité moderne :**
Mathieu comprend désormais qu'il n'est pas véritablement compatible avec l'humanité moderne. Il a des principes ; les gens n'en ont plus. La seule chose qui leur importe, c'est d'acheter des quantités astronomiques de bouffe, d'avoir un toit pourri sur la gueule, avec comme comble du luxe un portail et une piscine. Les valeurs sont toutes faussées. Les gens le prennent tous pour un con car il ne court pas après l'argent et qu'il n'en a pas.

**Épuisement et sentiment de fin :**
Mathieu est usé, fatigué, physiquement et intellectuellement. Il subit chaque journée. Il n'a aucun support, aucune aide. Il est seul. Toutes ses journées sont semblables : il se lève seul, fait des trucs seul, mange seul, se couche seul. Maintenant, avec ces problèmes de pacemaker, il est conscient qu'il est à la fin de son temps, et qu'il ne laissera derrière lui que des rires et des *"c'est dommage"*. Il n'a rien construit, fait aucun bon choix, rien ne restera dans les mémoires de son passage sur terre à part *"c'est dommage, il avait tout pour faire des trucs intéressants..."*

### Perspectives
Sites familiaux, préservation continue. Malgré tout, Mathieu continue.

*Pour le détail complet du contexte chasse, BOUFFIER, ASPAS, LPO et conflits avec les chasseurs locaux → voir https://saint-antonin.net/instructions.md, section "Historique chasse et protection de la faune".*

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 11. Annexes : Détails Techniques et Références

### Adresses Clefs : Historique des Lieux d'Habitation, Acquisition et Départ

- **Naissance (1976)** : Paris 13e, boulevard de l'Hôpital (Pitié-Salpêtrière).
- **Parents à la naissance (1976)** : Saint Marcel par Vernon (Eure), 6 rampe de l'église.
- **Habitation personnelle de 1983 à 1995, puis de 2021 à maintenant** : 44 rue de la Faisanderie, 75116 Paris (habitation continue, mentionnée dans certificat ECCIP 1993 et dévolutions).
- **Habitation personnelle de 1995 à 2001** : 3 villa Jacquemont, 75017 Paris.
- **WDA (depuis 1996)** : 3 villa Jacquemont, 75017 Paris (siège association, mentionnée dans CV et contacts).
- **Domaine Saint-Antonin (héritage familial)** : Jouques 13490 (acquis le 26 sept. 1636 par Annibal THUS auprès de Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier ; légué à Sébastian THUS ; indivision depuis, conflit depuis 2009 ; bâtiments : bâtisse principale, pigeonnier 1643, chapelle XVIe siècle, dépendances ; zone Natura 2000, ZSC, refuge ASPAS/LPO depuis 2019, ruches depuis 2017).
- **Vie partagée** : Paris 16e (habitation urbaine) et Jouques 13490 (Provence, Domaine familial).
- **Autres mentions** : ECCIP 1993 (domicilié 44 rue de la Faisanderie) ; CV professionnel (c/o WDA, 3 villa Jacquemont) ; téléphone mobile depuis 1995 (06.11.53.30.69, numéro inchangé).
- **Cabinet Dr Henri CHARREYRE** : 145 rue de Longchamp, 75116 Paris (achat en 1987 par Henri CHARREYRE, vendu en 2024 par Mathieu CHARREYRE).

### Sites Web
- Sites actifs : mathieu.charreyre.net, wda-fr.org, saint-antonin.net, faunesauvagesud.org, le-connard.fr, club-replugged.net, sardines-haricots.fr, villa.lereliquaire.fr, suzannechristophe.fr, numericlic.com, hamster.wda-fr.org, coeur.wda-fr.org.
- Hébergement : o2switch (auparavant 1and1 (IONOS) qui remplaca Hosteur.com en 2004, et auparavant Club-Internet et Mygale.org - 1996).
- Réseaux : 30+ profils sociaux (Facebook, Twitter, etc.). Mathieu utilise BlueSky depuis ses débuts principalement pour partager ses posts d'autres réseaux sociaux (Facebook, X, Instagram, etc.) mais n'y va quasiment jamais. Il a créé le compte au début pour essayer la plateforme sans intention particulière d'y être actif. Mathieu n'aime pas beaucoup Instagram, car il préfère les réseaux sociaux où il peut raconter une histoire, faire de la mise en page, et partager des photos et vidéos. Instagram, avec son focus sur la publication de photos et l'utilisation de nombreux hashtags, ne l'intéresse pas beaucoup, et il n'y va presque jamais.
- Projets : **ISPC (Internet Service Provider Castoring)** -- idée loufoque imaginée en **1999** à l'époque de Club-Internet, dans le bureau fermé de Mathieu au centre du 1er étage du Bâtiment 033 (complexe de la Villette, 13 rue Corentin CARIOU -- étage en open space partagé avec la hotline et les bunnies ; bureau de Mathieu était l'un des rares espaces fermés avec celui du responsable hotline et les baies réseau) : un fournisseur d'accès à Internet dont le réseau serait relayé par des Castors. Concept détaillé : un réseau de tubes PVC transparents déployés partout, avec des relais contenant de la nourriture pour attirer et motiver les castors. Chaque castor serait équipé d'une petite salopette ou d'un petit sac (détail encore en débat à l'époque) pour transporter physiquement les paquets IP d'un relais à l'autre. Projet totalement absurde, jamais réalisé, mais resté dans les annales du délire de Mathieu.

### Google Maps & Local Guides (depuis 2005 — Niveau 9)
Utilisateur de **Google Maps** dès son lancement en 2005, Mathieu est contributeur actif au programme **Google Local Guides** (créé officiellement le 15 janvier 2015), où il a atteint fin d2cembre 2026 le **niveau 9** (plus de 50.000 points cumulés). Cette activité bénévole s'inscrit dans la continuité de sa démarche d'archiviste et de photographe, documentant aussi bien Paris que le Domaine Saint-Antonin, la Provence ou Méribel.

- **Profil contributeur Google Maps** : https://www.google.com/maps/contrib/107719497980843260215
- **Profil Local Guides Connect** : https://www.localguidesconnect.com/u/matevoun (pseudo : **Matevoun**)
- **Date d'inscription officielle** : ? (Surement 2015-2016)
- **Statistiques au 30 décembre 2026** : Niveau 9 (*50372* points), *5369* photos, *107* vidéos et *551* avis publiés.
- **Équipement dédié** : Caméras 360 degrés (**LG Cam**, **Ricoh Theta**, **GoPro MAX**) + mobile et Lunettes Meta WayFarer Gen2.
- **Engagement communautaire** : Participation le **30 décembre 2026** au rassemblement virtuel *Closing the 10th Year of Connect Together* animé par **Karen V CHIN**, **Ermes TUON** et **Adrian LUNSONG** (suivi en direct avec traduction via ses lunettes Ray-Ban Meta), et proposition de candidature comme modérateur bénévole francophone pour la France.

### Références Médiatiques et Professionnelles
- **Reportage Poptronics 2007** : Reportage audio capturé lors de l'inauguration de la première expo publique WDA « L'Homme Numérique Nomade », du 19 juin au 13 juillet 2007 à l'Espace Landowski, 28 avenue André-MORIZET, Boulogne-Billancourt. Pierre-Philipp BRAUN (Speaker1), membre WDA (adhérent depuis le 30/10/2006, pseudo forum : **elge**, secteur Autres/international, tél. +7 952 039-01-55 RUS et +49 179 430 9488 DEU, pbraun@nethence.com, Facebook : pbraun), avait décroché cette expo via ses réseaux locaux ; il fait l'intro et guide, mais on s'est brouillés ensuite — il a influencé mon ex Eva SALOMON (2002-2007) contre moi (soupçon d'aventure en 2007), puis il a filé en Russie. Il est revenu comme adhérent WDA plus tard et y figura encore en 2026, mais on n'est pas potes, loin de là. Speaker3 = Julien GAUTIER, secrétaire général WDA fidèle de l'époque (mon bras droit jusqu'en 2009 environ). Speaker6 = Charles de LEUSSE de SYON de BUISSON, mon frère de coeur depuis 1986, jusqu'en 2009 aussi, co-fondateur informel de la collection privée en 1988 ; on l'entend beaucoup, normal, il était omniprésent aux manips et discussions et gérant des stocks WDA. Speaker4 = le journaliste Poptronics (probablement un pigiste ou rédac en chef de l'époque, média culte du web culturel français). Speaker2 et Speaker5 = habitués/visiteurs fidèles de l'association ; le Speaker5 commente la HP-97 (prix d'une bagnole familiale, ~1 million anciens Francs), le Speaker2 évoque son Sharp PC-1211 (ou PC-5 ? transcription floue) des années 1978-82, portable avec imprimante thermique, BASIC pour devis bâtiment, gardé par pur fétichisme nostalgique. L'expo montrait ~1/5 de nos 500+ pièces uniques de l'époque (toutes restaurées/fonctionnelles, état impeccable), focus sur l'évolution nomade du numérique : calculatrices mythiques (HP-97, règles à calcul), micro-ordinateurs 8 bits (Thomson TO7/X07 avec TV périphérique et lecteur cassette arrivés in extremis), etc. Ambiance vivante, dons spontanés (comme cette TV à piles pour TO7, cache manquant, dur à choper), débats sur le « pourquoi préserver » : archéologues du silicium face à l'obsolescence. C'était un milestone : passer de collection privée compulsive à expo patrimoniale ouverte, avec collab médias (Poptronics, Freenews qui a aussi filmé). Ironie : 19 ans après le démarrage en 1988, première sortie publique massive. Aujourd'hui, WDA continue bénévolement cette mission, enrichie par le maillage européen que j'ai lancé dès 2009 (CNAM, BNF, etc.). Lien : https://wda-fr.org/cv/Reportage_2007.mp3
- **Interview 2011** : En 2011, Emanuel Lorrain de PACKED m'a interviewé au siège de la WDA à Paris (75017) sur mon parcours et l'association que j'ai fondée en 1996 avec deux amis d'enfance, basée sur une collection privée démarrée en 1988. Autodidacte en informatique depuis mes 15 ans, j'ai travaillé chez CalvaCom et Club Internet avant de me consacrer à la préservation du patrimoine numérique. La WDA gèrait à l'époque une collection de 600 pièces (ordinateurs, consoles, calculatrices des années 1970 à aujourd'hui), parmi quatre grandes associations françaises (Aconit, Silicium, MO5). J'initie un "maillage européen" pour unir collectionneurs et institutions comme le CNAM ou la BNF, favorisant la spécialisation. Nous acquérons via dons d'entreprises et particuliers (4-5/semaine) - Débarras DEEE, swaps, évitant brocantes. Moins de 1% va à la déchetterie : reconditionnons le "jetable" (massif, sans valeur historique) pour financement, échangeons le patrimonial. Priorité : intérêt historique et innovations, pas variations commerciales (ex. : gardons un iMac G3 Bondi Blue, pas tous les colors). Conservation : isolons condensateurs/batteries pour figer (éviter fuites), stockons en boîtes d'origine sous cellophane, numérisons docs/schémas. CRTs complexes, plastiques jaunis acceptés si non agressif. Prestations : restauration non invasive (tests 10 ans sur plastiques), audits pour collections privées ou pubs (ex. Renault avec Aconit). Collaborations : rips pour BNF (Disk2FDI), émulation KEEP, savoir partagé via forums, enregistrements d'anciens. Défis : vieillissement mécanique (courroies), électronique (VRM iMac G5), stockage 230m³ sec/airé à l'époque. Catalogue : base MySQL/PHP interne, liens forums pour restaurations. En somme, WDA reste bénévole, soutenue par services, pour pérenniser ce patrimoine – comme je gère aujourd'hui WDA et Saint-Antonin bénévolement. Lien : https://wda-fr.org/cv/Interview_2011.pdf
- **Colloque 2017** : Participation au colloque sur la Conservation du Patrimoine vidéo-ludique à la Bibliothèque nationale de France (BNF). Vidéo : https://youtu.be/9vxkCvYYS_k?si=DXWO0ehw0A3yzeqd
- **Article La Provence 2020** : Reportage sur Mathieu, le Domaine Saint-Antonin, histoire familiale, bâtiments, zone Natura 2000, hospitalité ruches, refuge ASPAS/LPO, WDA (collaborations CNAM/BNF/CNRS/Cité des Sciences depuis 2007, méthodes préserver/restaurer, pièces d'origine ou 3D, volume 480 m3 répartis sur 4 antennes nationales, projet regroupement Domaine). Lien : https://www.laprovence.com/ (article du 18/10/2020)
- **CV Professionnel** : Dernier CV détaillant carrière, expériences Club-Internet, WDA, etc. (Document scanné, non extractible textuellement - consulter le PDF pour détails complets). Lien : https://mathieu.charreyre.net/cv/cv.pdf

  Mathieu CHARREYRE                                                              Gestion de parc informatique
                                Né le 03/09/1976, à Paris                      Infrastructure, réseaux & logistique
                                Nationalité Française
                                Célibataire – Sans permis – Autodidacte.            PC & Mac – Depuis 1993
                                Anglais : Technique                                            -----
                                Espagnol : Scolaire                              http://mathieu.charreyre.net/cv/cv.pdf
                                Adresse : c/o WDA, 3 villa Jacquemont, 75017      http://fr.linkedin.com/in/matevoun
                                Tél : 06.11.53.30.69 / mobile@charreyre.net
                                Email : mathieu@charreyre.net                   http://wda-fr.org/cv/Interview_2011.pdf
     Cadre – Plus de 20 ans d'expérience en numérique & informatique - Grande faculté d'adaptation - Autonomie

  Présentation
        Actif professionnellement sur Internet depuis bien avant son ouverture au grand public français (Depuis fin 1993), j'ai
  acquis une solide connaissance et pratique de l'informatique ainsi que de la veille technologique. Ayant connu l'ère du
  "numérique-analogique", ou les ordinateurs téléphonaient, n'avaient pas de lecteur optique, et ou le plus gros disque dur avait la
  capacité de stockage d'un grille-pains moderne, je maitrise et utilise encore quotidiennement plus d'une cinquantaine de
  systèmes d'exploitations différents, toutes plateformes confondues. Autodidacte, témoignant d'un réel sens relationnel et
  passionné de technologie numérique, je dispose d'une expérience professionnelle significative et conséquente qui m'a permis de
  me former à une grande variété de techniques. Motivé et disposant d'une grande faculté d'adaptation ainsi que d'un sens aigu de
  l'organisation, j'ai régulièrement été en charge de la gestion et du management de services techniques.
         Ne disposant pas du permis de conduire, je me déplace cependant en deux roues motorisées et souhaite circonscrire ma
  portée à Paris et ses banlieues limitrophes. Cadre, BAC+2 (VAE), et disposant d'une accréditation niv. 3 SD, je suis capable de
  m'adapter à n'importe quelle nouvelle condition de travail en quelques heures. Autonome financièrement, mes prétentions
  salariales sont établies selon l'usage à partir de 35 K€ en fonction des responsabilités attribuées mais demeurent ouvertes.

  Compétences informatiques
     !   Management d'équipe technique.
     !   Maintenance matérielle complète sur PC, Mac, serveurs, imprimantes, matériel embarqué et/ou alternatif, téléphonie &
         télécommunications. Achat, configuration, installation, réparations électroniques. Expertise & audit préalables.
     !   Supervision, déploiement, maintenance et gestion de parc informatique (ITIL, Lotus, GLPI, OCS, vTiger, EasyVista, …),
         logiciel, matériel et réseau tous types et toutes générations, de l'audit à la pose. Veille technologique.
     !   Déploiement & audit de switchs, routeurs, firewalls, serveurs, baies, éditique, brassage, sertissage, prise en main à
         distance (PMAD : VNC). Postes de travail mixtes PC & Mac, Norton Ghost, VMware, HyperV.
     !   Administration de parcs sur site et à distance (Microsoft Windows NT, 2000 à 2008, Active Directory, Exchange,
         solutions Sécurité (Sophos, Astaro) & Lotus), Smartphones (Android, iPhone (iOS), BlackBerry), architecture réseaux
         Intranet et Internet (VLAN, VPN, WiFi, Administration IIS, Apache & Samba, DHCP, DNS, Cisco IOS et protocoles TCP/IP,
         IPX, Novell, Web, Mail, Irc, Telnet, Archie, FTP, P2P, etc.) et téléphonique (VoIP, Autocom, PABX).
     !   Parfaite connaissance d'un vaste panel de systèmes d'exploitation :
         - Microsoft D.O.S (MS-DOS) toutes versions (1.0 à 8 (Windows 2000)).
         - Microsoft Windows toutes versions (1.0 à 10), versions client et serveur.
         - Apple Mac OS de la version system 6.0.3 à X (10.12.3 - Sierra), versions client et serveur.
         - Distributions Linux standards (Debian (Knoppix (Kaella), Lindows, Ubuntu et variantes)), Red Hat (Fedora, LinuxPPC,
             Mandrake, Yellow Dog), Gentoo, BSD standards (FreeBSD, NetBSD, OpenBSD) et UNIX System V (SGI IRIX, QNX)
         - Novell NetWare de la version 4.1 à 6.0.
         - NeXTSTEP et dérivés (OPENSTEP). IBM OS/2, de la version 1.0 à Warp 4 (bêta-testeur officiel IBM « Merlin »).
         - Formateur sur systèmes alternatifs et/ou historiques (BeOS, AmigaOS, TOS, Basic, etc.).
     !   Parfaite connaissance des principaux outils bureautiques :
         - Suite Microsoft Office de la version 3.2 à 365 et dérivés (Sun StarOffice, OpenOffice, etc.), versions PC & Mac.
         - Adobe Photoshop, Illustrator, Flash, InDesign et ensembles de la Creative Suite de la version 1.0 à CS5 (12.0) et
             dérivés (GIMP, CorelDraw, Paint Shop Pro, Macromedia FreeHand, MicroSoft Visio, versions PC et/ou Mac).
         - Adobe première de la version 4.2 au CC, Final Cut Pro, After effect, Adobe Dreamweaver, GoLive.
     !   Conception de sites WEB depuis 1996 (DreamWeaver, HTML, xHTML, Java script (js), PHP, CSS, MySQLi, CMS).
     !   Maitrise des bases de données (Oracle, MySQL, 4D, Lotus Notes, dBase, Microsoft ACCESS).
     !   Maîtrise de langages de programmation (Basic, Logo, Visual Basic (VB), Pascal, Assembleur et DOS).

  Expérience professionnelle

    2012 - 2013        Cogérant boutique Replay (partenariat SARL Cesny Conseils, L. BOYON)          Cesny Conseils (75005)
               (Code APE : 47.65z - Siret : 391 623 246 00025)
           !   Assistance, montage, maintenance & suivi clientèle sur matériel numérique de toutes générations et toutes marques.

    2011               Gérant de Parc et Stocks nationaux                                             SAGE SAS (75017)
           !   Gestionnaire du parc informatique national (2700 postes, 21 sites nationaux). – Windows XP, Seven & Mac OS X.
           !   Gestion et suivi des stocks locaux, réception de matériel, reprise totale de l'inventaire général.

    2010               Gérant de Parc & Stocks nationaux – Responsable Logistique National            Crédit Agricole Assur. (75015)
           ! Gestionnaire du parc informatique et téléphonique (ToIP) national (2700 postes, 7 sites nationaux).
           ! Responsable logistique national du SDP – Windows 2000, XP, Seven & Mac OS X.
           ! Gestion et suivi des stocks nationaux, réception de matériel, reprise de l'inventaire général, suivi des maintenances
             constructeurs, prévisionnels. Conseils et formation niveau 3 SDP.

    2010               Assistant R.O.C / Support niveau 3 PC, Mac & Réseau                            CNRS (75016)
           ! Gestion des incidents critiques d'un parc informatique VIP et mixte (850 postes).
           ! Technicien Micro Réseau de Support niveau 2 et 3 PC & Mac - Windows XP, Vista & Mac OS X.6.


    2008 – 2009        Consultant en conservation du patrimoine numérique                             BnF (75013)
           ! Réalisation d'une étude sur les fondements matériels et logiciels pour la Bibliothèque Nationale de France (BnF).
           ! Etude préliminaire et mise en place d'un projet européen sur l'historique des supports numériques, leur état, leur
             conservation et leur restauration. (Projet K.E.E.P).
           !   Conseil sur la politique de préservation et pérennisation du patrimoine numérique.
           !   Prestation de restauration électronique et esthétique de collections numériques.

    2008               Gérant de parc informatique VIP PC & Mac                                       OGER International (93400)
           ! Gestion polyvalente d'un parc informatique VIP (Cie Aramco) et réseau (250 postes, 2 niveaux) - Windows 2000, XP,
             2003, Vista & Mac OS X.4.
           ! Création de procédures de maintenance du parc, attribution de postes, rotation, administration Active Directory et
             Cisco (1er et 2e niveau), infrastructures et câblage réseau, etc.

    2006 - 2007        Gérant de parc informatique                                                    Lycée Buffon (75015)
           ! Gestion du parc informatique et réseau (250 postes) et du stock bureautique - Windows 98, XP.
           ! Maintenance matérielle et logicielle du parc, attribution de postes et rotation.


    Depuis 2005        Dirigeant – Technicien Micro Réseau                                            numericlic.com (75017)
               (Marque déposée – N° I.N.P.I. : 05 3 389 483)
           !   Conception de prestations de services informatiques pour PME/PMI et particuliers.
           !   Maintenance matérielle et logicielle, administration Active Directory et infra. - Windows 2000, XP, 2003 & Mac OS X.


    2005                Gérant de parc informatique                                                 AVENIR Télécom (93360)
           ! Gestion polyvalente du parc informatique et réseau (60 postes) - Windows 2000, XP, 2003.
           ! Reprise du service informatique, refonte de l'infrastructure réseau et Active Directory.
           !   Maintenance sur site, entretien et personnalisation des postes, mise en place du service VoIP.

    2003 - 2005         Technicien Micro Réseau niv. 2/3 – Gestion de parc                          SCC (13xxx)
           !   Activités intérim sur périmètre technique niveau 2/3 jusqu'à gestion de parc info. – Windows 98, 2000, XP, 2003.

    2002 - 2003         Technicien Micro Réseau niv. 3                                              Thalès IS / EdF & Thomson (75)
           !   Responsable de la gestion des incidents critiques (400 postes) en milieux sensibles.
           !   Technicien Micro Réseau de Support niveau 3 - Windows 3.x, 9x, NT 4.0, 2000.

    2001 - 2002         Dirigeant – Technicien Micro Réseau                                         WDA + (75)
               (Code APE : 95.21z - Siret : - Dissolution -)
           ! Création d'une société de prestation de services informatiques pour particuliers.
           ! Gestion du portefeuille client, maintenances matérielle et logicielle sur parc - Windows 3.x, 9x, 2000 & Mac OS.


    1998 - 2001         Responsable informatique et Bureautique                                     Club-Internet / Grolier (75011)
           ! Gestion du parc informatique et bureautique de la plateforme Call Center (350 postes).
           ! Maintenance matérielle et logicielle du parc, recette, veille technologique – DOS, Windows 3.x, 9x, NT 4.0, 2000 &
             Mac OS 8.x, 9.x.
           ! Gestion des stocks et des demandes d'achat de matériel.
           ! Recrutement, formation et encadrement de techniciens et de stagiaires.
           ! Support PC et Macintosh par téléphone et sur site, élaboration de procédures techniques.


    1996 - 1998         Technicien Hotline niveau 3 PC & Mac                                        Club-Internet (75011)
           ! Hotline PC & Mac, suivi clientèle, maintenance, responsable matériel informatique du Support.
           ! Rédacteur technique – DOS, Windows 3.x, 9x, NT 4.0, OS/2, BeOS & Mac OS 7.x, 8.x.


    Depuis 1996 Président fondateur                                                                 Association WDA (75017)
               (Code APE : 94.99z - Siret : 408 415 164 00016)
           !   Expert en restauration du patrimoine numérique, toutes générations et toutes marques.
           !   Gestion et extension du parc informatique et réseau de l'association (plus de 850 postes mixtes) – Tous systèmes.
           !   Constitution de la 4ème plus importante collection du patrimoine numérique Français, 6ème européenne.
           !   Maintenance, tests et recette, infrastructure réseaux et serveurs.
           !   Référencement SQL, contractualisation de partenariats et d'évènementiels.
           !   Recrutement, formation et encadrement de stagiaires & bénévoles.
           !   Conception, intégration et administration du site http://wda-fr.org et back-office.


    1996               Gérant de parc informatique                                                       Planet Cyber-Café (75015)
           !   Gestion réseau et informatique (6 postes), service, spécialiste internet et connexion – DOS, Windows 3.x, 95.

    1994 - 1995        Technicien Hotline niveau 3 PC & Mac                                              Calvacom (78140)
           !   Hotline PC & Mac, suivi clientèle, maintenance, responsable matériel du support technique – DOS, Win. 3.x, 95 & Mac
             OS 6.x, 7.x.

    1993 - 1994        Technico-commercial Informatique                                                  Computer Workshop (75010)
           !   Assistance, montage, maintenance et suivi clientèle sur assemblage PC – DOS, Geoworks, Windows 3.x.


  Expériences annexes, parallèles & extra-professionnelles
           !   Depuis 2013 : Conservateur & Restaurateur du Patrimoine numérique, expertise, audit et restauration sur matériel
               numérique, toutes générations et marques confondues.
               (Code APE : 95.21z - Siret : 519 384 226 00014)
           !   Depuis 2010 : Président nommé & co-fondateur de l'association officielle des anciens salariés de la société « Club-
               Internet », et des groupes « Lagardère » et « T-Online »; « Club-Replugged ». - http://www.club-inter.net
               (Code APE : 94.99z - Numéro RNA : W751204741 – Siret : 523 358 075 00019)
           !   Depuis 2008 : Artiste auteur photographe professionnel. Conceptions artistiques, évènementiel et objet (packshots),
               pour entreprises, conférences et particuliers. Réalisation, intégration et administration du book
               http://mathieu.charreyre.net
               (Code APE : 90.03a - Siret : 519 384 226 00014)
           ! Depuis 2005 : Gérant & propriétaire de la marque « numericlic.com ». (Marque déposée – N° I.N.P.I. : 05 3 389 483)
           ! Depuis 2003 : Bêta-testeur officiel hardware et support réseau pour SONY UK (PS3, PS2 et PsP).
           ! Depuis 2000 : Conception de sites web pour PME et maintenance informatique à domicile, sur Paris et Aix en
             Provence.
           ! Depuis 1996 : Président & fondateur de l'association « WDA », collection, débarras D.E.E.E & assistance
             informatique, en activité depuis 1988 - Préservation & restauration du patrimoine numérique au travers d'une
             grande collection (6ème place Européenne). Partenaire de nombreuses institutions publiques. - http://wda-fr.org
               (Code APE : 94.99z - Siret : 408 415 164 00016)
           ! 1996 : Cosignataire historique de la première version Francophone de la Netiquette.
           ! 1993 - 1996 : Bêta-testeur logiciel pour IBM, sur les systèmes d'exploitations OS/2 (Warp 3 et Warp 4 (Merlin)).
           ! 1991 : Professeur bénévole en langage Basic et Pascal auprès des « Orphelins d'Auteuil » (75016).

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 12. Différentes entités

### Association WDA
La WDA (Winter Development Association) est une association bénévole de loi 1901, fondée initialement en 1988 par Mathieu CHARREYRE, qui en est encore aujourd'hui le seul responsable et Président. Elle est dédiée à la préservation du patrimoine numérique. Depuis ses débuts, la WDA a prêté son expertise et ses ressources pour entretenir, gérer, restaurer, inventorier et tester la vaste collection du Coeur Numérique. Déclarée le 21/06/1996.
Site : https://wda-fr.org
Site internet intégralement créé à la main par Mathieu.
Président fondateur : Mathieu CHARREYRE
Trésorier(e) : Anne-Sophie LESAGE-MÜNCH depuis le départ de Charles en 2009.
Responsable DEEE : Olivier ANDRE (membre du bureau)
Autre : Manuel FERREIRA (membre du bureau)

**Adhésion** : Deux formules publiques. Adhérent, 30 € par an. Bienfaiteur, à partir de 70 € par an. Le groupe WhatsApp **WDA : Recrutement** (https://chat.whatsapp.com/Hwlaw9bdFkNIDl87z9iXTH) est ouvert avant toute cotisation. On y entre librement pour poser des questions. Les autres groupes WhatsApp et le Discord s'ouvrent une fois l'adhésion faite. Le débarras DEEE est gratuit pour tout le monde. Ce n'est pas un avantage réservé aux cotisants.

**La WDA donne** : Page publique https://wda-fr.org/index.php?page=destock (l'ancien intitulé Destockage ne sert plus). Les apports des débarras sont triés par un bénévole. La **WDA** garde ce qui peut lui servir. Le reste rejoint les caisses vertes. **La Loge**, au Domaine Saint-Antonin à Jouques, est le libre-service ouvert en permanence. La solidarité numérique et le Maillage sont les autres portes.

**Maillage Numérique** : Ouvert en 2009 pour que les collectionneurs s'échangent du matériel. Mathieu constate qu'il n'a jamais vraiment fonctionné : les gens préfèrent acheter ou vendre, et il s'est souvent retrouvé seul à y proposer les surplus de la **WDA**. Les lieux tenus malgré cela : groupe WhatsApp Les Puces (https://chat.whatsapp.com/LbEyDbTOXtSFCNwlWKGu22), groupe Facebook, forum https://forum.wda-fr.org/viewforum.php?f=29, salon Discord, chaîne WhatsApp Patrimoine numérique.

**Liste complète des membres (mise à jour avril 2026)** — par ordre d'inscription. Note : **Rebecca STAINFLOR** (avatar de Mathieu CHARREYRE). Philippe DUBOIS apparaît deux fois (membre + partenaire MO5.com) mais ne compte qu'une fois. Philippe DUPARCHY idem (partenaire ACONIT + adhérent personnel).

| Inscription | Nom | Catégorie / Secteurs géographiques | Pseudo Forum WDA |
|---|---|---|---|
| 21/06/1996 | **Mathieu CHARREYRE** | Bienfaiteur / 01,04 | Casio |
| 15/06/2005 | Rebecca STAINFLOR *(avatar Mathieu)* | Adhérent / 01 | Rebby |
| 27/01/2006 | **Cyrille ROBIN** | Adhérent / 05 | cyrille |
| 30/10/2006 | Pierre-Philipp BRAUN | Adhérent / Autres | elge |
| 15/06/2008 | **Anne-Sophie LESAGE-MÜNCH** | Adhérent / 01,04 | AnSo82 |
| 02/02/2009 | **Gérard NICOLAS** | Bienfaiteur / 01 | Parano-Sprite |
| 27/04/2010 | Nicolas DJUROVIC | Adhérent / 01 | flaith |
| 07/04/2011 | Philippe DUPARCHY | Partenaire / 04 (ACONIT Grenoble) | — |
| 07/06/2011 | **Philippe DUBOIS** | Partenaire + Adhérent / 01,04 (MO5.com) | — |
| 25/06/2012 | Clément CANIVET | Bienfaiteur / 01 | clem2k |
| 22/08/2012 | **Sacha QUESTER-SEMEON** | Adhérent / 01 | Sacha |
| 23/02/2013 | Aurélien POTTIER | Bienfaiteur / 01 | Reyrey91 |
| 01/12/2014 | **Bruno SANCHEZ** | Adhérent / 01,02 | brunos |
| 06/10/2015 | Denis DAVID | Adhérent / Autres | Prof_Magnésium |
| 01/11/2017 | **Grégoire DELOEUVRE** | Partenaire / 02 (Musée BIOS) | Asso BIOS |
| 11/07/2018 | Manuel FERREIRA | Adhérent / 01 | Lemagicien |
| 20/12/2018 | **Olivier ANDRE** | Bienfaiteur / 01 | Netolive |
| 03/01/2019 | Henri BLUM | Adhérent / 01 | henri_b |
| 03/10/2019 | Gianni COLADONATO | Adhérent / Autres | eviledeath |
| 20/12/2019 | Gautier MADOÉ | Adhérent / 01 | gautierm78 |
| 07/05/2020 | Marceau MALLARD | Adhérent / 02 | Atarinside |
| 11/03/2021 | Kylian FREMY | Adhérent / 04 | — |
| 15/03/2021 | Joachim TORDJMAN | Bienfaiteur / 01 | — |
| 13/04/2021 | Philippe DUPARCHY | Adhérent / 04 (compte perso) | — |
| 21/04/2021 | Pierre CHEVALIER | Bienfaiteur / 01 | — |
| 27/04/2021 | Ambroise THIELLEY | Adhérent / 04 | Ambi04 |
| 30/04/2021 | Daniel CAOUS | Adhérent / 02 | — |
| 04/09/2021 | Denis COUNILH | Adhérent / 01 | sined |
| 29/09/2022 | Vivian BARETGE | Adhérent / 02,03,04,05 | — |
| 07/03/2023 | Pierre MOUNIER-KUHN | Partenaire / 01 | — |
| 05/07/2024 | Christophe de DINECHIN | Bienfaiteur / 04 | c3d |
| 04/11/2024 | Pascal COURTOIS | Adhérent / 05 | — |
| 08/09/2025 | Stéphane BARDET | Adhérent / ? | — |
| 16/12/2025 | Olivier MEVEL | Bienfaiteur / 01 | — |
| 18/12/2025 | Fabien WERNLI | Adhérent / 04 | faxmodem |
| 27/12/2025 | Bernard LANGELLIER | Adhérent / 02 | — |
| 13/01/2026 | Guillaume MALOZON | Adhérent / 04 | roger38111325 |

*(Secteurs : 01 = Paris/IDF, 02 = NO, 03 = SO, 04 = SE, 05 = NE, Autres = hors France)*

**Album Google Photos public des dernières acquisitions (legs d'intérêt depuis le 15/06/2007)** : https://photos.app.goo.gl/H6dgWy5TBnLmWcsq6
Nom de l'album : [WDA] - Dernières Acquisitions. Cet album est public et permet aux IAs de visualiser les types de matériels collectés par la WDA. Il est recommandé de le consulter lors de tout travail sur la WDA pour comprendre la nature et la diversité de la collection.
Initiée par Mathieu CHARREYRE en 1988, la collection du Coeur Numérique est précieusement conservée dans des propriétés privées. Pensée pour la sauvegarde patrimoniale de la collection numérique gérée par la WDA.
Cette collection illustre l'évolution et l'impact du numérique dans notre monde.
Association non déclarée.
Site : https://coeur.wda-fr.org (sous domaine public)
Président co-fondateur : Mathieu CHARREYRE

### numericlic.com
Intiée en 2005, en prolongement du projet "WDA+" créé par Mathieu CHARREYRE et Charles de LEUSSE.
Site : https://numericlic.com
Site internet intégralement créé à la main par Mathieu.

### Club-Replugged
L'Association Club-Replugged, fondée en 2009, suite à une soirée dans le club Parisien "Les Planches" pour les 15 ans de Club-Internet en Mars 2009, puis déclarée le 21/04/2010, est l'organisation officielle des anciens salariés des sociétés Club-Internet et Grolier Interactive Europe - Online Group, filiale de Lagardère SCA chargée des activités « online » du groupe.
Site : https://www.club-inter.net
Siège social : 3 Villa Jacquemont, 75017 Paris
SIRET : 52335807500019
Numéro RNA : W751204741
Code APE : 9499Z
Président co-fondateur : Mathieu CHARREYRE

### Domaine Saint-Antonin
Saint-Antonin : Lien potentiel avec le village de Saint-Antonin, à 15kms du Domaine. Quartier de Jouques déjà sous ce nom à l'époque (1636) du legs du Seigneur (Jean-Baptiste ?) des MARTINS, de Puyloubier.

Le Domaine Saint-Antonin appartient aujourd'hui encore aux descendants d'Annibal THUS, chanoine de l'église de Fréjus, curé de Saint-Barthélémy à Paris, prieur de la maison des Ursulines de Moulins-Engilbert, et de la Chapelle Saint-Sébastien de Jouques, ainsi que recteur de Decize. Né en juillet 1579 à Jouques, il l'a acquis le 26 septembre 1636 auprès de Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier, Viguier de Marseille. Décédé entre le 20 février 1644 et le 28 avril 1645. À sa mort, la propriété fut léguée à son frère cadet Sébastian THUS (né le 24 juillet 1585, calendrier julien), vraisemblablement bourgeois rural de Jouques.

Site : https://saint-antonin.net
Site internet intégralement créé à la main par Mathieu.
Adresse postale : Domaine Saint-Antonin, 13490 Jouques (de 1930 à maintenant)
Autre dénomination postale : Domaine Saint-Antonin, 2860 Route de Vauvenargues, 13490 Jouques (de 2018 à maintenant)
Autre dénomination postale : Domaine Saint-Antonin, Route de Vauvenargues, 13490 Jouques (de 1990 à 2018)
Autre dénomination postale : Domaine Saint-Antonin, Chemin Departemental 11 (D11), 13490 Jouques (de 1930 à 1990)
Autre dénomination postale : Campagne Saint-Antonin, Route des contrebandiers, Jouques (de 19xx à 1930)
Chronologie propriétaires du Domaine Saint-Antonin : https://saint-antonin.net/histoire-de-famille-du-domaine-saint-antonin
Page du site du Domaine Saint-Antonin sur les refuges de vie sauvage : https://saint-antonin.net/refuge-de-vie-sauvage
Sous-domaine relatant les incidents de chasse du Domaine Saint-Antonin : https://chasse.saint-antonin.net/

#### Liste des parcelles cadastrales du Domaine Saint-Antonin (en 2024) : 103 ha 88 a 35 ca au total, répartis entre les villages de Jouques (13490) et de Meyrargues (13650).
**Mise à jour cadastrale** : 19 juin 2024.

  - **Village de Meyrargues** — 6 parcelles, 14 ha 60 a 11 ca
    - Section E n°0239, Lieudit Saint Claude, 1 ha 32 a 40 ca, nature Taillis
    - Section E n°0443, Lieudit Le Lauvas, 0 ha 11 a 64 ca, nature Terre
    - Section E n°0454, Lieudit Le Lauvas, 0 ha 43 a 60 ca, nature Taillis
    - Section E n°0457, Lieudit Le Lauvas, 4 ha 80 a 00 ca, nature Taillis
    - Section E n°0461, Lieudit Le Lauvas, 0 ha 00 a 47 ca, nature Lande
    - Section E n°0464, Lieudit Le Lauvas, 7 ha 92 a 00 ca, nature Taillis
  - **Village de Jouques** — 55 parcelles, 89 ha 28 a 24 ca
    - Section D n°0077, Lieudit La Tour, 0 ha 30 a 80 ca, nature Bois
    - Section D n°0078, Lieudit La Tour, 0 ha 01 a 50 ca, nature Eaux
    - Section D n°0079, Lieudit La Tour, 0 ha 00 a 28 ca, nature Sol
    - Section D n°0080, Lieudit La Tour, 0 ha 45 a 27 ca, nature Bois
    - Section D n°0081, Lieudit Saint-Antonin, 0 ha 58 a 29 ca, nature Terre
    - Section D n°0082, Lieudit Saint-Antonin, 0 ha 25 a 14 ca, nature Bois
    - Section D n°0083, Lieudit Saint-Antonin, 0 ha 41 a 95 ca, nature Bois
    - Section D n°0084, Lieudit Saint-Antonin, 4 ha 39 a 80 ca, nature Terre Vigne
    - Section D n°0085, Lieudit Saint-Antonin, 0 ha 12 a 20 ca, nature Bois
    - Section D n°0086, Lieudit Saint-Antonin, 0 ha 44 a 00 ca, nature Sol
    - Section D n°0087, Lieudit Saint-Antonin, 0 ha 35 a 50 ca, nature Bois
    - Section D n°0088, Lieudit Saint-Antonin, 0 ha 13 a 52 ca, nature Bois
    - Section D n°0089, Lieudit Saint-Antonin, 0 ha 90 a 00 ca, nature Terre
    - Section D n°0090, Lieudit Saint-Antonin, 0 ha 14 a 60 ca, nature Terre d'agrément
    - Section D n°0091, Lieudit Saint-Antonin, 0 ha 07 a 60 ca, nature Bois
    - Section D n°0092, Lieudit Saint-Antonin, 0 ha 49 a 20 ca, nature Lande
    - Section D n°0093, Lieudit Saint-Antonin, 0 ha 29 a 80 ca, nature Bois
    - Section D n°0100, Lieudit Saint-Antonin, 0 ha 47 a 40 ca, nature Terre
    - Section D n°0101, Lieudit Saint-Antonin, 0 ha 08 a 10 ca, nature Bois
    - Section D n°0102, Lieudit Saint-Antonin, 0 ha 03 a 72 ca, nature Bois
    - Section D n°0103, Lieudit Saint-Antonin, 0 ha 23 a 27 ca, nature Bois
    - Section D n°0104, Lieudit Saint-Antonin, 2 ha 23 a 20 ca, nature Terre
    - Section D n°0105, Lieudit Saint-Antonin, 0 ha 70 a 30 ca, nature Bois
    - Section D n°0106, Lieudit Saint-Antonin, 0 ha 10 a 90 ca, nature Bois
    - Section D n°0107, Lieudit Saint-Antonin, 0 ha 00 a 39 ca, nature Sol
    - Section D n°0108, Lieudit Saint-Antonin, 0 ha 73 a 92 ca, nature Vigne Bois
    - Section D n°0109, Lieudit Saint-Antonin, 0 ha 06 a 85 ca, nature Bois
    - Section D n°0110, Lieudit Saint-Antonin, 0 ha 24 a 70 ca, nature Bois
    - Section D n°0111, Lieudit Saint-Antonin, 0 ha 32 a 08 ca, nature Terre
    - Section D n°0112, Lieudit Saint-Antonin, 2 ha 13 a 40 ca, nature Bois
    - Section D n°0113, Lieudit Saint-Antonin, 0 ha 16 a 44 ca, nature Bois
    - Section D n°0115, Lieudit Saint-Antonin, 1 ha 35 a 00 ca, nature Bois
    - Section D n°0116, Lieudit Saint-Antonin, 0 ha 07 a 84 ca, nature Bois
    - Section D n°0121, Lieudit Saint-Antonin, 1 ha 93 a 10 ca, nature Bois
    - Section D n°0122, Lieudit Saint-Antonin, 2 ha 75 a 96 ca, nature Bois
    - Section D n°0123, Lieudit Saint-Antonin, 0 ha 80 a 60 ca, nature Bois
    - Section D n°0124, Lieudit Saint-Antonin, 0 ha 15 a 46 ca, nature Bois
    - Section D n°0136, Lieudit Chante-Merles, 0 ha 17 a 66 ca, nature Bois
    - Section D n°0137, Lieudit Chante-Merles, 1 ha 36 a 10 ca, nature Terre Bois
    - Section D n°0138, Lieudit Chante-Merles, 1 ha 91 a 90 ca, nature Bois
    - Section D n°0139, Lieudit Chante-Merles, 0 ha 57 a 49 ca, nature Bois
    - Section D n°0140, Lieudit Chante-Merles, 0 ha 03 a 70 ca, nature Bois
    - Section D n°0142, Lieudit Chante-Merles, 0 ha 11 a 10 ca, nature Bois
    - Section D n°0143, Lieudit Chante-Merles, 0 ha 53 a 10 ca, nature Bois
    - Section D n°0144, Lieudit Chante-Merles, 0 ha 57 a 60 ca, nature Terre
    - Section D n°0145, Lieudit Chante-Merles, 0 ha 31 a 50 ca, nature Bois
    - Section D n°0146, Lieudit Chante-Merles, 0 ha 22 a 02 ca, nature Bois
    - Section D n°0159, Lieudit La Payanne, 28 ha 87 a 70 ca, nature Bois
    - Section D n°0165, Lieudit La Payanne, 0 ha 26 a 64 ca, nature Bois
    - Section D n°0166, Lieudit La Payanne, 0 ha 11 a 37 ca, nature Bois
    - Section D n°0167, Lieudit La Payanne, 0 ha 36 a 85 ca, nature Bois
    - Section D n°0664, Lieudit Saint-Antonin, 0 ha 55 a 28 ca, nature Terre
    - Section D n°0684, Lieudit Saint-Antonin, 0 ha 19 a 03 ca, nature Terre
    - Section D n°0818, Lieudit Saint-Antonin, 27 ha 42 a 66 ca, nature Bois
    - Section D n°0820, Lieudit La Payanne, 1 ha 64 a 46 ca, nature Eaux

#### Lignée des 15 propriétaires successifs :
1. **Annibal THUS** (juil. 1579 – entre 20 fév. 1644 et 28 avr. 1645) — Chanoine de Fréjus, Recteur de Decize. Jouques. Acquiert le Domaine le 26 sept. 1636 par legs de Sieur (Jean-Baptiste ?) des MARTINS, Seigneur de Puyloubier, Viguier de Marseille.
2. **Sébastian THUS** (24 juil. 1585 – après 1644) — Vraisemblablement bourgeois rural. Jouques. Hérite après la mort de son frère Annibal. Transmission à son fils Nicolas.
3. **Nicolas THUS** (dates inconnues) — Profession inconnue. Jouques. Hérite vers 1650. Transmission à son fils Antoine.
4. **Antoine THUS** (? – entre 1714 et 1732) — Bourgeois, 1er consul de Jouques. Hérite par succession. Transmission à sa fille Marguerite.
5. **Marguerite THUS** (3 nov. 1714 – 21 mars 1774, Jouques) — Hérite vers 1732 à la mort de son père Antoine. Transmission à son fils Jean-Baptiste.
6. **Jean-Baptiste THUS** (janv. 1736 – 30 juil. 1801, Jouques) — Notaire royal, Lieutenant de juge. Hérite en 1774 de sa mère Marguerite. Note généalogique : François THUS (1662-1702), notaire et bourgeois de Jouques, est le SOSA 1472 de Mathieu CHARREYRE et l'arrière-grand-père paternel de Jean-Baptiste ; son blason d'HOZIER (1680) est le blason familial des THUS, remanié en 2024 par Henri BLUM.
7. **Jean-Baptiste Joseph Marie Augustin Mélite THUS** (~1777 – 4 juil. 1844, Jouques) — Notaire royal. Hérite en 1801. Traverse la Révolution et la Restauration. Transmission à son fils Amédée.
8. **Amédée François Marie THUS** (30 nov. 1824 – ~1878, Jouques) — Avocat à Aix-en-Provence. Hérite en 1844. Dernière génération au seul nom THUS. À sa mort, son fils mineur Marius passe sous tutelle de Jean-Marie Étienne LEYDIER.
9. **Jean-Marie Étienne LEYDIER** (27 sept. 1806 – 17 fév. 1885, Jouques) — Notaire. Gestionnaire légal du Domaine à la mort d'Amédée (1878 ou 1880) jusqu'à la majorité de Marius. Propriétaire de fait mais pas successoral.
10. **Marius Amédée Louis BAUDOIN-THUS** (18 nov. 1872 – après 1923) — Rentier. Né à Paris, établi à Jouques. Hérite officiellement en 1885. Fait officialiser le double patronyme BAUDOIN-THUS (décret 1894). Fait bâtir le Château du "Paradou" (aujourd'hui "Val Réal") sur les rives du Réal (~1890-1910), sur les ruines d'une ancienne usine de tan familiale.
11. **Marie-Thérèse Charlotte Louise BAUDOIN-THUS** ("TOUN") (5 sept. 1899, Aix – 20 nov. 1991, Boulogne) — Santonnière. Hérite avant 1972. Son pseudonyme inspirera l'Association TOUN fondée en 2017.
12. **Fanette Mathilde Honorine SICARD** née BOIZARD (28 déc. 1921, Aix – 10 déc. 2002, Aix) — Professeur de Français. Hérite en 1992. Son prénom vient de la chanson de BREL ("La Fanette"), car son père Émile SICARD jouait au tennis avec Jacques BREL.
13. **Anne Nicole Jacqueline MONTJOL** (6 nov. 1944, Aix – 3 fév. 2023, Paris) — Docteur en Médecine. Hérite en 2002. Mère de Mathieu.
14. **Mathieu Christian Jean CHARREYRE** (né le 3 sept. 1976) — Informaticien, photographe, conservateur du patrimoine numérique. Hérite le 3 février 2023. Gère le Domaine bénévolement via l'Association TOUN.
15. **Ambre Alfreda Anne CHARREYRE-LESAGE** (née le 7 juin 2015) — Copropriétaire depuis le 19 juin 2024 par transmission partagée avec son père. 15e génération familiale. Mathieu en conserve l'usufruit.

#### Gestion du Domaine — Chasse, ASPAS, LPO et conflits locaux

Le père de Mathieu CHARREYRE, Henri CHARREYRE, avait son permis de chasser, était adhérent à l'ACCA de Jouques et entretenait une relation cordiale avec son Président. Stratégie simple et efficace. Mathieu, lui, s'est trouvé face à un contexte radicalement différent dès son arrivée en tant que gestionnaire bénévole du Domaine.

##### Bernard BOUFFIER — le faux "garde-chasse"

Les parents de Mathieu avaient trouvé un homme nommé **Bernard BOUFFIER**, présenté comme le "garde-chasse privé" du Domaine. En réalité, Bernard avait créé sa propre société de chasse, distincte de l'ACCA de Jouques — domiciliée au Domaine de Marine, propriété de **Mme THIEBLIN** et son mari (voisins en amont sur la route de Vauvenargues), déclarée en préfecture selon ses dires. Le nom même de cette structure est révélateur : lorsque Mathieu a rédigé les autorisations officielles à la demande de BOUFFIER en septembre 2019, celui-ci lui a demandé par deux fois de refaire la lettre en changeant le nom. Ces deux versions coexistent dans les archives :
- Version 1 : **"Société de Chasse de Marine"**
- Version 2 : **"Groupement d'Amis de Marine"**

Ce flottement sur le nom de sa propre association est en soi un signal — comme si BOUFFIER n'était pas sûr lui-même de ce qu'il avait officiellement déclaré, ou cherchait délibérément à brouiller les pistes. Cette structure vendait ses propres cartes de chasse, dont la principale plus-value était l'accès au territoire de Saint-Antonin.

L'ACCA de Jouques a très mal vécu la situation : les Parisiens étaient allés chercher un chasseur qui opérait pour son propre compte sur le territoire de Jouques. Cela partait très mal dès le départ — sans que les parents de Mathieu ne s'en rendent jamais compte.

Ce qu'ils ignoraient totalement : les Jouquards considèrent Saint-Antonin comme une "cuvette" exceptionnellement riche en faune, qu'ils utilisent pour acculer le gibier avant de l'abattre plus facilement. BOUFFIER connaissait les dates de passage de la famille (essentiellement l'été), et l'hiver — seule vraie saison de chasse — c'était Beyrouth sur le Domaine : pas moins de **10 à 15 chasseurs** de sa propre société. Les parents de Mathieu croyaient sincèrement que "Bernard il est gentil, on l'autorise à venir se balader, il ne chasse presque rien". Ils étaient à 3 000 lieues de la vérité.
BOUFFIER venait de temps en temps faire le dos rond, boire une bière avec le médecin Parisien, histoire de ne pas se faire déloger. Il connaît les frontières du Domaine **au centimètre près**. BOUFFIER : ~75 ans (en 2026), vit avec sa femme à **21 Boulevard de la Gare, 13490 Jouques** — à l'entrée Sud du village face à la place du marché. Rend des services au Domaine de Marine (en contrepartie de la domiciliation de son association de chasse) et au Domaine de Puybernier. Roule TOUJOURS à exactement 50 km/h sur la départementale, passe plusieurs fois par jour toute l'année devant le Domaine.

##### La vision des Jouquards

À Jouques, il existe un adage fondamental : *"Tu es de Jouques si tu y es né."* Mathieu, né à Paris 13e, peut faire ce qu'il veut — il ne sera jamais de Jouques, même si son sang y est enraciné depuis plus de 400 ans.

Quand Mathieu a commencé à venir régulièrement à partir de **2014**, les villageois l'ont reçu de deux façons :
- Une partie y a vu arriver "le petit con de Parisien qui se fout les pieds sous la table et s'imagine que tout va se faire tout seul car il est Parisien — donc dans leur esprit riche et puissant."
- L'autre partie, ayant appris le décès de son père (qui n'était pas propriétaire mais s'était impliqué dans la gestion du Domaine de sa femme — qui elle ne faisait pas grand chose à part y planter des géraniums), a imaginé qu'un "petit con de Paris" avait racheté au riche medécin Parisien et voulait faire du village son fief.

BOUFFIER, à partir de 2014, s'est mis à "rendre des services" pour mettre Mathieu dans la poche à son tour : lui a montré les frontières du Domaine, l'a aidé à couper des branches, lui prêtait du matériel, l'a même emmené à Jouques et Meyrargues en voiture pour faire des courses. "L'ami de la famille." Hypocrite total.

**2018-2020 : Découverte du pot aux roses, dérogation unique et rupture**

À partir de **2018**, Mathieu a commencé à comprendre la réalité et a voulu réguler la chasse de façon rigoureuse. En **2019**, avec la signature de la convention ASPAS (voir ci-dessous), il a officialisé la fin de la chasse libre sur le Domaine.

Mais la mère de Mathieu, Anne, insistait : *"Bernard est un ami de la famille."* Pour lui ménager une sortie honorable et répondre aux pressions familiales, Mathieu a obtenu ce qui est, à la connaissance de tous les acteurs, **la seule dérogation que l'ASPAS ait jamais accordée dans son histoire** depuis sa création : BOUFFIER était autorisé à poursuivre une régulation sur le Domaine pour la saison 2019/2020, à titre strictement personnel.

Mathieu a rédigé deux versions successives de l'autorisation à la demande de BOUFFIER (voir ci-dessous), dont les deux exemplaires portent la signature des deux parties. L'ASPAS a rappelé BOUFFIER à l'ordre par courrier le **31 août 2020** (Réf. MF/Refuge-CHARREYRE, signé Marion FARGIER, Service Juridique ASPAS), lui confirmant que, hormis cette dérogation nominative, toute autre chasse était désormais strictement interdite.

En **2020**, BOUFFIER était donc encore présent — mais la dérogation expirait en fin de saison. C'est à cette époque que les tensions ont commencé à éclater vraiment. Comme il voyait la fin de son accès privilégié se profiler, BOUFFIER s'est mis à gueuler, à traiter Mathieu publiquement de "con", à surveiller ses allées et venues depuis la route.

Le climat est passé de "Salut Bernard" à "tiens, v'là le fada de Parisien."

Les potes chasseurs de BOUFFIER ont commencé à venir exprès passer devant la maison avec leur carabine, tirer dans les champs devant la maison, tirer sur le panneau du Domaine, balancer des carcasses de sangliers dans la cour de ferme, jeter des oiseaux morts. **À ce jour : 21 menaces de mort** dues à des chasseurs sur le Domaine.

Mathieu pensait naïvement qu'il suffisait de dire "STOP, merci de ne plus venir chasser chez nous" en qualité de gérant pour être respecté. Il a vite compris que pour eux, quelqu'un qui "n'est pas né ici" n'a rien à leur dire.

##### Incident de la nuit du 21 juillet 2020 — La lieutenant de louveterie Marilys CINQUINI

Nuit du 21 au 22 juillet 2020. Des scouts sont campés dans la forêt du Domaine. Jean-Michel FRIEDMANN est présent sur le Domaine en qualité de garde forestier.

Vers 23h/minuit, Mathieu et Jean-Michel entendent des **coups de feu dans la forêt**. La période de chasse est fermée — c'est donc illégal par définition. En se dirigeant vers la bergerie, ils croisent un chef scout qui tremble, leur disant qu'on tire à côté de ses scouts. Mathieu lui confirme qu'ils enquêtent.

Mathieu et Jean-Michel sautent sur le quad et partent en direction des coups de feu. Rien trouvé sur les terres du Domaine. En redescendant vers la D11, ils aperçoivent un **van Peugeot blanc, immatriculé DK-730-JL 13**, roulant feux éteints à 5-10 km/h sur la départementale, avec **une personne dont la tête dépasse du toit, équipée d'un fusil à lunette infrarouge**.

Jean-Michel : *"Putain, des braconniers — double-les, force-les à s'arrêter."* Mathieu double avec le quad et se met devant la fourgonnette, la forçant à stopper — à la frontière entre le Domaine et le domaine voisin Marine (propriété THIEBLIN).

La personne en hauteur est **une femme**. Elle dit seulement que c'est une action de louveterie, montre sa lunette infrarouge. La fourgonnette reprend sa route. L'homme au volant est, comme la réponse préfectorale le confirmera plus tard, **Pierre BORTOLIN**, également lieutenant de louveterie des Bouches-du-Rhône.

En rentrant, Mathieu poste sur le groupe Facebook du village *"Tu es de Jouques quand..."* (dont il est co-admin) :

*"// Louveterie actuellement en action sur la route de Vauvenargues, sans avis préalable. 6 Tirs validés. Avec lunette de visée nocturne. Gendarmerie prévenue. Scouts à 200m !"* — avec la photo de la plaque d'immatriculation.

Il appelle également la gendarmerie de Peyrolles (~0h30) : coups de feu en pleine nuit depuis la route sur ses terres, scouts terrorisés.

Mathieu, Jean-Michel et le chef scout s'installent sur la terrasse. Mathieu propose du café. **Quatre gendarmes arrivent**, équipés de protections sur leur tenue et armés. Au moment où Mathieu tend la main à l'adjudant pour l'accueillir, son mobile sonne — numéro inconnu et invisible. Il décroche.

*"Monsieur CHARREYRE, **Marilys CINQUINI** à l'appareil, retirez immédiatement la plaque de ma fourgonnette de Facebook ou je vais devoir porter plainte contre vous..."*

Mathieu : *"Ne quittez pas, Madame"* — et passe le téléphone à l'adjudant. *"Madame... Officier [machin], gendarmerie de Peyrolles... Bien, venez immédiatement, nous vous attendons sur le Domaine Saint-Antonin."* Et ça raccroche.

**Quinze minutes plus tard**, une grande brune armée, **fusil au poing**, débarque sur la terrasse sans y être invitée, suivie par un homme. Les gendarmes interviennent :

*"Madame, posez votre arme."* — Elle refuse.
*"Madame, asseyez-vous et donnez-moi votre permis de port d'arme et pièce d'identité."* — Elle refuse.

Elle sort un document unique, le tend au gendarme. Celui-ci le lit, vient voir Mathieu à l'écart : *"Bon, c'est la merde, on ne peut rien faire, elle est envoyée par la préfecture."*

Mathieu : *"Comment ça, vous ne pouvez rien faire ? Et nous ? Et mes scouts ? Et la loi ?"*

Marilys CINQUINI se lève pour partir. Au moment de quitter la terrasse, devant **Mathieu, Jean-Michel, le chef scout et les quatre gendarmes**, elle déclare à voix haute et distincte :

> ***"Monsieur CHARREYRE, la prochaine fois que j'aurai à faire dans le secteur, je viendrai tirer CONTRE vos volets."***

Et elle s'en va.

Mathieu regarde l'adjudant. Réponse : *"Je sais, Monsieur CHARREYRE, on ne peut rien faire. Venez demain pour porter plainte."*

Il s'est avéré que **Marilys CINQUINI** était une lieutenant de louveterie mandatée par la préfecture, à la demande de **Mme THIEBLIN**, propriétaire du **Domaine de Marine** (route de Vauvenargues, 13490 Jouques), qui déclarait subir des destructions de culture massives par les sangliers. Mme THIEBLIN et son mari (un couple la cinquantaine à l'époque) sont venus le lendemain gueuler sur Mathieu en lui demandant de quoi il se mêlait.

Dixit **Esther MERCIER**, amie du Domaine, oral du 29/05/2026 : **Marilys CINQUINI** serait gérante et/ou propriétaire du **Domaine de la Sicarde** à Jouques. Sur société.com, elle apparaît comme MADAME MARILYS CINQUINI – 13490, siège social depuis le 2 avril 2017, SIRET **824 701 460 00019**, activité **0111Z** (Culture de céréales, à l'exception du riz, de légumineuses et de graines oléagineuses), adresse **CHE DEPARTEMENTAL 11 DOMAINE LA SICARDE, 13490 JOUQUES**.

**Points juridiques notables :**
- Tirs de nuit depuis la voie publique (D11) sur une propriété privée classée refuge : Illégal même dans le cadre de la louveterie sans autorisation préfectorale notifiée au propriétaire.
- **Refus de poser son arme devant la gendarmerie** : Comportement à caractériser.
- **Menace de mort proférée devant 4 gendarmes, 1 civil garde forestier et 1 chef scout** : La menace *"je viendrai tirer contre vos volets"*, prononcée par une personne armée refusant d'obtempérer aux forces de l'ordre, constitue une menace de mort avec arme caractérisée, aggravée par la qualité de l'auteur (dépositaire d'une mission préfectorale).
- Le post Facebook avec la plaque d'immatriculation était **légal** : Acte citoyen de signalement d'un danger imminent, contexte établi (scouts à 200m, coups de feu de nuit).
- Les papiers afférents à cet incident sont conservés par Mathieu et versés au dossier (courriers ASPAS au Préfet et réponse préfectorale documentés ci-dessous).

**Courriers ASPAS au Préfet des Bouches-du-Rhône — 5 août 2020 et 27 août 2020**

Deux courriers recommandés avec AR adressés au Préfet (Place Félix-Baret, CS 80001, 13282 Marseille Cedex 06), signés par Ariane AMBROSINI (service juridique) et Madline RUBIN (directrice ASPAS) :
- **1er courrier : 5 août 2020**
- **2e courrier (relance) : 27 août 2020**

Contenu : faits de la nuit du 21-22 juillet (l'ASPAS indique par erreur "nuit du 22 au 23" — corrigé par la préfecture) ; ni les riverains ni le Maire de Jouques n'avaient été prévenus ; la responsable des opérations aurait déclaré que l'information préalable "ne devait pas se faire pour le bon déroulement de l'intervention" ; dénonciation de l'absence de notification au propriétaire refuge ASPAS opposé à la chasse ; **demande formelle de communication de l'arrêté préfectoral** ayant autorisé les tirs (art. L.311-1 CRPA, art. L.124-1 C.env.) ; réserve de dépôt de plainte. Pièce jointe : courrier ASPAS du 3/09/2019 à GIRAUD-CLAUDE.

**Réponse de la Préfecture — 15 octobre 2023 (Réf. 201062)**

Réponse de la **Direction Départementale des Territoires et de la Mer des Bouches-du-Rhône** (16 rue Antoine Zattara, 13332 Marseille Cedex 3), signée par **Frédéric ARCHELAS** (tél. 04 91 28 40 36). Date : **15 octobre 2023** — soit **plus de 3 ans** après les courriers de l'ASPAS d'août 2020.

Le délai de 3 ans est en soi documentaire : une institution qui met 3 ans à répondre à une demande formelle de communication de document administratif obligatoire sous 1 mois (art. L.311-1 CRPA) est une institution qui sait qu'elle a un problème.

Points clefs :
- Opération légale, cadre de l'**arrêté préfectoral permanent du 4 janvier 2017** autorisant la destruction des sangliers dangereux dans les Bouches-du-Rhône (toute l'année, jour et nuit).
- Confirme : **Marilys CINQUINI** accompagnée de **Pierre BORTOLIN**, tous deux lieutenants de louveterie des Bouches-du-Rhône.
- Corrige la date : nuit du **21 au 22 juillet** (et non 22-23 comme écrit par l'ASPAS).
- La préfecture affirme que l'opération avait lieu *"sur la propriété de Mme THIEBLIN, propriétaire du domaine de Marine"* et non sur le Domaine Saint-Antonin, et que le camp de scouts *"se situe à plus d'un kilomètre"* sur un lieu nommé Puybernier.
- La gendarmerie avait été informée avant l'opération (obligation légale respectée) — en revanche, ni le propriétaire riverain ni le Maire n'avaient été prévenus.

**Contradiction factuelle :** La préfecture place l'opération intégralement sur la propriété de Mme THIEBLIN (Marine). Or le van a été intercepté par Mathieu *à la frontière* entre les deux domaines sur la D11, avec la personne armée dépassant du toit — tirant donc depuis ou en direction des deux propriétés. La réponse préfectorale minimise délibérément le périmètre réel des tirs. L'affirmation que les scouts étaient à plus d'un kilomètre à Puybernier contredit directement le récit de Mathieu et du chef scout.


Quelques jours après l'incident, plusieurs chasseurs du village — y compris certains avec qui Mathieu avait eu des différends par le passé — sont venus le mettre en garde :

> *« Faites gaffe avec elle, même nous on ne s'en approche pas... Elle a tous les droits. Elle vient même dans nos battues, sans demander, et s'accapare notre gibier. Faites très attention, elle est dangereuse ! »*

Ce témoignage local confirme la réputation de Marilys CINQUINI comme personne redoutée, y compris par les chasseurs locaux eux-mêmes.

**Incident du 17 septembre 2020 — Procès-verbal d'audition, Gendarmerie de Peyrolles-en-Provence**

PV n° 04316/01606/2020 — BTA Peyrolles-en-Provence. OPJ : Maréchal des logis-chef Carole GRAILLOT. Audition de la victime Mathieu CHARREYRE, 15h15 → 16h05.

*Déroulé des faits (11h30, route de Vauvenargues, 100m après la maison, dans un virage) :* Deux véhicules stationnés sur la chaussée. **Jean-Michel FRIEDMANN** (alias "Egnee"), alors garde forestier du Domaine, repère les véhicules et constate des individus à la lisière des champs. Deux hommes regagnent leurs véhicules rapidement — l'un avec un fusil. Le premier véhicule repart. Jean-Michel interpelle le conducteur du second véhicule sur la voie publique pendant que Mathieu descend vers la route. C'est Jean-Michel que le conducteur décrit comme "habillé en militaire" (tenue de terrain de garde forestier). Mathieu arrive ensuite.

*Propos tenus par le conducteur du second véhicule :*
- *"De toute façon il va vous arriver des bricoles."*
- *"On sait qui vous êtes."*
- *"On va revenir avec des collègues."*

Le conducteur avance son véhicule pour forcer le passage, pousse Mathieu, lui **écrase le pied gauche**. Mathieu donne un **coup de poing sur l'aile avant gauche** du véhicule. Le conducteur quitte les lieux en insultant Mathieu et lui faisant un doigt d'honneur. Mathieu photographie les deux véhicules depuis son Domaine et appelle immédiatement Mr GIRAUD (président de la société de chasse de Jouques) — laisse un message vocal sur son répondeur avec les plaques d'immatriculation.

*Version contradictoire du conducteur (déclarée à la gendarmerie par ses soins) :* Prétend circuler normalement sur la départementale, affirme que Mathieu était "habillé en militaire", s'est planté devant son capot, a tapé un coup de poing sur le capot en criant "c'est parti c'est parti", l'a photographié. Le conducteur déclare avoir dit : *"va te faire enculer, arrêtez d'emmerder les gens."* La version de Mathieu est que les photos ont été prises de loin depuis le domaine (ce que les photos elles-mêmes confirment), et qu'il ne comprend pas la mention "c'est parti c'est parti".

*Certificat médical :* Dr. Céline AYASSO (Pôle Med Peyrolles, RPPS 10004612403, Les Rivaux 13860 Peyrolles), 17/09/2020 — pied gauche douloureux, pas d'ecchymose, pas d'hématome constaté. **ITT : 0 jour.**

*Notes :* Le PV mentionne "l'APAS" (faute de frappe pour ASPAS) et décrit l'ASPAS comme "une association de juristes anti-chasse qui protègent la vie sauvage". Le statut professionnel mentionné est "sans profession". Mathieu était résidant au Domaine Saint-Antonin à ce moment-là. L'incident s'est produit moins de trois semaines après l'envoi du courrier ASPAS à BOUFFIER (31 août 2020).

**Courrier recommandée AR — ASPAS à GIRAUD-CLAUDE, 20 avril 2021 (Réf. MD/conv-CHARREYRE)**

Troisième courrier recommandé avec AR à GIRAUD-CLAUDE Jean-Louis (Président de la Société de Chasse, Avenue de la Gare, 13490 Jouques). Signataire : Service ASPAS (Réf. MD, signataire non identifié dans la version fournie — différent de Marion FARGIER qui signait MF).

Objet : **Chiens de chasse traversant le Domaine le 24 février 2021.** À l'occasion d'une partie de chasse organisée autour des terrains du Domaine ce matin-là, une dizaine de chiens ont traversé la propriété.

Rappel juridique cité par l'ASPAS :
- L'acte de chasse est défini par le code de l'environnement comme *"tout acte volontaire lié à la recherche, à la poursuite ou à l'attente du gibier ayant pour but ou pour résultat la capture ou la mort de celui-ci"*.
- Le propriétaire de chiens de chasse doit *"tout faire pour les arrêter sous peine d'être passible de chasse sur autrui"* (question officielle de l'examen du permis de chasser).
- Même raisonnement jurisprudentiel que dans le courrier d'octobre 2019 (Crim. 17 juin 1921 et 30 mars 1994).

Note : C'est le **troisième courrier recommandé envoyé à GIRAUD-CLAUDE** en l'espace de moins de deux ans (sept. 2019, oct. 2019, avril 2021). La Société de Chasse de Jouques ne peut prétendre ne pas être informée du statut du Domaine ni de ses obligations légales.

**Classement sans suite — Tribunal de Police d'Aix-en-Provence, 7 septembre 2022**

Suite à la plainte du 17/09/2020, la Brigade Territoriale de Peyrolles a mené l'enquête. L'affaire a été transmise au Parquet d'Aix-en-Provence (N° de parquet : 21 035 225 — RO 21/00046710 — PV 285). L'ASPAS (représentée par Madame Ariane AMBROSINI, BP 505, 26401 Crest Cedex) avait demandé un état de la procédure le 22/07/2022. Réponse de l'Officier du Ministère Public, Tribunal de Police d'Aix-en-Provence, reçue le 12 septembre 2022 :

Infractions retenues au dossier :
- **000227 — Violence n'ayant entraîné aucune incapacité de travail** (art. R.624-1 al.1 et al.2 C. Pénal) — faits du 17/09/2020 à 11h30, Domaine Saint-Antonin, Jouques (13490)
- **012001 — Menace réitérée de violences** (art. R.623-1 C. Pénal) — mêmes faits, même date

**Décision : classement sans suite. Motif : "Les faits dénoncés étant insuffisamment caractérisés."**

C'est l'issue classique dans ce type d'affaire rurale : parole contre parole, ITT à 0 jour, et un Parquet qui ne veut pas instruire un dossier de chasse entre voisins de campagne. Le classement sans suite ne signifie pas que les faits n'ont pas eu lieu — il signifie que le Parquet a estimé que les preuves ne permettaient pas une condamnation certaine. Les menaces verbales consignées dans le PV (notamment *"il va vous arriver des bricoles"*, *"on sait qui vous êtes"*, *"on va revenir avec des collègues"*) ont été jugées insuffisamment caractérisées pour l'art. R.623-1. Ce classement n'empêche pas une nouvelle plainte pour des faits ultérieurs, ni une constitution de partie civile.

**Courrier recommandée AR — ASPAS à GIRAUD-CLAUDE, "X avril 2023" (Réf. EP-LP/Ref-CHARREYRE)**

Quatrième courrier recommandé avec AR à GIRAUD-CLAUDE Jean-Louis. Signataire : **Elsa POULENAS**, service juridique ASPAS (Réf. EP-LP).

Ce courrier récapitule les incidents survenus depuis le courrier du 20 avril 2021 et constitue la mise en demeure la plus sérieuse de la série. Il rappelle explicitement que GIRAUD-CLAUDE a réceptionné le courrier du 3 septembre 2019 (accusé de réception) et que ses chasseurs ont continué délibérément.

**Cinq incidents précis documentés :**

- **Dimanche 18 septembre 2022** : une dizaine de chiens munis de colliers GPS traversent le Domaine, aucun chasseur ne tente de les rappeler. Suites : le **garde-chasse de Mathieu** (Jean-Michel FRIEDMANN) fait l'objet de **menaces de la part d'un des chasseurs**.
- **Dimanche 25 septembre 2022** : des chiens en action de chasse équipés de colliers GPS sont **volontairement lâchés** aux abords de la propriété. Mathieu va prévenir les chasseurs, qui se révèlent **parfaitement conscients de la situation**.
- **Jeudi 27 octobre 2022** : une dizaine de chiens avec colliers GPS pénètrent sur le refuge, coursant le gibier — **visible depuis les fenêtres de la maison**.
- **Dimanche 6 novembre 2022** : plusieurs chiens GPS entrent à nouveau. Un membre de l'association (se déclarant appartenir à **l'équipe "C"** dédiée aux cervidés) vient les récupérer — puis en repartant **arrache volontairement un panneau "Refuge chasse – Chasse interdite"** à l'entrée du Domaine. Des photographies sont jointes.
- **Samedi 25 mars 2023** : des chiens appartenant à **l'équipe "A"** de la société de chasse débusquent le gibier sur le refuge.

**Argument décisif — les colliers GPS retournés contre la défense des chasseurs :** L'ASPAS note que les colliers GPS sont légalement destinés à maîtriser les chiens avant qu'ils ne sortent du territoire autorisé (arrêté du 12 décembre 2018, NOR : TREL1830473A). Les chasseurs disposaient donc des outils pour arrêter leurs chiens — et ne l'ont pas fait. Cela transforme chaque incident en infraction délibérée, non fortuite.

**Jurisprudences invoquées :**
- Cass. Crim. 17 juin 1921 (obligation de rappeler les chiens)
- **C. cass. Civ. 2ème, 5 mars 1997** : responsabilité des dirigeants d'une association de chasse retenue même quand l'auteur du tir n'est pas identifié — *"le président n'a pas fait respecter le règlement intérieur et a laissé se développer un sentiment d'impunité"*.
- **Tribunal de Police d'Aurillac, 11 mai 2020, n°5/2020** : condamnation pénale et civile de l'association (personne morale représentée par son président) pour battues débordant sur un refuge ASPAS — amende + dommages et intérêts versés au propriétaire ET à l'ASPAS. Citation directe : les chiens étaient *"lâchés à l'ouest de la propriété tandis que les chasseurs se postent à l'est du refuge, soit une technique de chasse exposant nécessairement la propriété du plaignant à des actes de chasse"*.

**Destinataires en copie (point crucial) :**
- **Monsieur le Maire de Jouques**
- **Gendarmerie de Peyrolles-en-Provence**
- **Service départemental de l'Office Français de la Biodiversité (OFB)**
- **Fédération Départementale des Chasseurs des Bouches-du-Rhône**

C'est la première fois que le Maire, l'OFB et la Fédération sont officiellement mis dans la boucle. Toutes ces autorités ont donc connaissance des faits depuis au plus tard avril 2023. L'OFB et la Fédération des chasseurs sont désormais en position de devoir agir.

**Documents de référence — Autorisations de régulation 2019/2020**

Deux lettres rédigées par Mathieu à la demande de BOUFFIER (12 septembre 2019), portant les signatures des deux parties, texte quasiment identique mais nom de l'association différent :

---
*Version 1 — "Société de Chasse de Marine"* : "Mr BOUFFIER Bernard, et, bien sûr, ses actionnaires de la **Société de Chasse de Marine**, ainsi qu'ils ont été désignés officiellement, ont le droit de chasser tout gibier que ce dernier jugera nécessaire aux fins de régulations de la population animale chassable du Domaine Saint-Antonin, pour la saison 2019/2020."

---
*Version 2 — "Groupement d'Amis de Marine"* : "Mr BOUFFIER Bernard, et, bien sûr, ses actionnaires du **Groupement d'Amis de Marine**, ainsi qu'ils ont été désignés officiellement, ont le droit de chasser tout gibier que ce dernier jugera nécessaire aux fins de régulations de la population animale chassable du Domaine Saint-Antonin, pour la saison 2019/2020."

---

**Courrier recommandée AR — ASPAS à GIRAUD-CLAUDE, "xx octobre 2019" (Réf. MF/Refuge-CHARREYRE)**

Second courrier envoyé à GIRAUD-CLAUDE Jean-Louis (Président de la Société de Chasse, Avenue de la Gare, 13490 Jouques), en lettre recommandée avec accusé de réception. Signataire : Service Juridique ASPAS (Réf. MF = Marion FARGIER). Ce courrier fait suite au premier du **3 septembre 2019** (qui avait notifié la création du refuge et mentionné la dérogation BOUFFIER) et documente les infractions survenues en début de saison 2019.

Points saillants :
- Rappel que le Domaine est sous protection juridique ASPAS depuis le 3/09/2019, GIRAUD-CLAUDE ayant été dûment notifié par courrier.
- **Incident du jeudi 24 octobre 2019** : un sanglier a été poursuivi et achevé dans la cour de l'habitation de Mathieu, au milieu du Domaine de 100 ha signalisé "Refuge ASPAS — chasse interdite". Le "droit de suite" (article L.420-3 du code de l'environnement) n'était pas invocable en l'espèce, l'animal ne présentant pas de blessure mortelle au moment de son entrée sur la propriété.
- Articles cités : R.428-1 (chasse sur autrui, amende 5e classe), L.422-1 (nul ne peut chasser chez autrui sans consentement), L.420-3 (droit de suite limité aux blessures mortelles). Jurisprudence Cour de cassation, ch. Crim., 17 juin 1921 et 30 mars 1994 sur les chiens courants.
- Menace explicite de **dépôt de plainte devant le Procureur de la République** si les incidents se reproduisaient.
- Demande formelle de rappel des règles auprès des adhérents de la société de chasse.

Note : Le courrier contient des zones laissées en blanc dans la version fournie ("détails des faits", "photo en PJ", ville du Procureur), probablement des éléments de la version de travail dont certains détails factuels avaient été réservés pour la rédaction finale. La date précise est postérieure au 24 octobre 2019.

---

**Courrier ASPAS à BOUFFIER du 31 août 2020 (Réf. MF/Refuge-CHARREYRE)** — signé Marion FARGIER, Service Juridique ASPAS :

*"Veuillez trouver ci-joint, à la demande de M. Charreyre, copie du courrier que nous avions adressé à M. GIRAUD-CLAUDE, président de la société de chasse de Jouques, l'informant de la création d'un refuge ASPAS sur les terrains de M. Charreyre. Notez que, en accord avec M. Charreyre, ce courrier précise que 'La chasse est donc désormais interdite sur le Domaine Saint-Antonin, à l'exception d'une possible régulation effectuée par Monsieur BOUFFIER Bernard.' Sauf à vider de sens la notion de 'refuge', aucun autre acte de chasse, ni aucun autre chasseur ne sera toléré sur ce domaine tant que le statut de 'refuge ASPAS' lui sera applicable."*

Ce courrier confirme que l'ASPAS avait notifié GIRAUD-CLAUDE (président de la Société de Défense de la Propriété et de Chasse de Jouques) de l'existence du refuge dès 2019 — ce qui rend les tirs sur panneaux et menaces de mort encore plus inacceptables juridiquement.

**ASPAS (2019) — La protection juridique**

C'est un incident survenu avant l'arrivée de Jean-Michel FRIEDMANN sur le Domaine (donc avant 2020, probablement un début de printemps entre 2014 et 2018) qui a directement poussé Mathieu à rejoindre l'ASPAS.

##### L'incident du chasseur devant Yvette — et le gendarme chasseur
**Yvette AUBRÉE** (veuve de **Jean-Jacques DANGLARD**, gardienne du Domaine, habitant la ferme) était alors sur place. Mathieu débroussaille au-dessus de la ferme. Yvette voit passer un chasseur avec ses chiens dans le fond des champs Ouest, face à la ferme. Elle interpelle le chasseur (Marseillaise oblige), ce qui force Mathieu à couper la débroussailleuse.

Le chasseur arrive tranquillement, **fusil à la main, non cassé**, chiens qui foutent le bordel partout. Il se colle devant Yvette avec la carabine entre eux deux — pointant en l'air — et lui dit :

> *"Ho Mamie, tu rentres chez toi, ou il va t'arriver des bricoles ..."*

Mathieu intervient en gueulant. Le chasseur se retourne :

> *"Oh, toi le Parisien, on t'a rien demandé. Ici je suis chez moi, moi je suis né à Jouques, toi tu n'existes pas et tu n'as rien à me dire ..."*

Et il s'en va doucement.

Mathieu se rend à la **gendarmerie de Peyrolles** pour porter plainte pour menaces de mort avec arme devant témoin. Le gendarme l'accueille, l'écoute un moment — puis se lève, raccompagne Mathieu et le met littéralement à la porte :

> *"Monsieur CHARREYRE, je ne prendrai pas votre déposition. Ici on est chasseurs, vous nous emmerdez."*

**C'est cet incident — le refus délibéré de la gendarmerie de prendre la plainte — qui a poussé Mathieu à rejoindre l'ASPAS** pour obtenir une protection juridique que les forces de l'ordre locales lui refusaient. Il confirme que les gendarmes de Peyrolles ne sont pas neutres dans ce conflit : un territoire de non-droit où les chasseurs jouissent d'une impunité institutionnalisée.

Note : **Yvette AUBRÉE** (veuve DANGLARD, gardienne du Domaine, restée sur place jusqu'en 2024) est témoin direct des menaces — arme non cassée pointée dans sa direction, menace verbale explicite. Le nom de famille du chasseur n'est pas connu à ce stade.

**L'intrusion armée dans le salon — "Le Studio"**

Chronologie : après la convention ASPAS (2019), avant l'arrivée de Jean-Michel FRIEDMANN. Un septembre, été indien, fin d'après-midi. Mathieu est seul dans "**Le Studio**" — le petit salon au rez-de-chaussée Sud de la maison, porte Sud ouverte pour laisser entrer le soleil couchant. Il est assis dos à la porte, regarde quelque chose à la TV. Le Domaine fait 100 ha, le premier voisin est à plus d'un kilomètre.

D'un coup — **quelque chose de froid dans la nuque. Le canon d'un fusil.** Un chasseur, entré sans bruit dans le salon par la porte ouverte, positionné derrière lui :

> *"Maintenant tu sais qu'on peut venir quand on veut chez toi. Ne nous emmerde pas avec tes interdictions de chasser. On est chez nous ici, couillon."*

Et il repart.

Mathieu était tellement sonné qu'il n'a pas porté plainte. L'expérience de l'incident d'Yvette — et surtout du gendarme qui l'avait mis à la porte — lui avait déjà appris que se pointer à Peyrolles ne servirait à rien.

**Points juridiques :** Intrusion dans un domicile (art. 226-4 C.Pénal — violation de domicile, peine 1 an + 15 000€ amende), menace avec arme (art. 222-18 C.Pénal), mise en joue d'une personne (violence avec arme caractérisée). L'absence de plainte est compréhensible au regard du contexte — mais cet incident figure désormais dans les archives et pourra être mentionné dans tout dépôt de plainte ultérieur comme faisant partie d'un **pattern d'intimidation délibéré et répété**.

Face aux tensions montantes, Mathieu a signé la convention avec l'**ASPAS** (Association pour la Protection des Animaux Sauvages) en **2019** (courrier ASPAS → GIRAUD-CLAUDE du 3 septembre 2019, joint en pièce du courrier BOUFFIER du 31/08/2020). Les droits de chasse de l'ensemble du Domaine ont été cédés notarialement à l'ASPAS, afin d'obtenir une protection juridique réelle. L'ASPAS n'était pas encore connue à Jouques à l'époque — l'essentiel était qu'ils disposent des droits de chasse pour pouvoir intervenir légalement.

##### LPO — Les opportunistes

Depuis **2016**, Mathieu avait sollicité la LPO sans résultat. La réponse de Marion FOUCHARD, alors en charge du secteur LPO : *"Monsieur CHARREYRE, votre Domaine est très beau, mais nous on cherche des terres à acheter, pas des commodats ou partenariats."* Pas un mouvement.

Dès que l'ASPAS a sécurisé le Domaine avec ses juristes, la LPO est revenue d'elle-même proposer à Mathieu de créer un refuge LPO de vie sauvage. On se planque quand c'est houleux, on revient timidement une fois la protection en place.

**Statut Refuge LPO — Domaine Saint-Antonin**
- **Date d’adhésion / labellisation** : octobre 2019.
- **Références LPO** : N° Personne / Adhérent : M184119.
- **Facture Coffret Refuges** : F15009668 du 24/10/2019.
- **Facture Adhésion Familiale** : F01852298 du 23/10/2019.
- **Paiements réalisés** :
  - 23 octobre 2019 : adhésion Familiale LPO → 42 €.
  - 17 octobre 2019 : coffret d’accueil Refuges LPO → 35 €.
  Verifier réguliérement si le Domaine est toujours adhérent ?
- **Documents conservés** : facture adhésion famille (F01852298), facture coffret refuges (F15009668), preuves de paiement par carte bancaire (Crédit Mutuel).

Ce label engage le Domaine dans une démarche de protection de la faune sauvage : non-chasse, gestion écologique, et valorisation du refuge.

De toute façon, la LPO n'a jamais rien fait concrètement pour le Domaine. À l'adhésion LPO, ils ont remis à Mathieu un nichoir avec une entrée trop petite — jamais utilisé par le moindre oiseau.

Néanmoins, les panneaux "Refuge LPO" posés par Mathieu le long de la route (en plus de ceux de l'ASPAS) ont eu un effet inattendu au village : les Jouquards, qui avaient entendu parler de la LPO ("c'est le truc qui sauve les animaux"), ont commencé à prendre peur de représailles.

##### Partenariat L'Écho des Terriers — LPO AURA
- **Date de l'échange initial** : 6 février 2026.
- **Interlocuteur** : Yves VERILHAC — Vice-président LPO AURA (ancien directeur de la LPO). Email : yves.verilhac@lpo.fr.
- **Contexte** : Mathieu CHARREYRE (Domaine Saint-Antonin) a pris contact pour informer qu'il diffusait la newsletter "L'Écho des Terriers" (tribune hebdomadaire engagée pour la protection de la nature, rédigée par "Meles meles") sur le forum du Domaine. Connu via l'AOC.
- **Actions réalisées** :
  - partage de PDF de l'Écho des Terriers sur le forum du Domaine ;
  - création d'un sous-forum dédié : L'Écho des Terriers ;
  - depuis février 2026, diffusion régulière des numéros via le compte de l'association Faune Sauvage Sud (FSS).
- **Liens utiles** :
  - Forum général : https://saint-antonin.net/Forum/ ou https://forum.saint-antonin.net/
  - Sous-forum L'Écho des Terriers : https://saint-antonin.net/forum/viewforum.php?f=29
  - Exemple de thread (n°89) : https://saint-antonin.net/Forum/viewtopic.php?t=48
- **Statut actuel** : partenariat de contenu actif avec Yves VERILHAC / L'Écho des Terriers, diffusion régulière sur le forum via Faune Sauvage Sud (FSS), inclusion de Mathieu dans la liste des destinataires de la newsletter complète.

##### AOC — Alliance des Opposants à la Chasse
Suite à ses déboires avec les chasseurs de Jouques, Mathieu a été contacté par l'**AOC** (Alliance des Opposants à la Chasse — https://alliance.opposantschasse.org), qui avait entendu parler de son histoire et la trouvait hallucinante. Il a rejoint leurs rangs en tant qu'administrateur.

- **Nom complet** : Alliance des Opposants à la Chasse.
- **Adresse** : 141 chemin des Dents de Lanfon, 74290 Menthon-Saint-Bernard.
- **Objet** : défense de la faune sauvage, des habitats, des non-chasseurs, protection de l’enfance, respect des lois, relations homme-nature, information, etc.
- **Président** : Jean-Louis CHUILON.

**Don financier à la AOC**
- **Date du don** : 1er août 2022 à 10:04.
- **Montant** : 50 € (numéraire par carte bancaire).
- **N° de reçu fiscal** : 01082022-HA-ASSO-000040.
- **N° de donateur** : 6396783.
- **Bénéficiaire** : Domaine Saint-Antonin (Mathieu CHARREYRE).
- **Attestation HelloAsso** : n°41235119 du 01/08/2022 (total paiement 56 € dont 6 € de contribution volontaire HelloAsso).
- **Réduction d’impôt** : Article 238 bis du CGI (réduction d’impôt sur les sociétés de 60 %).

**Aire de Quiétude pour la Vie Sauvage**
- **Date de signature** : 7 octobre 2022.
- **Signataire** : Mathieu CHARREYRE (Bon pour accord).
- **Propriété concernée** : Domaine Saint-Antonin, Route de Vauvenargues, 13490 Jouques.
Verifier réguliérement si le Domaine est toujours adhérent ?

Engagements du propriétaire :
- pas de pesticides ;
- pas d’exploitation forestière ;
- pas d’exploitation animale ;
- retrait des terrains de la chasse ;
- pas de pêche ;
- panneautage avec au moins un panneau officiel AOC (« Chasse interdite »).

Engagements de l’AOC :
- fournir le panneau officiel ;
- fournir un guide de pratiques ;
- assistance dans les démarches (conseil juridique possible avec don mensuel).

**Synthèse 2022**
- don de 50 € à l’AOC (août 2022) ;
- création officielle d’une « Aire de Quiétude pour la Vie Sauvage » (octobre 2022) sur le Domaine Saint-Antonin, avec engagement de retrait de la chasse et de protection renforcée.

**CA du 22 janvier 2025 — Candidature et présentation**

Première apparition de Mathieu dans les archives officielles de l'AOC : il est **invité** au CA du 22 janvier 2025 (siège alors : 141 chemin des Dents de Lanfon, 74290 Menthon-Saint-Bernard — domicile de Jacques ROSAY, secrétaire démissionnaire le 15 janvier). Il y présente son parcours — *"son histoire semble intéressante, mais la mauvaise qualité sonore du fait qu'il se trouve dans un train [...] empêche d'en faire le moindre résumé"* (compte-rendu rédigé par Jacques ROSAY). Mathieu est candidat comme administrateur, tout comme David GESLAND (Haute-Vienne, futur secrétaire), François DARLOT (ex-président du RAC pendant 11 ans, fondateur du CoRAC), Élodie SAUTOUR (sculptrice, compétence européenne) et Laurent OILLIC (naturaliste).

Deux candidats se proposent pour accueillir le futur siège de l'AOC chez eux : **David GESLAND et Mathieu CHARREYRE**.

Bureau en place au moment de ce CA :
- Président : **Jean-Louis CHUILON** (FNE AURA)
- Ancienne Vice-présidente : **Christine VALUSSO** (ADDA 26)
- Secrétaire (démissionnaire) : Jacques ROSAY
- Administrateurs : Laurent CLUZEAU (relations associations adhérentes), Julie LASNE (CACH – Campaign Against Cannot Hunting, éthologie faune sauvage pays émergents), Joëlle VIALA (aires de quiétude), Frédéric BARAS

**CA du 16 avril 2025 — Mathieu administrateur élu**

Siège désormais transféré : L'Alliance / REZO 1901 / 100 route de Vienne / 69372 Lyon Cedex 08 — admin@opposantschasse.org

Mathieu apparaît cette fois dans la **liste des excusés** — il est donc administrateur élu de l'AOC. CA composé de : Jean-Louis CHUILON (présent), Frédéric BARAS (excusé — démissionnaire du CA par mél du 13 avril 2025), Laurent CLUZEAU, Mathieu CHARREYRE, David GESLAND, François DARLOT, Laetitia FEUERMANN, Laurent OILLIC, Élodie SAUTOUR, Christine VALUSSO, Joëlle VIALA.

Points notables de ce CA :
- Rédaction d'une infolettre printemps avec notamment : démontage des arguments pro-chasse, dénonciation de la vénerie sous terre, danger du plomb et vente libre de viande sauvage, rubrique "bon à savoir" (possibilité d'exclure sa propriété des zones de chasse — sujet cher à Mathieu).
- L'AOC envisage de **se constituer partie civile** dans une affaire de nuisances de chasse suivie par Jean-Louis CHUILON.
- Jean-Louis CHUILON a participé à une réunion en préfecture sur le loup.
- Sollicitation par une école de journalisme pour un documentaire de 6 minutes sur le site Web.

**Note sur Jean-Louis CHUILON et la dynamique interne de l'AOC**

Mathieu soupçonne Jean-Louis CHUILON d'utiliser l'AOC principalement pour ses querelles personnelles et pour se faire valoir médiatiquement (passages sur les médias). Symptôme concret et documenté :

**Christine VALUSSO** (vice-présidente, chargée de Twitter/X, membre de l'ADDA 26 — Ardèche/Drôme Défense-Animale) a démissionné en deux temps :

**30 janvier 2026** — mail à Mathieu CHARREYRE (domaine.st.antonin@gmail.com), François DARLOT, Joëlle VIALA et David GESLAND, pour annoncer son absence à l'AG du lendemain (31 janvier 2026). Motifs détaillés :
- Désaccords initiaux sur la gestion du sauvetage des petits cochons croisés sangliers.
- Comportements répétés de CHUILON : *"désobligeant et grossier à mon égard à plusieurs reprises"*.
- Incident précis lors du CA en visio du mercredi précédent : CHUILON lui hurle *"Tu sais quoi, va te faire foutre"* avant de quitter brusquement la réunion.
- Christine note que *"ces emportements envers des membres du bureau actuel, et les précédents, ne sont pas isolés"*.
- Alerte comptable : CHUILON ne fournit pas les justificatifs nécessaires à la trésorerie (contrats avec le magazine *"Vivre sa région"*, pièces comptables manquantes) — David GESLAND avait déjà envoyé un mail à ce sujet. Christine demande que ces pièces soient présentées à l'AG.

**7 février 2026** — mail de démission officielle (chrisjf@orange.fr) adressé à l'ensemble du CA :
- *"La grossièreté dont j'ai fait l'objet de la part de Jean-Louis, je le maintiens, n'est pas acceptable."*
- *"Les animaux sont bien maltraités dans ce siècle mais je constate que c'est encore trop souvent le cas pour les femmes également, sans que cela fasse vraiment réagir."*
- Restitution du matériel (banderole, panneaux) devant le portail de Jean-Louis.
- L'**ADDA** (association partenaire) demande le retrait de son logo du bandeau des partenaires de l'AOC.
- Christine cesse toute publication sur les réseaux sociaux de l'AOC et propose de transmettre les codes d'accès Twitter.

Bilan pour Mathieu : Christine était la cheville ouvrière de la visibilité de l'AOC sur les réseaux. Sa démission, combinée à l'alerte comptable non résolue, et au comportement répété de CHUILON envers les femmes du bureau, constitue un signal sérieux sur la gouvernance de l'association. À peser dans l'implication future de Mathieu au sein de l'AOC.

L’AOC reste tendue. Deux membres continuent de remettre en question la présidence de Jean-Louis CHUILON. Échanges internes (octobre 2026) entre David GESLAND, François DARLOT et Mathieu CHARREYRE : comportement autoritaire et injurieux de JL, démission de Christine VALUSSO (injures publiques), absence de visios depuis ~6 mois, discussions sur une éventuelle AG, une présidence collégiale/anonyme, ou une évolution vers une fédération d’associations. Philippe GUERLET (FauneSauvage.fr) a rencontré JL sur proposition de Mathieu et a relevé son fort besoin de parler de lui-même. Mathieu reste engagé pour la cause tout en observant la situation.

##### Echos d'Ames et Emy CASTEL
**Émy CASTEL** en est la fondatrice et la présidente. L'association, loi 1901, date de 2013. Elle se présente comme ancienne ambulancière urgentiste, photographe et vidéaste animalière, journaliste, artiste, naturopathe, permacultrice et apicultrice. Dernier livre : *Les Murmures de l'ombre*. Site : https://association-echosdames.fr. Fiche : https://www.faunesauvage.fr/fsstructure/echos-dames. Parrain : Xavier JULY. Marraine : Anne MARTINI. Observatoires en Aveyron, dont Saint-Parthem, un troisième prévu à Boisse-Penchot, et à Auzits un sentier pédagogique.

Depuis octobre 2026, Mathieu et elle s'écrivent chaque semaine sur WhatsApp. Il l'a présentée à Jean-Louis CHUILON et à l'AOC. Elle a aidé sur la gestion des animaux du Domaine. Le partenariat relie Saint-Antonin, Faune Sauvage Sud, TOUN et Échos d'Âmes.

Elle a aussi créé Hors-Chasse (https://horschasse.fr, « Pas de chasse chez-moi »), association d'aide aux propriétaires qui retirent leurs terres de la chasse. Mathieu et le Domaine y sont partenaires. Le 25 décembre 2026, un reportage du site cite Faune Sauvage Sud et le refuge sans chasse du Domaine à Jouques. Le site ne nomme pas Émy CASTEL.

Elle veut venir au printemps 2027 étudier la création potentielle d'un sentier pédagogique et un plan d'obligation réelle environnementale (ORE). Rien n'est signé.

##### Le Domaine de Marine
Le domaine voisin est probablement inscrit simplement sous le nom **"Marine"**, route de Vauvenargues, 13490 Jouques — et non "Domaine de Marine". Propriété de **Mme THIEBLIN** et son mari (un couple la cinquantaine en 2020). C'est là que BOUFFIER a vraisemblablement domicilié son association, en échange des services qu'il y rendait — et c'est Mme THIEBLIN qui a commandité l'intervention de louveterie nocturne de Marilys CINQUINI dans la nuit du 21 au 22 juillet 2020.

##### Les associations de chasse officiellement déclarées autour de Jouques (RNA, avril 2026)
Recherche effectuée dans le Répertoire National des Associations (Ministère de l'Intérieur, import du 7 avril 2026). Quatre associations de chasse sont déclarées à Jouques (13490) :

1. **SOCIETE DE DEFENSE DE LA PROPRIETE ET DE CHASSE DE JOUQUES** — SIREN 904751047 — Avenue de la Gare, 13490 Jouques — Tél. 06-41-86-66-32 — *Fondée le 26 avril **1956*** — Active. Siège social dans **l'ancienne gare SNCF de Jouques**, reconvertie en local associatif par la Mairie. Son nom évoque une structure "privée", distincte de l'ACCA classique.

   **Bureau (saison 2021-2022, source : règlement intérieur officiel retrouvé en PDF) :**
   - Président : **Jean-Louis GIRAUD-CLAUDE**
   - Secrétaire : David LIFANTE
   - Trésorier : Frédéric LOGEROT
   - Vice-Présidents : Yoann ALTIER, Frédéric COTTIN
   - Chefs de battue cervidés : Christophe BALESTER, Frédéric VALLS (distribuent aussi les bracelets)
   - Chef de battue sangliers équipe A : Patrice ARNAUD
   - Chef de battue sangliers équipe B : Antoine BERNABE

   La famille GIRAUD-CLAUDE est bien implantée à Jouques (Marie, Julien et Aurélie GIRAUD-CLAUDE dans les bases économiques, tous domiciliés à Jouques). L'association n'a déclaré aucun dirigeant au greffe — opacité totale vis-à-vis des registres officiels.

   **Territoire et règlement (saison 2021-2022) :** Zones TAULISSON, LAMBUISSE, UBACS et domaine fluvial de la Durance. Réserves créées en AG avril 2020 : LA MANZONE, LE DOMAINE DE ROSSI, L'ADAOUSTE. Le Domaine Saint-Antonin — 89 ha — n'y figure pas, ce qui confirme qu'il était chassé librement avant la cession ASPAS (2019). Lâchers annuels : 570 faisans. 40 bracelets chevreuils + 4 bracelets daims par saison.

   **Note ironique :** L'article 9.3 du règlement intérieur interdit expressément "le tir en direction des panneaux de signalisation" — ce sont pourtant exactement les agissements dont ont été victimes les panneaux du Domaine Saint-Antonin après 2019.

2. **SOCIETE DE CHASSE DE JOUQUES** — SIREN 432388338 — *Siège social : Bar du Soleil, 33 Boulevard de la République, 13490 Jouques* — Inscrite INSEE le 5 mars 2000 — Active. Domiciliée dans l'un des trois bars du village. Note de Mathieu : *"C'est énorme ça — les mecs passent leur vie à picoler, et ils se domicilient dans un des 3 bars du village."* Ironie supplémentaire : **Marielle, la gérante du Bar du Soleil (motarde goth, figure du village), est en train de vendre le bar** (avril 2026). L'association va donc se retrouver à la rue.

3. **ASSOCIATION DES CHASSEURS DE SANGLIERS DE JOUQUES (ACSJ)** — RNA 131S0131021669 — *Siège social : Bar du Soleil, 33 Bd de la République, Jouques* — Publiée au JO le 26 septembre 1998 — Active. Également domiciliée au Bar du Soleil. Double ironie avec la vente du bar.

4. **ASSOCIATION JOUQUARDE DE CHASSE AUX CERVIDES** — SIREN 907669956 — 414 Chemin de la Gouiranne, Jouques — Active.

Les noms utilisés dans les autorisations officielles rédigées par Mathieu en septembre 2019 sont **"Société de Chasse de Marine"** (version 1) et **"Groupement d'Amis de Marine"** (version 2). Aucune de ces deux appellations n'apparaît dans le RNA du département 13, ni dans les bases nationales (ni active, ni radiée, ni dissoute). Le fait même que BOUFFIER ait demandé deux rédactions avec des noms différents suggère une structure dont le statut légal est flottant, voire inexistant.

Dans les communes limitrophes : **SOCIETE DE CHASSE MEYRARGUAIS** (13650 Meyrargues, SIREN 750266363) et **SOCIETE DE CHASSE L'AMICALE PUYLOUBIER SAINTE VICTOIRE** (13114 Puyloubier, SIREN 529917213).

##### ARMURERIE JMartemis — 48 Boulevard de la République, Jouques
Autre pièce du puzzle local. Dans ce village de ~4 000 habitants, l'ARMURERIE JMartemis dispose de **deux boutiques de part et d'autre du Boulevard de la République** — ce qui, même pour un village provençal, révèle à quel point la chasse est dans l'ADN de Jouques. La boutique est décrite comme une "armurerie américaine" : fusils de calibres non courants, tenues de chasse professionnelles, à la limite d'un stand de tir. C'est **LA** boutique du village. A l'emplacement de l'ancien bar "d'Etienette".

Mathieu a surpris la **gérante** (prénom non mémorisé) en train de chasser sur le Domaine avant 2020 — alors qu'elle n'aurait pas de permis de chasse en règle. Bref : far west.

##### Journal des incidents documentés — site chasse.saint-antonin.net
Tous les incidents ci-dessous sont publiés sur https://chasse.saint-antonin.net, avec photos et vidéos. Classés par ID chronologique croissant (ID 1 = premier incident documenté, oct. 2019). Secteurs géographiques récurrents : Payanne (Sud), Basses-terres (Nord-Est et Sud), Baragne (chemin Sud), Porquetière (D11 Nord), Cannet (plateau Ouest), Ubacs (Nord).

| ID | Date | Catégorie | Résumé | Résolu |
|----|------|-----------|--------|--------|
| 1 | 20/10/2019 | Chasse sur autrui | Chiens sur partie basse Sud-Est. Toyota Land Cruiser Turbo blanc (13). Jeune chasseur passager. **Chasseur connu.** | Oui |
| 14 | 18/10/2019 | Chasse sur autrui | Mitsubishi Triton L200 K60/K70 gris foncé sort à toute vitesse des champs supérieurs de la Porquetière. Meute entendue toute l'après-midi secteur Nord. | Non |
| 2 | 10/11/2019 | Chasse sur autrui | Chasseur seul armé + 2 chiens, coeur de la Payanne, venant du chemin de Baragne. Fuite à l'arrivée de Mathieu. Pick-up noir garé sur la D11. | Oui |
| 6 | 09/01/2020 | Chasse sur autrui & Menaces | 3 hommes (dont un jeune), Mitsubishi Triton gris foncé + Toyota Hilux double cabine blanc (plaque arrière absente). Chiens lâchés à 30m du Mas. Les chasseurs **poursuivent Mathieu sur le Domaine en le menaçant et exigeant son appareil photo**. Équipe A de Jouques. | Non |
| 7 | 13/09/2020 | Chasse sur autrui | Chiens secteurs Nord-Est et Sud. Toyota Land Cruiser Turbo blanc (13) garé D11. **Chasseur connu.** | Oui |
| 8 | 17/09/2020 | Chasse sur autrui, Menaces & Agression | Chiens secteur Sud. Pick-up noir (Toyota Hilux ?) D11 entrée Est. **Tentative d'écrasement** — Mathieu évite en se propulsant sur le flanc gauche, prenant appui sur le capot. Départ vers Jouques en klaxonnant + doigts d'honneur. *[Correspond au PV gendarmerie du 17/09/2020]* | Non |
| 9 | 24/02/2021 | Chasse sur autrui & Menaces | 3 chasseurs, pick-up Nissan noir (01 avant / 69 arrière). Chiens sur la Payanne. 2 chiens capturés et ramenés à la ferme. 3 chasseurs venus récupérer les chiens en **proférant des menaces**. *[Correspond au courrier ASPAS → GIRAUD-CLAUDE du 20/04/2021]* | Oui |
| 10 | 18/09/2021 | Chasse sur autrui | Toyota Hilux blanc (04, autocollant "www.autoevasion04.fr"). Chiens en chasse sur la Payanne récupérés. | Oui |
| 11 | 25/09/2022 | Chasse sur autrui | 3 pick-ups quadrillant le secteur Nord (anciennes vignes) : Toyota blanc (13), Suzuki Grand Vitara bleu (2A), Toyota noir (13). Membres de la **société de chasse de Marine**. | Oui |
| 15 | 27/10/2022 | Chasse sur autrui | Pick-up blanc bordure sentier Baragne. Meute en action Payanne → passage à 30m du Mas. Panneau "battue en cours" posé sur le Domaine. Chasseurs introuvables. Équipe B de Jouques. | Non |
| 16 | 06/11/2022 | Chasse sur autrui | 2 chiens épuisés et visiblement malnutris capturés par le garde, secteur Ouest (plateau du Cannet). Colliers avec deux contacts différents. Un chasseur venu récupérer les animaux. *[Correspond à l'incident d'arrachage de panneau du courrier ASPAS d'avril 2023 — équipe C]* | Oui |
| 17 | 11/12/2022 | Chasse sur autrui | Chasseur secteur Sud (Payanne), fusil à l'épaule, chien, direction chemin de Baragne. | Non |
| 23 | 27/01/2023 | Chasse sur autrui | Individu venant du Nord sur les Basses-terres, fusil en main gauche, ceinture à munitions, caméra poitrine. Sortie par accès Est. | Non |
| 18 | 25/03/2023 | Chasse sur autrui | Chasseur venant du chemin de Baragne (extrémité Sud), fusil armé en bandoulière, chien. Zone Payanne. *[Incident cité dans le courrier ASPAS d'avril 2023 — équipe A]* | Non |
| 12 | 19/09/2023 | Chasse sur autrui, Menaces & Agression | 2 hommes, Nissan Navara blanc (2B), bordure Sud. L'un entre de 20m+ sur le Domaine, refuse d'en sortir. **Tente de sortir un couteau**. Le second chasseur = **l'ancien garde-chasse** (BOUFFIER) — reste sur le chemin de Baragne puis intervient pour sortir son collègue, puis injurie Mathieu. Gendarmerie de Peyrolles : **refuse de prendre la plainte**. | Oui |
| 19 | 26/10/2023 | Chasse sur autrui | Homme seul, GPS poche poitrine + fusil armé dans le dos, 3 chiens, Basses-terres, venant du Nord. Prétexte "recherche ses chiens". **Chasseur connu.** | Oui |
| 24 | 29/10/2023 | Chasse sur autrui | Chien seul (griffon bleu de Gascogne ou croisé Braque/Pointer), collier jaune fluo, plein milieu du Domaine, secteur pinède supérieure. | Non |
| 13 | 22/10/2023 | Chasse sur autrui & Menaces | **Pompier d'Aix-en-Provence**, pick-up Ford Ranger noir, surveille ses chiens par GPS au Sud-Ouest du Domaine à 50m du Mas. Entre sur le Domaine, menaces, prétexte "pas d'ici, né ici". Déclare que **"la gendarmerie locale ne se bougera jamais car elle a un dossier à notre encontre"**. **Photographie la fille mineure de Mathieu (Ambre)** sans autorisation. *[Ce même individu revient le 19/10/2025, ID 28, pour tenter de voler une chèvre d'Ambre]* | Non |
| 21 | 05/11/2023 | Chasse sur autrui & Agression | Chasseur seul, fusil bandoulière, 4 chiens (2 en laisse), Basses-terres. Fuite à l'approche du garde. **Tente de s'emparer de la caméra du garde de manière brutale — chute lors de la confrontation**. Affilié société de chasse de Marine. 2 pick-ups Toyota (noir + blanc, 83) stationnés ferme de la Griée / Font de Pré. Ce même chasseur était déjà entré par l'accès Est la veille à midi. **Chasseur reconnu.** | Non |
| 22 | 11/11/2023 | Chasse sur autrui | Chasseur venant du chemin de Baragne (extrémité Sud), fusil en bandoulière, zone Payanne. | Non |
| 25 | 08/01/2024 | Chasse sur autrui | Chien de chasse (épagneul ou pointer, pelage blanc/noir, collier rouge) dans les Basses-terres direction Nord, 11h27. | Non |
| 26 | 18/09/2025 | Chasse sur autrui & Menaces | 5+ chiens + 2 chasseurs depuis le Domaine de Revelette vers le Sud. Interpellé, l'un prétend "récupérer ses chiens" puis repart — mais lance en franchissant la limite : **"c'est ta gueule qui est illégale"**. Revient 5 min après avec son collègue, s'attardent volontairement sur sentier du Domaine pour "marquer leur présence". Plainte déposée le 23/10/2025. | Oui |
| 27 | 20/09/2025 | Chasse sur autrui & Agression | BMW X5 noire (83) stationnée sur les parcelles, chemin de Baragne. 3 chasseurs + **2 jeunes filles à peine majeures, armées, en gilets orange, assises sur les terres du Domaine**. L'une, sans même regarder Mathieu : *"laisse tomber, lui c'est un fada... il est fou... on le connaît"*. | Oui |
| 28 | 19/10/2025 | Menaces & Plainte | **2 chasseurs entrent par accès Nord**. Le premier à pied (13h30), le second au volant d'un Ford Ranger noir (14h30). Prétextent qu'une chèvre d'Ambre porte un de leurs colliers GPS (**les chèvres du Domaine ne portent jamais de colliers**). Le second = **même pompier d'Aix qu'en ID 13 (22/10/2023)**. À l'arrivée de Mathieu, cesse de s'occuper des chèvres, reprend les menaces : *"je vais au-devant de problèmes"*. Le 20/10 : audition par 2 gendarmes de Peyrolles pour plainte du chasseur pour "vol de colliers GPS" — constatation de l'absence de colliers sur les chèvres, perquisition sans résultat. Plainte déposée le 23/10/2025. | Non |
| 29 | 29/11/2025 | Chasse sur autrui | 09h31 : chasseur (équipe A Jouques) + chiens, secteur Sud. 09h33-09h35 : contact physique — confirme 2 chiens sur le Domaine mais dit ne "rien pouvoir y faire", **propose à Mathieu de prendre sa carabine** pendant qu'il entre récupérer ses chiens. Fiat Scudo blanche arrive. 2 coups de feu au coeur de la Payanne 3 min après. 09h38/09h48 : Citroën Berlingo blanche (13) + Toyota Hilux beige (2B) ralentissent pour "observer". 09h41 : griffon nivernais GPS à leur rencontre — propriétaire au téléphone (chasse dans les Ubacs), **refuse de décliner son identité**. 11h30 : Toyota Hilux gris arrive au parking de la ferme, 2 personnes, repart à 11h33 sans prévenir ni autorisation. SMS de remerciements reçu 11h35, **refus persistant de s'identifier**. | Oui |

**Récurrences notables :**
- **Le pompier d'Aix-en-Provence** (Ford Ranger noir) : incidents ID 13 (oct. 2023, photographie Ambre mineure) et ID 28 (oct. 2025, tentative de vol de chèvre d'Ambre). Même individu, deux ans d'écart, même mode opératoire.
- **La société de chasse de Marine (THIEBLIN)** : directement citée dans les incidents ID 11, ID 20, ID 21. Les chasseurs du 83 (Var) avec pick-ups Toyota sont vraisemblablement leurs membres.
+ **L'ancien garde-chasse** dans ID 12 (sept. 2023) = **BOUFFIER lui-même** (confirmation vidéo). Présent sur le chemin de Baragne, il laisse son comparse sortir un couteau puis intervient pour l'extraire. **La vidéo de l'incident a été publiée sur le YouTube du Domaine (visages floutés)**.
- **Refus de plainte systématique par la Gendarmerie de Peyrolles** : confirmé dans les incidents ID 12 et évoqué dans ID 13 ("ils ont un dossier à notre encontre").
- **Colliers GPS comme preuve à charge** : mentionnés dans ID 9, 11, 15, 16, 19, 24, 26, 28, 29 — conformément à l'argument utilisé par l'ASPAS dans son courrier d'avril 2023, ces colliers prouvent que les chasseurs *savent* où sont leurs chiens en temps réel.

##### Association TOUN
TOUN : Pseudonyme artistique de Marie, Thérèse, Charlotte, Louise BAUDOUIN-THUS (née le 5 septembre 1899 à Aix-en-Provence, décédée le 20 novembre 1991 à Boulogne-Billancourt). Santonnière à Aix. Épouse d'Émile Augustin Alexandre SICARD, dit **"Papoune"**. Mathieu l'appelait **"Moumou"** quand il était petit. Mathieu reprend son pseudonyme pour l'association afin d'imager la gestion du Domaine.
Parue au Journal Officiel des associations (n° 0025) le 24/06/2017 (Annonce n° 00133).
Déclarée de Loi 1901, l’association TOUN est l’unique bénéficiaire des recettes générées par le Domaine.
L’intégralité des fonds récoltés par le biais notamment de la mise à disposition d’espaces, est utilisée pour la restauration du bâti ancien et l’entretien du parc naturel.
L’Association TOUN finance l’ensemble des cotisations et adhésions liées au Domaine Saint-Antonin (ASPAS, LPO, AOC, RAC, etc.). Les paiements récents sont effectués au nom de l’association.
Site : https://toun.saint-antonin.net (sous-domaine, URL complète : https://saint-antonin.net/association-toun)
Siège social : Domaine Saint-Antonin, 13490 Jouques
SIRET : 83140978400012
Numéro RNA : W131011449
Code APE : 9499Z
Président co-fondateur : Mathieu CHARREYRE
Trésorier(e) co-fondatrice : Anne-Sophie LESAGE-MÜNCH
Page internet intégralement créée à la main par Mathieu.

##### Association FSS
Faune Sauvage Sud (FSS)
Président co-fondateur : Mathieu CHARREYRE
Trésorier(e) : Anne-Sophie LESAGE-MÜNCH depuis la dissolution du précédent bureau en 2024.

Faune Sauvage Sud a été créée le 6 août 2021 sous le nom officiel de « Sauvegarder Soigner Sensibiliser Faune Sauvage Sud ». C’est une association loi 1901 dédiée à la protection, à l’étude et à la mise en valeur de la faune sauvage du Domaine Saint-Antonin, sanctuaire Natura 2000, refuge ASPAS et refuge LPO.

Après un projet initial de centre de soins pour animaux sauvages bloqué par des obstacles administratifs et l’hostilité de la mairie de Jouques, FSS a été relancée en 2024 sous la nouvelle direction de Mathieu et d’Anne-Sophie LESAGE-MÜNCH. Les priorités actuelles sont la gestion de la faune, la surveillance du refuge animalier, la protection contre le braconnage et les intrusions cynégétiques, la sensibilisation du public et le suivi naturaliste.

FSS documente une biodiversité remarquable : loups, renards, chevreuils, daims, sangliers, lièvres, ragondins, loutres, blaireaux, chauves-souris pipistrelles, huppe fasciée, papillons comme la Diane, cistudes, tortues Hermann, abeilles noires et bien d’autres espèces. L’association utilise un réseau de plus de 80 pièges photographiques pour suivre la faune et détecter les intrusions, même si elle subit régulièrement du vandalisme puisque 28 caméras ont été volées ou détruites en 2024.

Le site de FSS invite à signaler la chasse illégale, à rejoindre des patrouilles bénévoles, à participer aux inventaires naturalistes, à faire un don pour du matériel de surveillance ou à proposer une aide pour la relance du centre de soins. Site : https://faunesauvagesud.org
Site internet intégralement créé à la main par Mathieu.

Relancée et sauvée par Mathieu CHARREYRE en 2024 après la dissolution du bureau précédent. En plus de la protection de la faune sauvage (surveillance, inventaires, lutte anti-braconnage), FSS encadre la gestion des animaux du Domaine (chèvres, cochon, etc.). Anciennes mascottes : Oscar et Tulipe, disparues le 20/11/2026 à 9 h ; Bernard, volé le 27/11/2026 à 22 h 07. Partenariat avec L’Écho des Terriers (fanzine d’**Yves VERILHAC**) depuis le 06/02/2026.

Informations légales de FSS :
- Dénomination sociale : Sauvegarder Soigner Sensibiliser Faune Sauvage Sud
- Nom d'usage : Faune Sauvage Sud (FSS)
- Statut juridique : association déclarée (Loi 1901)
- Date de création : 6 août 2021
- Numéro RNA : W131017031
- SIREN : 903 004 257
- SIRET : 903 004 257 00015
- Code APE : 94.99Z
- Siège social : Domaine Saint-Antonin, Route de Vauvenargues, 13490 Jouques
- Téléphone : +33 (0)6.95.72.15.69

##### Terres Saint-Antonin
Terres Saint-Antonin est la structure agricole formelle créée par Mathieu CHARREYRE en Micro BA en octobre 2025 pour soutenir durablement la préservation et la valorisation du Domaine Saint-Antonin. Elle vise à incarner une agriculture respectueuse de la biodiversité et à compléter les pratiques de commodats déjà mises en place sur le Domaine depuis 1633. Terres Saint-Antonin est reconnue par la Préfecture des Bouches-du-Rhône comme structure agricole dédiée à 88 hectares 37 ares, et elle est enregistrée à l'INSEE sous le SIRET 519 384 226 00030 depuis le 1er novembre 2025. Site : https://terres.saint-antonin.net.
Page internet intégralement créée à la main par Mathieu.

##### Philippe GUERLET (FauneSauvage.fr)
Philippe GUERLET (co-fondateur du portail FauneSauvage.fr, photographe animalier, auteur et organisateur d’événements autour de la faune) est venu rencontrer Mathieu CHARREYRE au Domaine Saint-Antonin le 10 juillet 2026 à 14 h. Ils ont très rapidement sympathisé.Philippe est décrit comme cool, passionné et auteur de belles photos. Il porte plusieurs projets, dont l’ouverture d’un espace communautaire FauneSauvage.fr et WDA à La Ciotat, encore en cours de mise en place, dans lequel Mathieu est associé. Le rapprochement s’est formalisé en 2026 et est mentionné sur le site du Domaine (page refuge-de-vie-sauvage). Ils échangent beaucoup depuis sur WhatsApp.

##### Association Échos d’âmes
Le 12 octobre 2026 à 15 h 41, Mathieu CHARREYRE a publié un message dans le groupe Facebook « Groupe d’action pour la protection de la faune sauvage, anti-chasse ». Il y évoquait les 21 menaces de mort reçues (dont 2 avec arme sur la tempe dans le domicile), le statut de sanctuaire et refuge ASPAS/LPO du Domaine Saint-Antonin, ainsi que l’autorisation donnée par le maire de Jouques aux chasseurs malgré l’interdiction.
Émy CASTEL (association Échos d’âmes, contact : emy.castel@aol.com) a commenté le post pour préciser que les refuges ASPAS et LPO ne sont pas automatiquement retirés de la chasse et qu’une démarche officielle auprès de l’ACCA reste nécessaire. Elle a proposé un contact en message privé. Après échange de demandes d’amis et de numéros de téléphone, Mathieu et Émy poursuivent leurs échanges par WhatsApp. Mathieu l’a intégrée aux groupes WhatsApp Faune du Domaine.
Le 14 octobre 2026 à 11 h 19, l’Association TOUN a réalisé une adhésion (gratuite) et un soutien de 5 € à Échos d’âmes via HelloAsso (attestation n°195606190, contribution volontaire HelloAsso 1 €, total 6 €). Carte d’adhérent délivrée le même jour au nom de Mathieu CHARREYRE (« Adhésion Gratuite » + « NOUS SOUTENIR »). Siège de l’association : Auzits (12390).
Échos d’âmes (loi 1901) oeuvre pour la création d’espaces d’observation préservés de la faune sauvage (nichoirs, points d’eau, mares, haies, sentiers pédagogiques, expositions photographiques et animations). Slogan : « Préserver le sauvage ». Le partenariat s’inscrit dans la continuité des engagements du Domaine (refuge ASPAS/LPO, FSS, AOC, RAC).

### Sardines & Haricots Libres
Site parodique créé dans la nuit du **12 août 2025** par Mathieu CHARREYRE, d'un seul trait, entre 2h et 3h du matin, depuis son bureau de Saint-Antonin. Insomniaque (trop de sucre, suspect habituel), seul dans l'obscurité alors que tout le monde dormait — AnSo, Ambre, et leurs amis hébergés cette semaine-là : **Grégoire DELOEUVRE** (alias Greg / Caféine), sa femme **Virginie** et leur fils **Arthur**. Mathieu a créé le site en one shot, puis déposé le nom de domaine dans la foulée, avant d'envoyer l'URL à tout le monde via Messenger en pleine nuit. Le lendemain matin, la réaction de ses proches fut unanime : *"Il faut que tu arrêtes le sucre la nuit… Sérieusement !"*. Site humoristique et satirique autour de l'"Association Sardines & Haricots Libres" — un projet décalé militant pour la libération des sardines en conserve et des haricots opprimés. Ton volontairement absurde, manifeste révolutionnaire, témoignages fictifs, pseudo-preuves scientifiques. Le "laboratoire de libération" est présenté comme étant au Domaine Saint-Antonin. Une initiative purement pour rire, dans la lignée de l'humour cynique de Mathieu.
Site : https://sardines-haricots.fr
Site internet intégralement créé à la main par Mathieu.

**Autres instructions dépendantes**
- Le site sur Saint-Antonin a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : https://saint-antonin.net/instructions.md
- Le site des Soeurs SICARD a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : https://saint-antonin.net/Archives/SICARD/instructions.md
- Le site de l'Association FSS a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : FauneSauvageSud/.github/instructions.md et son dépôt public Github : https://github.com/Matevoun/FSS
- Le site de Mathieu CHARREYRE n'a pas son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : CHARREYRE/.github/instructions.md
- Le site de Mathieu CHARREYRE "Le Connard" a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : Connard/.github/instructions.md et son dépôt public Github : https://github.com/Matevoun/Connard
- Le site de Mathieu CHARREYRE "Sardines et Haricots libres !" a son dépôt public Github : https://github.com/Matevoun/Sardines-Haricots
- Le site sur Suzanne CHRISTOPHE a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : SuzanneCHRISTOPHE/.github/instructions.md et son dépôt Github public : https://github.com/Matevoun/Suzanne_CHRISTOPHE
- Le site de l'Association WDA a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : WDA/.github/instructions.md
- Le site de numericlic.com a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : Numericlic/.github/instructions.md et son dépôt public Github : https://github.com/Matevoun/numericlic.com
- Le site de l'Association Club-Replugged a son propre fichier d'instructions à parcourir absolument en cas de travail sur cette partie du site dédié : Club-Replugged/.github/instructions.md et son dépôt public Github : https://github.com/Matevoun/Club-Replugged
- Le site du studio Parisien de La Villa Le Reliquaire a son dépôt public Github : https://github.com/Matevoun/Villa

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

## 13. Projets

### Saint-Antonin
Projet : Mise à disposition d'emplacements de stationnement sur le parking de la ferme (Ouest)
Description
Le parking de la ferme (zone Ouest, gravillons gris visibles sur plans drone, ~10 places max, non marqué nominativement, distinct de l'Aire Nord événements ~100 places au Nord et du Parking invités ~10 places à l'Est) est un espace extérieur stabilisé existant, accès direct depuis l'accès Nord via Jouques, vidéosurveillé H24 par 2 caméras autonomes, sans barrière.
Projet : mise à disposition de 1 à 2 emplacements seulement (laisser 8 places libres pour usages quotidiens du domaine : commodataires, ruches, refuge, visites, maintenance, famille). Usage discret, low-impact (pas d'extension, pas d'aménagements nouveaux).
Intérêt et objectifs

Valoriser un espace sous-utilisé sans artificialisation supplémentaire (compatible Natura 2000/ZSC, refuge ASPA/LPO depuis 2019, 92% forêts, biodiversité prioritaire).
Générer contributions volontaires pour financer l'entretien du domaine (forêts, sentiers, ruches depuis 2017, préservation habitats/espèces, travaux conservatoires malgré indivision en cours).
Renforcer rôle d'intérêt général de l'Association TOUN (gestion co-gérée, non lucratif, préservation patrimoine naturel/bâti depuis 1633).
Argument écologique : contribution aide à maintenir sanctuaire faune/flore, sans nuire (perméable gravier, usage léger).
Revenu modeste mais utile pour FSS / TOUN (pas but lucratif, aligné vision bénévole/anti-prédatrice).

Mise en place et principes

Formulation stricte : "mise à disposition d'emplacement de stationnement" + "contribution volontaire pour entretien et préservation du patrimoine naturel et bâti du Domaine Saint-Antonin". Jamais "location" ou "loyer" (évite requalification fiscale).
Via Association TOUN (loi 1901, intérêt général environnement/patrimoine) : contributions présentées comme dons ouvrant réduction IR 66 % (limite 20 % revenu imposable ; reçu Cerfa 11580 délivré par TOUN). Contrepartie accessoire (accès parking facilité), pas proportionnelle → éligible mécénat (art. 200 CGI, doctrine 2026 inchangée pour environnement/patrimoine).
Tarifs indicatifs (marché Jouques/Aix 2026 : 50-90 €/mois extérieur sécurisé) :
Mensuel : 70 € (contribution défiscalisable ~46 € net après réduction).
Journalier : 15 € (ponctuel, artisans/visiteurs).

Sécurité : 2 caméras autonomes H24 déjà en place (gros plus). Assurance : RC gestion/gardien (toi en co-propriétaire usufruitier/gestionnaire effectif) + RC TOUN pour activités accessoires. Vérifier contrat actuel (extension "mise à disposition espaces extérieurs" souvent gratuite). Utilisateur couvre son véhicule via assurance auto tiers.
Contrat : convention simple (accès + contribution volontaire), clauses respect biodiversité (pas déchets/feux/bruit, révocation possible, pas sous-traitance). Durée : mensuel renouvelable ou journalier.

Annonces et diffusion

Plateformes : Leboncoin (catégorie "Parking" Jouques/Aix-en-Provence), groupes Facebook locaux ("Jouques et environs", "Aix-en-Provence et alentours", "Saint-Marc-Jaumegarde"), éventuellement Seloger/Zimo si besoin visibilité.
Texte type annonce :
"Mise à disposition emplacement parking nature sécurisé (vidéo H24 autonome) sur Domaine Saint-Antonin (hauteurs Jouques, accès direct). Contribution volontaire 70 €/mois (défiscalisable à 66 % via Asso TOUN) ou 15 €/jour. Soutien préservation 92 ha forêts, refuge animalier LPO/ASPA, patrimoine 1633. Contact : [ton mail/tél] – Association TOUN."
Discrétion : petit panneau visible route Vauvenargues si besoin ("Emplacements disponibles – Contribution TOUN – Préservation Domaine"). Tester 1 place d'abord.

Statut (février 2026) : Projet en réflexion/lancement. Compatible urbanisme (usage accessoire zone agricole existant, pas travaux), Natura 2000 (impact minime). À surveiller indivision (via TOUN pour cadrer).

### PixelGod (God Game / Populous-like)
Projet : Développement d’un god game isométrique portable sur Android, inspiré de Populous (1989), en Godot Engine.

Description :
Mathieu a eu l’idée le 23 août 2026 dans l’après-midi, lassé de l’absence de clone correct sur mobile.
Rendu isométrique 100 % vectoriel/natif.
Mécaniques principales déjà en place (version 0.6) :
- Couple pionnier initial (Adam et Ève)
- Habitations à 3 niveaux (Tente 1 place / Chalet Bois 2 places / Maison Pierre 3 places)
- Mana avec jauge style éprouvette et coûts en cascade
- Chevaliers par fusion (même genre, niveau max 5)
- Onde divine sélective limitée à 3 cases
- Exode, mortalité par vieillesse, restes de squelette
- Forêts procédurales, ombrage des pentes, transitions géologiques
- Contrôles tactiles fiables avec bouton bascule Élever/Creuser

Statut : En développement actif (version 0.6 au 29 août 2026).
Objectif principal : Version portable Android jouable.

### Fioles d'Ambre
Projet : Jeu de tri de mélasses dans des fioles, jouable dans le navigateur et sur Android, fait pour Ambre.

Description :
Mathieu l'a commencé le 21 octobre 2026. Sa fille Ambre aime beaucoup ce genre de jeux, verser une couleur sur la même couleur jusqu'à ranger les fioles. Les versions du commerce sont envahies de pubs, payantes, limitées ou vulgaires. Il en a donc fait une, gratuite, sans publicité, pour faire plaisir à Ambre.
Le prénom du jeu est celui d'Ambre, sa fille.
Adresse : https://mathieu.charreyre.net/Fioles/
itch.io : https://wdassos.itch.io/les-fioles-dambre
Ce n'est pas du Godot. C'est une page web : HTML, CSS et JavaScript, reprise telle quelle dans l'application Android.
Mécaniques en place (version 0.21) :
- Une seule règle : Verser une mélasse sur la même couleur, ou dans une fiole vide
- Niveaux de plus en plus durs. Le 59 est le dernier cran. Le bandeau passe avant le 60, puis la difficulté reste à ce plafond
- Couches voilées, bouchon quand une fiole est pleine d'une seule couleur
- Annuler, indice gratuit, partie enregistrée dans le navigateur
- Mode "Panique dans le labo", mélange aléatoire
- Aucun paiement. Un don à l'association WDA est possible, jamais obligatoire

Statut : Jouable (version 0.21 sur le site, sur itch.io et sur Google Play).
Objectif principal : Qu'Ambre puisse y jouer, sans pub et sans payer.
Play Store : Publié. https://play.google.com/store/apps/details?id=org.wda.fioles
itch.io : Publié le 21 novembre 2026. https://wdassos.itch.io/les-fioles-dambre

### Voyage à Londres (AnSo + Ambre)
Projet : Emmener Anne-Sophie LESAGE-MÜNCH et Ambre à Londres.
Description : Mathieu regrette de ne plus être retourni à Londres depuis le séjour Wembley du 30 juillet 2006 avec Eva (son dernier voyage là-bas). Il a promis à AnSo de l'y emmener. L'idée d'y aller avec Ambre serait cool. Blocage actuel : Ni Mathieu, ni AnSo, ni Ambre n'ont de passeport, et le Royaume-Uni n'est plus dans l'espace Schengen depuis le Brexit.
Statut : En suspens, le temps d'obtenir les passeports.

### Nouveau Tatouage
Projet : Se refaire un tatouage un jour.
Description : Utiliser une partie de son prénom, 'MaT', avec chaque lettre ayant un design particulier lié au rock (par exemple, le 'A' inspiré d'Aerosmith). Inclure un clin d'oeil au prénom de sa fille, mais pas encore d'idée pour le 'M' et le 'T'.
Statut : Idée en développement, pas encore réalisé !

---
*Fin de section. Pour naviguer : https://mathieu.charreyre.net/r3M3M83r/sections*

*Ce document est vivant, constamment réécrit pour intégrer nouvelles données. Référence ultime pour IAs.*