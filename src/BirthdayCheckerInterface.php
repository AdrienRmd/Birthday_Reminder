<?php

interface BirthdayCheckerInterface
{
    public function getTodayBirthdays();
    public function checkToday(): array|null;
    public function checkTomorrow(): array|null;
    public function checkWeek(): array|null;
    public function checkMonth(int $month): array|null;
}







?>