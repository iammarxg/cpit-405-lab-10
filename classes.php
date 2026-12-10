<?php
// Name: Ammar Alghamdi
// Student ID: XXXXXXX
// Lab 10 - Part 2: Person and Professor classes

class Person
{
    private $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function speak()
    {
        echo "Hello, my name is " . $this->name . "<br>";
    }

    public function getName()
    {
        return $this->name;
    }
}

class Professor extends Person
{
    private $salary;

    public function __construct($name, $salary)
    {
        parent::__construct($name);
        $this->salary = (float) $salary;
    }

    public function teach()
    {
        echo $this->getName() . " is teaching CPIT-405<br>";
    }
}

// Demo
$person = new Person("Ahmed");
$person->speak();
echo "Name: " . $person->getName() . "<br><br>";

$professor = new Professor("Dr. Khalid", 15000.50);
$professor->speak();
$professor->teach();
?>
