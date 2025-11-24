<?php
function rearrangeHighLow(array $arr): array {
    $n = count($arr);
    $result = [];
    $left = 0;
    $right = $n - 1;

    while ($left <= $right) {
        if ($left != $right) {
            $result[] = $arr[$right]; // High
            $result[] = $arr[$left];  // Low
        } else {
            $result[] = $arr[$left]; // Middle element for odd-length array
        }
        $left++;
        $right--;
    }

    return $result;
}

// Example usage
$input = [1, 2, 3, 4, 5, 6, 7];
$output = rearrangeHighLow($input);

echo "Input: [" . implode(", ", $input) . "]\n";
echo "Output: [" . implode(", ", $output) . "]\n";
?>
