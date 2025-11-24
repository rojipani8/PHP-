<?php
// ------------------- PhotoBook Class -------------------
class PhotoBook {
    private int $numPages;

    // Default constructor: 16 pages
    public function __construct(int $numPages = 16) {
        $this->numPages = $numPages;
    }

    // Getter for number of pages
    public function GetNumberPages(): int {
        return $this->numPages;
    }
}

// ------------------- BigPhotoBook Class -------------------
class BigPhotoBook extends PhotoBook {
    // Constructor: 64 pages
    public function __construct() {
        parent::__construct(64);
    }
}

// ------------------- PhotoBookTest Class -------------------
class PhotoBookTest {
    public static function Main(): void {
        // Create a default photo book
        $defaultBook = new PhotoBook();
        echo "Default PhotoBook has " . $defaultBook->GetNumberPages() . " pages.\n";

        // Create a photo book with 24 pages
        $customBook = new PhotoBook(24);
        echo "Custom PhotoBook has " . $customBook->GetNumberPages() . " pages.\n";

        // Create a big photo book
        $bigBook = new BigPhotoBook();
        echo "Big PhotoBook has " . $bigBook->GetNumberPages() . " pages.\n";
    }
}

// ------------------- Run the Test -------------------
PhotoBookTest::Main();
?>
