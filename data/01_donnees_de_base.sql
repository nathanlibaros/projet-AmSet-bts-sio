-- Données indispensables au fonctionnement de l'application :
-- les 4 sites d'Amset et les 5 compétences gérées.
-- À lancer après "php bin/console doctrine:migrations:migrate".

INSERT INTO site (nom_site) VALUES
('Paris'), ('Madrid'), ('Montréal'), ('Casablanca')
ON CONFLICT (nom_site) DO NOTHING;

INSERT INTO competence (libelle) VALUES
('Développement objet'),
('Administration système et réseau'),
('Conception d''application'),
('Intégration d''applications'),
('Développement web')
ON CONFLICT (libelle) DO NOTHING;

-- Quelques salariés pour démarrer
INSERT INTO salarie (nom, prenom, civilite, email, telephone, adresse, code_postal, ville, id_site) VALUES
('Bernard',   'Julien',  'Monsieur', 'julien.bernard@amset.fr',   '0612345678',    '12 rue des Lilas',         '75011',   'Paris',      (SELECT id_site FROM site WHERE nom_site = 'Paris')),
('Lopez',     'Carmen',  'Madame',   'carmen.lopez@amset.es',     '+34612345678',  'Calle Mayor 5',            '28013',   'Madrid',     (SELECT id_site FROM site WHERE nom_site = 'Madrid')),
('Tremblay',  'Olivier', 'Monsieur', 'olivier.tremblay@amset.ca', '+15145550123',  '200 rue Sainte-Catherine', 'H2X 1K4', 'Montréal',   (SELECT id_site FROM site WHERE nom_site = 'Montréal')),
('El Amrani', 'Salma',   'Madame',   'salma.elamrani@amset.ma',   '+212612345678', '8 boulevard Anfa',         '20000',   'Casablanca', (SELECT id_site FROM site WHERE nom_site = 'Casablanca'))
ON CONFLICT (email) DO NOTHING;

INSERT INTO posseder (id_salarie, id_competence) VALUES
((SELECT id_salarie FROM salarie WHERE email = 'julien.bernard@amset.fr'),   (SELECT id_competence FROM competence WHERE libelle = 'Développement objet')),
((SELECT id_salarie FROM salarie WHERE email = 'julien.bernard@amset.fr'),   (SELECT id_competence FROM competence WHERE libelle = 'Développement web')),
((SELECT id_salarie FROM salarie WHERE email = 'carmen.lopez@amset.es'),     (SELECT id_competence FROM competence WHERE libelle = 'Conception d''application')),
((SELECT id_salarie FROM salarie WHERE email = 'olivier.tremblay@amset.ca'), (SELECT id_competence FROM competence WHERE libelle = 'Administration système et réseau')),
((SELECT id_salarie FROM salarie WHERE email = 'salma.elamrani@amset.ma'),   (SELECT id_competence FROM competence WHERE libelle = 'Intégration d''applications')),
((SELECT id_salarie FROM salarie WHERE email = 'salma.elamrani@amset.ma'),   (SELECT id_competence FROM competence WHERE libelle = 'Développement web'))
ON CONFLICT (id_salarie, id_competence) DO NOTHING;
