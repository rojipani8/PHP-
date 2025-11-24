<?php

// Course Management System with CRUD Operations
// ------------------- Course Class -------------------
class Course {
    private int $courseId;
    private string $courseName;
    private int $duration; // in hours
    private float $fee;

    public function __construct(int $courseId, string $courseName, int $duration, float $fee) {
        if (empty($courseName)) {
            throw new Exception("Course name cannot be empty.");
        }
        if ($duration <= 0) {
            throw new Exception("Duration must be a positive integer.");
        }
        if ($fee <= 0) {
            throw new Exception("Fee must be a positive number.");
        }

        $this->courseId = $courseId;
        $this->courseName = $courseName;
        $this->duration = $duration;
        $this->fee = $fee;
    }

    // Getters
    public function getCourseId(): int {
        return $this->courseId;
    }

    public function getCourseName(): string {
        return $this->courseName;
    }

    public function getDuration(): int {
        return $this->duration;
    }

    public function getFee(): float {
        return $this->fee;
    }

    // Setters (for update)
    public function setCourseName(string $courseName): void {
        if (empty($courseName)) {
            throw new Exception("Course name cannot be empty.");
        }
        $this->courseName = $courseName;
    }

    public function setDuration(int $duration): void {
        if ($duration <= 0) {
            throw new Exception("Duration must be a positive integer.");
        }
        $this->duration = $duration;
    }

    public function setFee(float $fee): void {
        if ($fee <= 0) {
            throw new Exception("Fee must be a positive number.");
        }
        $this->fee = $fee;
    }

    // Display course details
    public function __toString(): string {
        return "Course ID: {$this->courseId}\n" .
               "Name: {$this->courseName}\n" .
               "Duration: {$this->duration} hours\n" .
               "Fee: ₹{$this->fee}\n";
    }
}

// ------------------- CourseManager Class -------------------
class CourseManager {
    private array $courses = [];

    // Add a course
    public function addCourse(Course $course): void {
        // Check for unique courseId
        foreach ($this->courses as $c) {
            if ($c->getCourseId() === $course->getCourseId()) {
                echo "Error: Course ID must be unique.\n";
                return;
            }
        }
        $this->courses[] = $course;
        echo "Course added successfully: {$course->getCourseName()}\n";
    }

    // View all courses
    public function viewCourses(): void {
        if (empty($this->courses)) {
            echo "No courses available.\n";
            return;
        }
        foreach ($this->courses as $course) {
            echo $course . "\n";
        }
    }

    // Search course by ID
    public function searchCourseById(int $courseId): ?Course {
        foreach ($this->courses as $course) {
            if ($course->getCourseId() === $courseId) {
                return $course;
            }
        }
        echo "Course not found.\n";
        return null;
    }

    // Update course details
    public function updateCourse(int $courseId, array $updates): void {
        $course = $this->searchCourseById($courseId);
        if (!$course) return;

        try {
            if (isset($updates['courseName'])) {
                $course->setCourseName($updates['courseName']);
            }
            if (isset($updates['duration'])) {
                $course->setDuration($updates['duration']);
            }
            if (isset($updates['fee'])) {
                $course->setFee($updates['fee']);
            }
            echo "Course updated successfully.\n";
        } catch (Exception $e) {
            echo "Update failed: " . $e->getMessage() . "\n";
        }
    }

    // Delete a course
    public function deleteCourse(int $courseId): void {
        foreach ($this->courses as $index => $course) {
            if ($course->getCourseId() === $courseId) {
                unset($this->courses[$index]);
                // Reindex array
                $this->courses = array_values($this->courses);
                echo "Course deleted successfully.\n";
                return;
            }
        }
        echo "Course not found.\n";
    }

    // Get total courses
    public function getTotalCourses(): int {
        return count($this->courses);
    }
}

// ------------------- Driver Code -------------------
$manager = new CourseManager();

try {
    $course1 = new Course(101, "PHP Basics", 40, 5000);
    $course2 = new Course(102, "Java OOP", 50, 7000);
    $course3 = new Course(103, "Python Data Science", 60, 8000);
} catch (Exception $e) {
    echo "Error creating course: " . $e->getMessage() . "\n";
}

$manager->addCourse($course1);
$manager->addCourse($course2);
$manager->addCourse($course3);
$manager->addCourse($course2); // Duplicate ID test

echo "\n--- All Courses ---\n";
$manager->viewCourses();

echo "\n--- Search Course ID 102 ---\n";
$course = $manager->searchCourseById(102);
if ($course) echo $course;

echo "\n--- Update Course ID 103 ---\n";
$manager->updateCourse(103, ['courseName' => 'Advanced Python', 'fee' => 9000]);

echo "\n--- All Courses After Update ---\n";
$manager->viewCourses();

echo "\n--- Delete Course ID 101 ---\n";
$manager->deleteCourse(101);

echo "\n--- All Courses After Deletion ---\n";
$manager->viewCourses();

echo "\nTotal Courses: " . $manager->getTotalCourses() . "\n";
?>
