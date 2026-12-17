SET NAMES utf8mb4;

INSERT INTO specialty (id_specialty, name) VALUES
(1, 'Développement Web'),
(2, 'Création / Design'),
(3, 'Marketing Digital');

INSERT INTO skill (id_skill, name) VALUES
(1, 'HTML / CSS'), (2, 'JavaScript'), (3, 'PHP'), (4, 'SQL'),
(5, 'Intégration responsive'), (6, 'Maquettage'), (7, 'Identité visuelle'), (8, 'Montage vidéo'),
(9, 'Illustration'), (10, 'SEO'), (11, 'Rédaction web'), (12, 'Gestion des réseaux sociaux'),
(13, 'Publicité en ligne'), (14, 'React'), (15, 'Git'), (16, 'Accessibilité web'),
(17, 'UX research'), (18, 'Motion design'), (19, 'Photographie'), (20, 'Emailing'),
(21, 'Stratégie de contenu');

INSERT INTO software (id_software, name) VALUES
(1, 'VS Code'), (2, 'Docker'), (3, 'phpMyAdmin'), (4, 'GitHub Desktop'),
(5, 'Figma'), (6, 'Photoshop'), (7, 'Illustrator'), (8, 'Premiere Pro'),
(9, 'Google Analytics'), (10, 'Meta Business Suite'), (11, 'Canva'), (12, 'WordPress'),
(13, 'After Effects'), (14, 'Notion'), (15, 'Trello'), (16, 'InDesign'),
(17, 'Blender'), (18, 'Mailchimp'), (19, 'Google Ads'), (20, 'Lightroom'),
(21, 'Postman');

