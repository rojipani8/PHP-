<?php
// ------------------- Base Class: Item -------------------
class Item {
    protected string $Title;
    protected string $Author;
    protected bool $Availability;

    public function __construct(string $title, string $author, bool $availability = true) {
        $this->Title = $title;
        $this->Author = $author;
        $this->Availability = $availability;
    }

    public function Borrow(): bool {
        if ($this->Availability) {
            $this->Availability = false;
            echo "{$this->Title} borrowed successfully.\n";
            return true;
        } else {
            echo "{$this->Title} is currently unavailable.\n";
            return false;
        }
    }

    public function Return(): void {
        $this->Availability = true;
        echo "{$this->Title} returned successfully.\n";
    }

    public function DisplayItemDetails(): void {
        $status = $this->Availability ? "Available" : "Not Available";
        echo "Title: {$this->Title}, Author: {$this->Author}, Status: $status\n";
    }
}

// ------------------- Derived Class: Book -------------------
class Book extends Item {
    private string $Genre;

    public function __construct(string $title, string $author, string $genre, bool $availability = true) {
        parent::__construct($title, $author, $availability);
        $this->Genre = $genre;
    }

    public function DisplayBookDetails(): void {
        echo "Book Details:\n";
        parent::DisplayItemDetails();
        echo "Genre: {$this->Genre}\n";
    }
}

// ------------------- Derived Class: Magazine -------------------
class Magazine extends Item {
    private int $IssueNumber;

    public function __construct(string $title, string $author, int $issueNumber, bool $availability = true) {
        parent::__construct($title, $author, $availability);
        $this->IssueNumber = $issueNumber;
    }

    public function DisplayMagazineDetails(): void {
        echo "Magazine Details:\n";
        parent::DisplayItemDetails();
        echo "Issue Number: {$this->IssueNumber}\n";
    }
}

// ------------------- Test Program -------------------

// Create a Book object
$book1 = new Book("The Great Gatsby", "F. Scott Fitzgerald", "Classic");
$book2 = new Book("1984", "George Orwell", "Dystopian");

// Create a Magazine object
$mag1 = new Magazine("National Geographic", "Various", 2025);
$mag2 = new Magazine("Time Magazine", "Various", 115);

// Display details
$book1->DisplayBookDetails();
echo "\n";
$book2->DisplayBookDetails();
echo "\n";
$mag1->DisplayMagazineDetails();
echo "\n";
$mag2->DisplayMagazineDetails();
echo "\n";

// Borrow and return items
$book1->Borrow();
$mag1->Borrow();
$book1->Return();
$mag1->Return();
?>
