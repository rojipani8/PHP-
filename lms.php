<?php
// ------------------- Book Class -------------------
class Book {
    public string $Title;
    public string $Author;
    public bool $Availability;

    public function __construct(string $title, string $author, bool $availability = true) {
        $this->Title = $title;
        $this->Author = $author;
        $this->Availability = $availability;
    }

    public function BorrowBook(): bool {
        if ($this->Availability) {
            $this->Availability = false;
            echo "Book '{$this->Title}' borrowed successfully.\n";
            return true;
        } else {
            echo "Book '{$this->Title}' is currently unavailable.\n";
            return false;
        }
    }

    public function ReturnBook(): void {
        $this->Availability = true;
        echo "Book '{$this->Title}' returned successfully.\n";
    }

    public function DisplayBookDetails(): void {
        $status = $this->Availability ? "Available" : "Not Available";
        echo "Title: {$this->Title}, Author: {$this->Author}, Status: $status\n";
    }
}

// ------------------- Member Class -------------------
class Member {
    public string $Name;
    public int $MemberId;
    public array $BorrowedBooks = [];

    public function __construct(string $name, int $memberId) {
        $this->Name = $name;
        $this->MemberId = $memberId;
    }

    public function BorrowBook(Book $book): void {
        if ($book->BorrowBook()) {
            $this->BorrowedBooks[] = $book;
        }
    }

    public function ReturnBook(Book $book): void {
        foreach ($this->BorrowedBooks as $key => $b) {
            if ($b === $book) {
                $book->ReturnBook();
                unset($this->BorrowedBooks[$key]);
                $this->BorrowedBooks = array_values($this->BorrowedBooks);
                return;
            }
        }
        echo "{$this->Name} has not borrowed '{$book->Title}'.\n";
    }

    public function DisplayMemberDetails(): void {
        echo "Member Name: {$this->Name}, Member ID: {$this->MemberId}\n";
        echo "Borrowed Books:\n";
        if (empty($this->BorrowedBooks)) {
            echo "None\n";
        } else {
            foreach ($this->BorrowedBooks as $book) {
                echo "- {$book->Title}\n";
            }
        }
    }
}

// ------------------- Library Class -------------------
class Library {
    public array $Books = [];
    public array $Members = [];

    public function AddBook(Book $book): void {
        $this->Books[] = $book;
        echo "Book '{$book->Title}' added to the library.\n";
    }

    public function RemoveBook(Book $book): void {
        foreach ($this->Books as $key => $b) {
            if ($b === $book) {
                unset($this->Books[$key]);
                $this->Books = array_values($this->Books);
                echo "Book '{$book->Title}' removed from the library.\n";
                return;
            }
        }
        echo "Book '{$book->Title}' not found in library.\n";
    }

    public function AddMember(Member $member): void {
        $this->Members[] = $member;
        echo "Member '{$member->Name}' added to the library.\n";
    }

    public function RemoveMember(Member $member): void {
        foreach ($this->Members as $key => $m) {
            if ($m === $member) {
                unset($this->Members[$key]);
                $this->Members = array_values($this->Members);
                echo "Member '{$member->Name}' removed from the library.\n";
                return;
            }
        }
        echo "Member '{$member->Name}' not found in library.\n";
    }

    public function DisplayAllBooks(): void {
        echo "--- All Books ---\n";
        foreach ($this->Books as $book) {
            $book->DisplayBookDetails();
        }
    }

    public function DisplayAllMembers(): void {
        echo "--- All Members ---\n";
        foreach ($this->Members as $member) {
            $member->DisplayMemberDetails();
        }
    }
}

// ------------------- Example Usage -------------------
$library = new Library();

// Create Books
$book1 = new Book("The Great Gatsby", "F. Scott Fitzgerald");
$book2 = new Book("1984", "George Orwell");
$book3 = new Book("To Kill a Mockingbird", "Harper Lee");

// Add Books to Library
$library->AddBook($book1);
$library->AddBook($book2);
$library->AddBook($book3);

// Create Members
$member1 = new Member("Alice", 101);
$member2 = new Member("Bob", 102);

// Add Members to Library
$library->AddMember($member1);
$library->AddMember($member2);

// Display all books and members
$library->DisplayAllBooks();
$library->DisplayAllMembers();
echo "\n";

// Members borrow books
$member1->BorrowBook($book1);
$member2->BorrowBook($book2);

// Display details after borrowing
$library->DisplayAllBooks();
$library->DisplayAllMembers();
echo "\n";

// Members return books
$member1->ReturnBook($book1);
$member2->ReturnBook($book2);

// Display details after returning
$library->DisplayAllBooks();
$library->DisplayAllMembers();
?>
