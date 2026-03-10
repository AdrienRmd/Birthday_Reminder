-- Supprimer la table existante si elle existe (pour permettre les modifications)
DROP TABLE IF EXISTS birthdays;

-- Création de la table birthdays dans la base de données birthday_reminder
CREATE TABLE birthdays (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_de_naissance DATE NOT NULL
);

-- Créer un index sur les dates pour optimiser les recherches
CREATE INDEX idx_birthdays_date_naissance ON birthdays(EXTRACT(MONTH FROM date_de_naissance), EXTRACT(DAY FROM date_de_naissance));

-- Affichage d'un message de confirmation
DO $$
BEGIN
    RAISE NOTICE 'Table birthdays et index crees avec succes !';
END $$;