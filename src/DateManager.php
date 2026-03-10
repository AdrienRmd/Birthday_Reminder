<?php

class DateManager
{
    public function getToday(): DateTime
    {
        return new DateTime();
    }


    public function ComparaisonDate(DateTime $date): string
    {
        return $date->format('d-m-Y');
    }
}

?>