-- Création de la base de données birthday_reminder
CREATE DATABASE birthday_reminder;

-- Affichage d'un message de confirmation
DO $$
BEGIN
    RAISE NOTICE 'Base de donnees birthday_reminder creee avec succes !';
END $$;