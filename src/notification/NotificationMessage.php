<?php
require_once __DIR__ . '/NotificationInterface.php';

class NotificationMessage implements NotificationInterface
{
    private int $FREE_MOBILE_USER;
    private string $FREE_MOBILE_PASS;
    public function __construct()
    {
        $this->FREE_MOBILE_USER = $_ENV['FREE_MOBILE_USER'];
        $this->FREE_MOBILE_PASS = $_ENV['FREE_MOBILE_PASS'];
    }
    public function sendMessageBirthday(string $prenom): string
    {
        $listeMessage = [
            "Joyeux anniversaire $prenom !  Profite bien de ta journée",
            "Bon anniversaire $prenom !  Profite bien de ta journée",
            "Joyeux anniversaire et plein de bonheur $prenom !",
            "Bon anniversaire et plein de bonheur $prenom !",
            "Je te souhaite un très joyeux anniversaire  $prenom !"
        ];

        return $listeMessage[array_rand($listeMessage)];
    }

    public function sendMessageRappel(string $prenom, string $nom, DateTimeInterface $dateDeNaissance, int $nombreDeJour, int $age): string
    {
        $dateFormatee = $dateDeNaissance->format('d/m/Y');
        $jourExactAnniversaire = $dateDeNaissance->format('d/m');

        return "Ce sera l'anniversaire de $prenom $nom le $jourExactAnniversaire dans $nombreDeJour jours. Il aura $age ans. Le $dateFormatee.";
    }

    public function sendMessage(string $message): void
    {
        file_get_contents("https://smsapi.free-mobile.fr/sendmsg?user={$this->FREE_MOBILE_USER}&pass={$this->FREE_MOBILE_PASS}&msg=" . urlencode($message));
    }
}


?>