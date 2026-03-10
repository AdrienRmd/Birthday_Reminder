# Birthday Reminder

## Descritpion

Une application PHP qui envoie des notification SMS pour les anniversaire via l'API Free Mobile.

## Prérequis

- PHP 8.0+
- PostgreSQL
- Compte Free Mobile (pour l'API SMS)

## Instalation

1. Cloner le repository pour la base de donnée
2. Copier '.env.example' vers '.env' et le completer celon le typage, voir 'configuration'
3. Exécuter les scripts SQL dans 'sql/'

## Execution de la base de donnée

1. Pour créér la database
   psql -U postgres -d birthday_reminder -f sql/create_database.sql
2. Pour créér la table
   psql -U postgres -d birthday_reminder -f sql/create_table.sql
3. Pour insérée les données
   psql -U postgres -d birthday_reminder -f sql/insert_data.sql

## Configuration--

DB_HOST=your_user_host #string
DB_PORT=your_user_port #int
DB_NAME=your_user_BDD #string
DB_USER=your_username #string
DB_PASSWORD=your_password #int

FREE_MOBILE_USER=your_user_id #int
FREE_MOBILE_PASS=your_api_key #string

## Architecture
