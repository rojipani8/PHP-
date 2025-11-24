<?php
// Abstract base class
abstract class Vehicle {
    protected string $vehicleNumber;
    protected string $brand;
    protected float $baseRate;

    public function __construct(string $vehicleNumber, string $brand, float $baseRate) {
        $this->vehicleNumber = $vehicleNumber;
        $this->brand = $brand;
        $this->baseRate = $baseRate;
    }

    // Abstract method
    abstract public function calculateRent(int $hours): float;
}

// Subclass Car
class Car extends Vehicle {
    public function __construct(string $vehicleNumber, string $brand) {
        parent::__construct($vehicleNumber, $brand, 200); // ₹200 per hour
    }

    public function calculateRent(int $hours): float {
        return $hours * $this->baseRate;
    }
}

// Subclass Bike
class Bike extends Vehicle {
    public function __construct(string $vehicleNumber, string $brand) {
        parent::__construct($vehicleNumber, $brand, 50); // ₹50 per hour
    }

    public function calculateRent(int $hours): float {
        return $hours * $this->baseRate;
    }
}

// Subclass Truck
class Truck extends Vehicle {
    public function __construct(string $vehicleNumber, string $brand) {
        parent::__construct($vehicleNumber, $brand, 500); // ₹500 per hour
    }

    public function calculateRent(int $hours): float {
        return $hours * $this->baseRate;
    }
}

// Driver code
function rentVehicle(string $vehicleType, string $vehicleNumber, string $brand, int $hours) {
    switch(strtolower($vehicleType)) {
        case 'car':
            $vehicle = new Car($vehicleNumber, $brand);
            break;
        case 'bike':
            $vehicle = new Bike($vehicleNumber, $brand);
            break;
        case 'truck':
            $vehicle = new Truck($vehicleNumber, $brand);
            break;
        default:
            echo "Invalid vehicle type.\n";
            return;
    }

    $rent = $vehicle->calculateRent($hours);
    echo "Vehicle: {$vehicleType}\n";
    echo "Vehicle Number: {$vehicleNumber}\n";
    echo "Brand: {$brand}\n";
    echo "Hours Rented: {$hours}\n";
    echo "Total Rent: ₹{$rent}\n\n";
}

// Example usage
rentVehicle('Car', 'KA01AB1234', 'Toyota', 5);   // Car rented for 5 hours
rentVehicle('Bike', 'KA05XY6789', 'Honda', 3);  // Bike rented for 3 hours
rentVehicle('Truck', 'KA09LM4321', 'Tata', 8);  // Truck rented for 8 hours
?>
