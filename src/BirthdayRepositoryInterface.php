<?php

interface BirthdayRepositoryInterface
{

    public function getTodayBirthdays(): array;
    public function getTomorrowBirthdays(): array;
    public function getWeekBirthdays(): array;
    public function getMonthBirthdays(int $month): array;
    public function getAllBirthdays(): array;
    public function addBirthday(string $nom, string $prenom, DateTimeInterface $date_de_naissance): bool;
}
