<?php

abstract class Animal
{
    public $sexe;
    public $food;

    public function __construct($sexe = null, $food = null)
    {
        $this->food = $food;
        $this->sexe = $sexe;

    }
    public abstract function cry();

}


class Cat extends Animal
{

    public function cry()
    {
        echo ("miaou");
    }

    public function test()
    {
        $this->cry();
    }

}


class Dog extends Animal
{

    public function cry()
    {
        echo ("ouaf");
    }

    public function findBall()
    {

    }

}

$cat = new Cat();
$cat->cry();

$dog = new Dog();

function addAnimalToZoo(Animal $animal)
{
    $animal->cry();
    if ($animal instanceof Dog) {

    }
    $animal->findBall();
}


?>