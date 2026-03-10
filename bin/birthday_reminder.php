<?php
// Charger le fichier .env manuellement
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0)
            continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $_ENV[trim($parts[0])] = trim($parts[1]);
        }
    }
}

require_once __DIR__ . '/../src/BirthdayRepositoryInterface.php';
require_once __DIR__ . '/../src/BirthdayCheckerInterface.php';
require_once __DIR__ . '/../src/notification/NotificationInterface.php';
require_once __DIR__ . '/../src/DatabaseConnection.php';
require_once __DIR__ . '/../src/BirthdayRepository.php';
require_once __DIR__ . '/../src/BirthdayChecker.php';
require_once __DIR__ . '/../src/notification/NotificationMessage.php';

// on se connect a la base de données
$db = new DatabaseConnection();
$pdo = $db->getConnection();

// on cree le repository et le checker
$repository = new BirthdayRepository(pdo: $pdo);
$checker = new BirthdayChecker(repository: $repository);

//on verifie les conditions
$todayBirthdays = $checker->checkToday();



if ($todayBirthdays !== null) {
    $notification = new NotificationMessage();

    foreach ($todayBirthdays as $fullName) {
        $prenom = explode(' ', $fullName)[0];
        $message = $notification->sendMessageBirthday($prenom);
        $notification->sendMessage(("C'est l'anniversaire de $prenom, tu peux lui dire :"));
        $notification->sendMessage($message);
    }
}

// Pour demain
$tomorrowBirthdays = $repository->getTomorrowBirthdays();
if (!empty($tomorrowBirthdays)) {
    $notification = new NotificationMessage();
    foreach ($tomorrowBirthdays as $birthday) {
        $prenom = $birthday['prenom'];
        $nom = $birthday['nom'];
        $dateDeNaissance = new DateTime($birthday['date_de_naissance']);
        $age = (new DateTime())->diff($dateDeNaissance)->y + 1;

        $message = $notification->sendMessageRappel($prenom, $nom, $dateDeNaissance, 1, $age);
        $notification->sendMessage($message);
    }
}

// Pour la semaine (dans 7 jours)
$weekBirthdays = $repository->getWeekBirthdays();
if (!empty($weekBirthdays)) {
    $notification = new NotificationMessage();
    foreach ($weekBirthdays as $birthday) {
        $prenom = $birthday['prenom'];
        $nom = $birthday['nom'];
        $dateDeNaissance = new DateTime($birthday['date_de_naissance']);
        $age = (new DateTime())->diff($dateDeNaissance)->y + 1;

        $message = $notification->sendMessageRappel($prenom, $nom, $dateDeNaissance, 7, $age);
        $notification->sendMessage($message);
    }
}

// Pour le mois
$monthBirthdays = $repository->getMonthBirthdays((int) date('m'));
if (!empty($monthBirthdays)) {
    $notification = new NotificationMessage();
    foreach ($monthBirthdays as $birthday) {
        $prenom = $birthday['prenom'];
        $nom = $birthday['nom'];
        $dateDeNaissance = new DateTime($birthday['date_de_naissance']);
        $age = (new DateTime())->diff($dateDeNaissance)->y + 1;

        // Calculer le nombre de jours jusqu'à l'anniversaire
        $jour = (int) $dateDeNaissance->format('d');
        $aujourdhui = (int) date('d');
        $nombreDeJour = $jour - $aujourdhui;

        // Éviter les doublons: exclure demain (1 jour) et la semaine (7 jours)
        // car ils sont déjà traités par les sections dédiées
        if ($nombreDeJour > 1 && $nombreDeJour != 7) {
            $message = $notification->sendMessageRappel($prenom, $nom, $dateDeNaissance, $nombreDeJour, $age);
            $notification->sendMessage($message);
        }
    }
}

?>