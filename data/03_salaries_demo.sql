-- 6 salariés supplémentaires (noms de personnages de films et d'animes).
-- À lancer dans pgAdmin, Query Tool sur la base du projet.

INSERT INTO salarie (nom, prenom, civilite, email, telephone, adresse, code_postal, ville, id_site) VALUES
('Spiegel',  'Spike',  'Monsieur', 'spike.spiegel@amset.fr',   '0611223344',    '7 rue du Bessin',        '75012', 'Paris',      (SELECT id_site FROM site WHERE nom_site = 'Paris')),
('Kusanagi', 'Motoko', 'Madame',   'motoko.kusanagi@amset.es', '+34611223344',  'Calle Serrano 14',       '28001', 'Madrid',     (SELECT id_site FROM site WHERE nom_site = 'Madrid')),
('Anderson', 'Thomas', 'Monsieur', 'thomas.anderson@amset.ca', '+15145550199',  '55 avenue du Parc',      'H2W 1J6','Montréal',  (SELECT id_site FROM site WHERE nom_site = 'Montréal')),
('Connor',   'Sarah',  'Madame',   'sarah.connor@amset.ma',    '+212611223344', '21 rue Ibn Batouta',     '20250', 'Casablanca', (SELECT id_site FROM site WHERE nom_site = 'Casablanca')),
('McFly',    'Marty',  'Monsieur', 'marty.mcfly@amset.fr',     '0655667788',    '3 place de la Bastille', '75011', 'Paris',      (SELECT id_site FROM site WHERE nom_site = 'Paris')),
('Ripley',   'Ellen',  'Madame',   'ellen.ripley@amset.es',    '+34655667788',  'Gran Via 42',            '28013', 'Madrid',     (SELECT id_site FROM site WHERE nom_site = 'Madrid'));

-- Compétences de chacun
INSERT INTO posseder (id_salarie, id_competence) VALUES
((SELECT id_salarie FROM salarie WHERE email = 'spike.spiegel@amset.fr'),   (SELECT id_competence FROM competence WHERE libelle = 'Développement web')),
((SELECT id_salarie FROM salarie WHERE email = 'spike.spiegel@amset.fr'),   (SELECT id_competence FROM competence WHERE libelle = 'Intégration d''applications')),
((SELECT id_salarie FROM salarie WHERE email = 'motoko.kusanagi@amset.es'), (SELECT id_competence FROM competence WHERE libelle = 'Administration système et réseau')),
((SELECT id_salarie FROM salarie WHERE email = 'motoko.kusanagi@amset.es'), (SELECT id_competence FROM competence WHERE libelle = 'Développement objet')),
((SELECT id_salarie FROM salarie WHERE email = 'thomas.anderson@amset.ca'), (SELECT id_competence FROM competence WHERE libelle = 'Développement objet')),
((SELECT id_salarie FROM salarie WHERE email = 'thomas.anderson@amset.ca'), (SELECT id_competence FROM competence WHERE libelle = 'Conception d''application')),
((SELECT id_salarie FROM salarie WHERE email = 'sarah.connor@amset.ma'),    (SELECT id_competence FROM competence WHERE libelle = 'Administration système et réseau')),
((SELECT id_salarie FROM salarie WHERE email = 'marty.mcfly@amset.fr'),     (SELECT id_competence FROM competence WHERE libelle = 'Développement web')),
((SELECT id_salarie FROM salarie WHERE email = 'marty.mcfly@amset.fr'),     (SELECT id_competence FROM competence WHERE libelle = 'Conception d''application')),
((SELECT id_salarie FROM salarie WHERE email = 'ellen.ripley@amset.es'),    (SELECT id_competence FROM competence WHERE libelle = 'Intégration d''applications')),
((SELECT id_salarie FROM salarie WHERE email = 'ellen.ripley@amset.es'),    (SELECT id_competence FROM competence WHERE libelle = 'Développement objet'));
