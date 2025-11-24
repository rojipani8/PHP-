<?php
// ------------------- Person Class -------------------
class Person {
    protected int $age;

    // Default constructor (optional, allows object creation without arguments)
    public function __construct() {}

    // Set the age
    public function SetAge(int $age): void {
        $this->age = $age;
    }

    // Greet method
    public function Greet(): void {
        echo "Hello!\n";
    }
}

// ------------------- Student Class -------------------
class Student extends Person {
    public function __construct() {
        parent::__construct(); // call parent constructor
    }

    // Study method
    public function Study(): void {
        echo "I'm studying\n";
    }

    // ShowAge method
    public function ShowAge(): void {
        echo "My age is: {$this->age} years old\n";
    }
}

// ------------------- Professor Class -------------------
class Professor extends Person {
    public function __construct() {
        parent::__construct(); // call parent constructor
    }

    // Explain method
    public function Explain(): void {
        echo "I'm explaining\n";
    }
}

// ------------------- Test Class -------------------
class StudentProfessorTest {
    public static function Main(): void {
        // Create a new Person and greet
        $person = new Person();
        $person->Greet();
        echo "\n";

        // Create a new Student
        $student = new Student();
        $student->SetAge(20);
        $student->Greet();
        $student->ShowAge();
        $student->Study();
        echo "\n";

        // Create a new Professor
        $professor = new Professor();
        $professor->SetAge(45);
        $professor->Greet();
        $professor->Explain();
    }
}

// ------------------- Run the Test -------------------
StudentProfessorTest::Main();
?>
