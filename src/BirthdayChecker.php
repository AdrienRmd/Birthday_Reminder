<?php

require_once __DIR__ . '/BirthdayRepositoryInterface.php';

class BirthdayChecker implements BirthdayCheckerInterface
{
    private $repository;

    public function __construct(BirthdayRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getTodayBirthdays()
    {
        return $this->repository->getTodayBirthdays();
    }

    public function checkToday(): array|null
    {
        $todayBirthdays = $this->repository->getTodayBirthdays();
        if (empty($todayBirthdays)) {
            return null;
        }
        $name = [];
        foreach ($todayBirthdays as $birthday) {
            $name[] = $birthday['prenom'] . ' ' . $birthday['nom'];
        }
        return $name;

    }

    public function checkTomorrow(): array|null
    {
        $tomorrowBirthdays = $this->repository->getTomorrowBirthdays();
        if (empty($tomorrowBirthdays)) {
            return null;
        } else {
            $name = [];
            foreach ($tomorrowBirthdays as $birthday) {
                $name[] = $birthday['prenom'] . ' ' . $birthday['nom'];
            }
            return $name;
        }
    }

    public function checkWeek(): array|null
    {

        $weekBirthdays = $this->repository->getWeekBirthdays();

        if (empty($weekBirthdays)) {
            return null;
        }

        $names = [];
        foreach ($weekBirthdays as $birthday) {
            $names[] = $birthday['prenom'] . ' ' . $birthday['nom'];
        }

        return $names;
    }

    public function checkMonth($month = null): array|null
    {
        if ($month == null) {
            $month = (int) date('m');
        }

        $monthBirthdays = $this->repository->getMonthBirthdays($month);
        if (empty($monthBirthdays)) {
            return null;
        } else {
            $name = [];
            foreach ($monthBirthdays as $birthday) {
                $name[] = $birthday['prenom'] . ' ' . $birthday['nom'];
            }
            return $name;
        }
    }


}
?>