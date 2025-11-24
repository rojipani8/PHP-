<?php
// ------------------- Person Class -------------------
class Person {
    private string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }

    // Getter for name (optional)
    public function getName(): string {
        return $this->name;
    }

    // Override __toString() method
    public function __toString(): string {
        return "Person Name: {$this->name}";
    }
}

// ------------------- Main Program -------------------
$people = [];

// Request three names from user
for ($i = 1; $i <= 3; $i++) {
    // For CLI input, use readline
    $name = readline("Enter name of person $i: ");
    $people[] = new Person($name);
}

// Display all people using __toString()
echo "\nList of People:\n";
foreach ($people as $person) {
    echo $person . "\n"; // __toString() is called automatically
}
?>
