<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 */

require_once __DIR__ . "/Person.php";

// Professor inherits from Person
class Professor extends Person
{
    private float $salary;

    public function __construct(string $name, float $salary)
    {
        parent::__construct($name);
        $this->salary = $salary;
    }

    public function Teach()
    {
        // $name is private in Person, so it is read through getName()
        echo "<p>Professor " . htmlspecialchars($this->getName()) . " is teaching.</p>";
    }
}
