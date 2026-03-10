-- Supprimer les données existantes pour permettre des insertions propres
DELETE FROM birthdays;

-- Réinitialiser la séquence à 1
ALTER SEQUENCE birthdays_id_seq RESTART WITH 1;

-- Insérer les données de test
INSERT INTO birthdays (nom, prenom, date_de_naissance) VALUES
-- Test: anniversaire AUJOURD'HUI (20 février)
('Remond', 'Adrien', '1999-02-20'),

-- Test: anniversaire DEMAIN (21 février)
('Remond', 'Corentin', '1999-02-21'),

-- Test: anniversaire dans 7 JOURS (27 février)
('Dupont', 'Marie', '1990-02-27'),

-- Test: anniversaire dans le MOIS mais pas encore passé (10 mars)
('Martin', 'Sophie', '1985-03-10'),

-- Test: anniversaire déjà passé ce mois-ci (18 février)
('Remond', 'Arthur', '1999-02-18');

-- Affichage d'un message de confirmation
DO $$
BEGIN
    RAISE NOTICE 'Donnees de test inserees avec succes !';
END $$;