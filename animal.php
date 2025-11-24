<?php
// ------------------- Abstract Animal Class -------------------
abstract class Animal {
    protected string $name;

    // Set the name
    public function SetName(string $name): void {
        $this->name = $name;
    }

    // Get the name
    public function GetName(): string {
        return $this->name;
    }

    // Abstract Eat method
    abstract public function Eat(): void;
}

// ------------------- Dog Class -------------------
class Dog extends Animal {
    // Implement Eat method
    public function Eat(): void {
        echo "{$this->name} is eating.\n";
    }
}

// ------------------- Main Program -------------------

// Ask user for dog's name
$dogName = readline("Enter the dog's name: ");

// Create a Dog object
$dog = new Dog();
$dog->SetName($dogName);

// Display dog's name
echo "Dog's name is: " . $dog->GetName() . "\n";

// Execute Eat method
$dog->Eat();
?>
