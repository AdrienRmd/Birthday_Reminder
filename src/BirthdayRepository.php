<?php

require_once __DIR__ . '/DateManager.php';
require_once __DIR__ . '/BirthdayRepositoryInterface.php';

class BirthdayRepository implements BirthdayRepositoryInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function getTodayBirthdays(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, nom, prenom, date_de_naissance
            FROM birthdays
            WHERE 
                EXTRACT(MONTH FROM date_de_naissance) = EXTRACT(MONTH FROM CURRENT_DATE)
                AND EXTRACT(DAY FROM date_de_naissance) = EXTRACT(DAY FROM CURRENT_DATE)
            ORDER BY nom, prenom
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTomorrowBirthdays(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, nom, prenom, date_de_naissance
            FROM birthdays
            WHERE 
                EXTRACT(MONTH FROM date_de_naissance) = EXTRACT(MONTH FROM CURRENT_DATE + INTERVAL '1 day')
                AND EXTRACT(DAY FROM date_de_naissance) = EXTRACT(DAY FROM CURRENT_DATE + INTERVAL '1 day')
            ORDER BY nom, prenom
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getWeekBirthdays(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, nom, prenom, date_de_naissance
            FROM birthdays
            WHERE 
                EXTRACT(MONTH FROM date_de_naissance) = EXTRACT(MONTH FROM CURRENT_DATE + INTERVAL '7 days')
                AND EXTRACT(DAY FROM date_de_naissance) = EXTRACT(DAY FROM CURRENT_DATE + INTERVAL '7 days')
            ORDER BY nom, prenom
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getMonthBirthdays(int $month): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, nom, prenom, date_de_naissance
            FROM birthdays
            WHERE EXTRACT(MONTH FROM date_de_naissance) = :month
            ORDER BY EXTRACT(DAY FROM date_de_naissance) ASC
        ");
        $stmt->execute([':month' => $month]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAllBirthdays(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, nom, prenom, date_de_naissance
            FROM birthdays
            ORDER BY EXTRACT(MONTH FROM date_de_naissance), EXTRACT(DAY FROM date_de_naissance)
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function addBirthday(string $nom, string $prenom, DateTimeInterface $date_de_naissance): bool
    {
        $dateFormatted = $date_de_naissance->format('Y-m-d');

        $stmt = $this->pdo->prepare("
            INSERT INTO birthdays (nom, prenom, date_de_naissance)
            VALUES (:nom, :prenom, :date_de_naissance)
        ");

        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':date_de_naissance' => $dateFormatted
        ]);
    }
}
