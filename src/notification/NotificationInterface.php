<?php

interface NotificationInterface
{
    public function sendMessageBirthday(string $prenom);
    public function sendMessageRappel(string $prenom, string $nom, DateTimeInterface $dateDeNaissance, int $nombreDeJour, int $age);
    public function sendMessage(string $message): void;
}




?>