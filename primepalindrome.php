<?php
// Function to check if a number is prime
function isPrime(int $n): bool {
    if ($n <= 1) return false;
    if ($n == 2) return true;
    if ($n % 2 == 0) return false;

    for ($i = 3; $i <= sqrt($n); $i += 2) {
        if ($n % $i == 0) return false;
    }
    return true;
}

// Function to check if a number is a palindrome
function isPalindrome(int $n): bool {
    $str = strval($n);
    return $str === strrev($str);
}

// Find numbers between 1 and 10,000 that are prime and palindrome
echo "Prime and Palindromes between 1 and 10,000:\n";

for ($i = 1; $i <= 10000; $i++) {
    if (isPrime($i) && isPalindrome($i)) {
        echo $i . "\n";
    }
}
?>