INSERT INTO student (id_student, last_name, first_name, email, phone, photo, job_title, tagline, level, contract_type, portfolio_url, id_specialty) VALUES
(1, 'Martel', 'Lucas', 'lucas.martel@example.com', '06 39 98 00 01', 'lucas-martel.png', 'Développeur back-end', 'J''aime quand tout fonctionne, surtout ce qu''on ne voit pas. Bases de données propres, API bien rangées et code lisible : je construis les fondations solides sur lesquelles votre site pourra grandir.', 'B2', 'apprenticeship', 'https://example.com/lucas-martel', 1),
(2, 'Benali', 'Karim', 'karim.benali@example.com', '06 39 98 00 02', 'karim-benali.png', 'Intégrateur web', 'Je transforme vos maquettes en pages propres, rapides et lisibles sur tous les écrans. Attentif aux détails comme à l''accessibilité, j''aime voir un design prendre vie ligne après ligne.', 'B1', 'internship', 'https://example.com/karim-benali', 1),
(3, 'Caron', 'Théo', 'theo.caron@example.com', '06 39 98 00 03', 'theo-caron.png', 'Développeur full stack', 'Du bouton à la base de données, je m''occupe de tout. Déjà à mon compte pour des artisans du coin, je sais écouter un besoin, proposer une solution simple et la livrer dans les temps.', 'B2', 'both', 'https://example.com/theo-caron', 1),
(4, 'Nguyen', 'Minh', 'minh.nguyen@example.com', '06 39 98 00 04', 'minh-nguyen.png', 'Développeur front-end', 'Un bon site, c''est celui qu''on utilise sans y penser. Je soigne les animations, les petits détails et la fluidité pour que vos visiteurs se sentent bien dès la première seconde.', 'B1', 'apprenticeship', 'https://example.com/minh-nguyen', 1),
(5, 'Roussel', 'Camille', 'camille.roussel@example.com', '06 39 98 00 05', 'camille-roussel.png', 'Designer UI', 'Je dessine des interfaces simples pour des besoins compliqués. Entretiens, parcours utilisateurs, prototypes Figma : je pars toujours de vos utilisateurs avant de choisir la moindre couleur.', 'B2', 'apprenticeship', 'https://example.com/camille-roussel', 2),
(6, 'Diallo', 'Aïssata', 'aissata.diallo@example.com', '06 39 98 00 06', 'aissata-diallo.png', 'Monteuse vidéo', 'Donnez-moi vos rushs, je vous rends une histoire. Montage, étalonnage, sous-titres et petites animations : des vidéos courtes et rythmées, pensées pour être regardées jusqu''au bout.', 'B1', 'internship', 'https://example.com/aissata-diallo', 2),
(7, 'Lefort', 'Jade', 'jade.lefort@example.com', '06 39 98 00 07', 'jade-lefort.png', 'Graphiste', 'Une marque se reconnaît avant même de lire son nom. Logo, charte graphique, affiches ou packaging : je construis des identités cohérentes qui donnent envie d''en savoir plus.', 'B2', 'internship', 'https://example.com/jade-lefort', 2),
(8, 'Moreira', 'Léa', 'lea.moreira@example.com', '06 39 98 00 08', 'lea-moreira.png', 'Illustratrice', 'Un carnet, un stylo et vos idées prennent forme. Du croquis à la version numérique, je crée des illustrations, des mascottes et des personnages qui racontent quelque chose de vous.', 'B1', 'both', 'https://example.com/lea-moreira', 2),
(9, 'Garnier', 'Maxime', 'maxime.garnier@example.com', '06 39 98 00 09', 'maxime-garnier.png', 'Social media manager', 'Je fais parler de vous, et surtout je fais répondre les gens. Calendrier éditorial, tournages, stories et analyse des chiffres : je fais vivre vos réseaux avec un ton qui vous ressemble.', 'B2', 'both', 'https://example.com/maxime-garnier', 3),
(10, 'Haddad', 'Yanis', 'yanis.haddad@example.com', '06 39 98 00 10', 'yanis-haddad.png', 'Rédacteur web', 'Des mots clairs, et des clients qui vous trouvent. J''écris des pages, des articles et des newsletters optimisés pour Google, sans oublier qu''ils sont lus par de vrais humains.', 'B1', 'internship', 'https://example.com/yanis-haddad', 3),
(11, 'Petit', 'Romain', 'romain.petit@example.com', '06 39 98 00 11', 'romain-petit.png', 'Chargé d''acquisition', 'Chaque euro de publicité doit servir à quelque chose. Je lance, je mesure et j''ajuste vos campagnes Google et Meta jusqu''à trouver ce qui fait vraiment venir vos clients.', 'B2', 'apprenticeship', 'https://example.com/romain-petit', 3),
(12, 'Kowalski', 'Nathan', 'nathan.kowalski@example.com', '06 39 98 00 12', 'nathan-kowalski.png', 'Community manager', 'Curieux, réactif et toujours une idée de post d''avance. Je suis les tendances, j''adore créer du contenu et je réponds à votre communauté comme si c''était la mienne.', 'B1', 'apprenticeship', 'https://example.com/nathan-kowalski', 3);

INSERT INTO experience (poste, status, company, city, start_date, end_date, description, id_student) VALUES
('Développeur PHP', 'Stage', 'Atelier Pixel', 'Amiens', '2026-04-07', '2026-06-12', 'Création d''un espace client en PHP et MySQL.', 1),
('Développeur web freelance', 'Entrepreneur individuel', 'Théo Caron Web', 'Compiègne', '2026-01-05', NULL, 'Création de sites vitrines pour des artisans.', 3),
('Designer UI', 'Stage', 'Studio Nord', 'Lille', '2026-04-07', '2026-06-12', 'Refonte des écrans d''une application de réservation.', 5),
('Monteuse vidéo', 'Bénévolat', 'Ciné Quartier', 'Beauvais', '2025-09-15', NULL, 'Montage des vidéos de présentation des événements.', 6),
('Graphiste print', 'Stage', 'Imprimerie du Parc', 'Amiens', '2026-05-04', '2026-06-26', 'Création d''affiches, de flyers et de logos.', 7),
('Illustratrice freelance', 'Entrepreneur individuel', 'Moreira Illustration', 'Compiègne', '2026-03-01', NULL, 'Illustrations sur commande pour des particuliers.', 8),
('Social media manager', 'Stage', 'Maison Verte', 'Rouen', '2026-04-07', '2026-06-12', 'Planning et animation des comptes Instagram et TikTok.', 9),
('Vendeur', 'CDD', 'Boutique Léonie', 'Amiens', '2025-07-01', '2025-08-31', 'Vente en magasin et rédaction des fiches produits.', 11),
('Assistant webmarketing', 'Stage', 'Agence Horizon', 'Paris', '2026-04-07', '2026-06-12', 'Suivi de campagnes publicitaires et rapports de résultats.', 11),
('Community manager', 'Bénévolat', 'Club de basket local', 'Creil', '2025-10-01', NULL, 'Gestion des réseaux sociaux du club.', 12);

