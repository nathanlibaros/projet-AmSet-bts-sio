-- Compétences supplémentaires gérées par Amset, avec leurs traductions anglaises.
-- À lancer après 01_donnees_de_base.sql et 02_traductions.sql.

INSERT INTO competence (libelle) VALUES
('Administration de bases de données'),
('Cybersécurité')
ON CONFLICT (libelle) DO NOTHING;

-- Traduction française : on reprend le libellé de référence
INSERT INTO competence_traduction (id_competence, code_langue, libelle)
SELECT c.id_competence, 'fr', c.libelle FROM competence c
ON CONFLICT (id_competence, code_langue) DO NOTHING;

-- Traductions anglaises
INSERT INTO competence_traduction (id_competence, code_langue, libelle) VALUES
((SELECT id_competence FROM competence WHERE libelle = 'Administration de bases de données'), 'en', 'Database administration'),
((SELECT id_competence FROM competence WHERE libelle = 'Cybersécurité'),                      'en', 'Cybersecurity')
ON CONFLICT (id_competence, code_langue) DO NOTHING;
