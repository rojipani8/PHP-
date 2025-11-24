<?php
// ------------------- IVehiculo Interface -------------------
interface IVehiculo {
    public function Drive(): void;                 // Drive method (void)
    public function Refuel(int $amount): bool;     // Refuel method (returns bool)
}

// ------------------- Car Class -------------------
class Car implements IVehiculo {
    private int $gasoline;

    // Constructor with starting gasoline
    public function __construct(int $startingGasoline) {
        $this->gasoline = $startingGasoline;
    }

    // Drive method
    public function Drive(): void {
        if ($this->gasoline > 0) {
            echo "Car is driving. Gasoline left: {$this->gasoline}\n";
            $this->gasoline--; // consume 1 unit of gasoline per drive
        } else {
            echo "Cannot drive. No gasoline!\n";
        }
    }

    // Refuel method
    public function Refuel(int $amount): bool {
        if ($amount > 0) {
            $this->gasoline += $amount;
            echo "Car refueled with {$amount} units. Total gasoline: {$this->gasoline}\n";
            return true;
        }
        return false;
    }
}

// ------------------- Main Program -------------------

// Create a Car with 0 gasoline
$car = new Car(0);

// Ask user for gasoline amount to refuel
$input = readline("Enter amount of gasoline to refuel: ");
$amount = intval($input);

// Refuel the car
if ($car->Refuel($amount)) {
    echo "Refuel successful.\n";
} else {
    echo "Invalid refuel amount.\n";
}

// Drive the car
$car->Drive();
?>