INSERT INTO education (degree_name, school, city, start_date, end_date, id_student) VALUES
('Bachelor Développement d''IA et Data', 'La Manu', 'Compiègne', '2025-09-01', NULL, 1),
('Bachelor Développement d''IA et Data', 'La Manu', 'Compiègne', '2026-09-01', NULL, 2),
('Bachelor Développement d''IA et Data', 'La Manu', 'Compiègne', '2025-09-01', NULL, 3),
('Bachelor Développement d''IA et Data', 'La Manu', 'Compiègne', '2026-09-01', NULL, 4),
('Bachelor Création numérique et web design', 'La Manu', 'Compiègne', '2025-09-01', NULL, 5),
('Bachelor Création numérique et web design', 'La Manu', 'Compiègne', '2026-09-01', NULL, 6),
('Bachelor Création numérique et web design', 'La Manu', 'Compiègne', '2025-09-01', NULL, 7),
('Bachelor Création numérique et web design', 'La Manu', 'Compiègne', '2026-09-01', NULL, 8),
('Bachelor Marketing digital, communication et stratégie commerciale', 'La Manu', 'Compiègne', '2025-09-01', NULL, 9),
('Bachelor Marketing digital, communication et stratégie commerciale', 'La Manu', 'Compiègne', '2026-09-01', NULL, 10),
('Bachelor Marketing digital, communication et stratégie commerciale', 'La Manu', 'Compiègne', '2025-09-01', NULL, 11),
('Bachelor Marketing digital, communication et stratégie commerciale', 'La Manu', 'Compiègne', '2026-09-01', NULL, 12);

INSERT INTO student_skill (id_student, id_skill) VALUES
(1, 3), (1, 4), (1, 2), (1, 15), (1, 1),
(2, 1), (2, 5), (2, 2), (2, 16), (2, 15), (2, 6),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 14), (3, 15), (3, 5),
(4, 1), (4, 2), (4, 5), (4, 14), (4, 16), (4, 6),
(5, 6), (5, 7), (5, 17), (5, 1), (5, 16), (5, 18),
(6, 8), (6, 18), (6, 19), (6, 7),
(7, 7), (7, 9), (7, 6), (7, 19), (7, 18),
(8, 9), (8, 7), (8, 18), (8, 6),
(9, 12), (9, 11), (9, 8), (9, 21), (9, 19), (9, 13),
(10, 11), (10, 10), (10, 21), (10, 20),
(11, 13), (11, 10), (11, 12), (11, 20), (11, 21),
(12, 12), (12, 11), (12, 19), (12, 21), (12, 8);

INSERT INTO student_software (id_student, id_software) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 21), (1, 14),
(2, 1), (2, 5), (2, 12), (2, 4), (2, 14),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 21), (3, 15), (3, 12),
(4, 1), (4, 4), (4, 5), (4, 6), (4, 14),
(5, 5), (5, 6), (5, 7), (5, 14), (5, 13),
(6, 8), (6, 13), (6, 6), (6, 20), (6, 11),
(7, 6), (7, 7), (7, 16), (7, 5), (7, 20),
(8, 7), (8, 6), (8, 17), (8, 11), (8, 13),
(9, 10), (9, 11), (9, 8), (9, 14), (9, 9),
(10, 12), (10, 9), (10, 14), (10, 18), (10, 11),
(11, 9), (11, 10), (11, 19), (11, 18), (11, 15),
(12, 10), (12, 11), (12, 8), (12, 14), (12, 20);
