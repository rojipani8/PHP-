<?php
// ------------------- Author Class -------------------
class Author {
    private string $name;
    private string $nationality;

    public function __construct(string $name, string $nationality) {
        $this->name = $name;
        $this->nationality = $nationality;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getNationality(): string {
        return $this->nationality;
    }
}

// ------------------- Book Class -------------------
// Composition: Book HAS-A Author
class Book {
    private string $title;
    private string $isbn;
    private Author $author;

    public function __construct(string $title, string $isbn, Author $author) {
        $this->title = $title;
        $this->isbn = $isbn;
        $this->author = $author;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getISBN(): string {
        return $this->isbn;
    }

    public function getAuthor(): Author {
        return $this->author;
    }
}

// ------------------- Member Class -------------------
// Aggregation: Member HAS-A list of Books
class Member {
    private string $name;
    private array $borrowedBooks = [];

    public function __construct(string $name) {
        $this->name = $name;
    }

    // Borrow a book
    public function borrowBook(Book $book): void {
        $this->borrowedBooks[] = $book;
        echo "{$this->name} borrowed '{$book->getTitle()}' by {$book->getAuthor()->getName()}\n";
    }

    // Return a book
    public function returnBook(Book $book): void {
        foreach ($this->borrowedBooks as $key => $b) {
            if ($b === $book) {
                unset($this->borrowedBooks[$key]);
                echo "{$this->name} returned '{$book->getTitle()}'\n";
                return;
            }
        }
        echo "{$this->name} did not borrow '{$book->getTitle()}'\n";
    }

    // List borrowed books
    public function listBorrowedBooks(): void {
        if (empty($this->borrowedBooks)) {
            echo "{$this->name} has not borrowed any books.\n";
            return;
        }
        echo "{$this->name} has borrowed the following books:\n";
        foreach ($this->borrowedBooks as $book) {
            echo "- {$book->getTitle()} by {$book->getAuthor()->getName()}\n";
        }
    }
}

// ------------------- Driver Code -------------------
// Create authors
$author1 = new Author("J.K. Rowling", "British");
$author2 = new Author("George Orwell", "British");

// Create books (Composition: Book has Author)
$book1 = new Book("Harry Potter and the Sorcerer's Stone", "978-0439708180", $author1);
$book2 = new Book("1984", "978-0451524935", $author2);

// Create member
$member = new Member("Alice");

// Borrow and return books (Aggregation: Member has list of Books)
$member->borrowBook($book1);
$member->borrowBook($book2);
$member->listBorrowedBooks();

$member->returnBook($book1);
$member->listBorrowedBooks();
?>
