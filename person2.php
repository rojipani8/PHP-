<?php
// ------------------- Person Class -------------------
class Person {
    private string $name;

    // Constructor
    public function __construct(string $name) {
        $this->name = $name;
    }

    // Destructor
    public function __destruct() {
        $this->name = ""; // Assign name to empty when object is destroyed
    }

    // Override __toString() method
    public function __toString(): string {
        return "Person Name: {$this->name}";
    }
}

// ------------------- Main Program -------------------
$people = [];

// Request three names from user (CLI)
for ($i = 1; $i <= 3; $i++) {
    $name = readline("Enter name of person $i: ");
    $people[] = new Person($name);
}

// Display all people using __toString()
echo "\nList of People:\n";
foreach ($people as $person) {
    echo $person . "\n"; // __toString() is automatically called
}

// Optionally, destroy objects explicitly (destructor is called automatically at end of script)
foreach ($people as $person) {
    unset($person);
}
?>
