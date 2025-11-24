<?php
// Function to generate all rotations
function rotateNumber(int $N): void {
    $numStr = strval($N);
    $length = strlen($numStr);

    echo "All rotations of $N:\n";

    for ($i = 0; $i < $length; $i++) {
        // Rotate the string
        $rotation = substr($numStr, 1) . $numStr[0];
        echo $rotation . "\n";

        // Prepare for next rotation
        $numStr = $rotation;
    }
}

// Example usage
$N = 1234;
rotateNumber($N);
?>
