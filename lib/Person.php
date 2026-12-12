<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 */

class Person
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function speak()
    {
        echo "<p>Hello, my name is " . htmlspecialchars($this->name) . ".</p>";
    }

    public function getName(): string
    {
        return $this->name;
    }
}
