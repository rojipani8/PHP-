<?php
// Function to expand around the center
function expandAroundCenter(string $s, int $left, int $right): string {
    $n = strlen($s);
    while ($left >= 0 && $right < $n && $s[$left] === $s[$right]) {
        $left--;
        $right++;
    }
    // Substring from left+1 to right-1
    return substr($s, $left + 1, $right - $left - 1);
}

// Function to find longest palindromic substring
function longestPalindrome(string $s): string {
    $maxPalindrome = "";
    $n = strlen($s);

    for ($i = 0; $i < $n; $i++) {
        // Odd length palindrome
        $pal1 = expandAroundCenter($s, $i, $i);
        // Even length palindrome
        $pal2 = expandAroundCenter($s, $i, $i + 1);

        // Update maxPalindrome
        if (strlen($pal1) > strlen($maxPalindrome)) $maxPalindrome = $pal1;
        if (strlen($pal2) > strlen($maxPalindrome)) $maxPalindrome = $pal2;
    }

    return $maxPalindrome;
}

// Example usage
$input = "babad";
$result = longestPalindrome($input);
echo "Longest palindrome substring of '$input' is: '$result'\n";
?>
