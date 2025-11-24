<?php
// ------------------- Person Class -------------------
class Person {
    protected string $name;

    // Constructor
    public function __construct(string $name) {
        $this->name = $name;
    }

    // Override __toString() method
    public function __toString(): string {
        return "Person Name: {$this->name}";
    }
}

// ------------------- Student Class -------------------
class Student extends Person {
    // Constructor calls parent constructor
    public function __construct(string $name) {
        parent::__construct($name);
    }

    // Study method
    public function Study(): void {
        echo "{$this->name} is studying\n";
    }
}

// ------------------- Teacher Class -------------------
class Teacher extends Person {
    // Constructor calls parent constructor
    public function __construct(string $name) {
        parent::__construct($name);
    }

    // Explain method
    public function Explain(): void {
        echo "{$this->name} is explaining\n";
    }
}

// ------------------- Main Program -------------------

// Array to store people
$people = [];

// Request names for 2 students
for ($i = 1; $i <= 2; $i++) {
    $name = readline("Enter name of student $i: ");
    $people[] = new Student($name);
}

// Request name for 1 teacher
$teacherName = readline("Enter name of the teacher: ");
$people[] = new Teacher($teacherName);

// Execute methods
echo "\n--- Students Studying ---\n";
foreach ($people as $person) {
    if ($person instanceof Student) {
        echo $person . "\n"; // __toString()
        $person->Study();
    }
}

echo "\n--- Teacher Explaining ---\n";
foreach ($people as $person) {
    if ($person instanceof Teacher) {
        echo $person . "\n"; // __toString()
        $person->Explain();
    }
}
?>
