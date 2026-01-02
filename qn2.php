<?php
declare(strict_types=1);

// Ask for target first
echo "Enter target sum: ";
$target = (int) trim(fgets(STDIN));

// Ask for numbers
echo "Enter numbers separated by space: ";
$input = trim(fgets(STDIN));
$nums = array_map('intval', explode(' ', $input));

function findAllPairsWithOr(array $nums, int $target): void
{
    $seen = [];
    $pairs = [];

    foreach ($nums as $num) {
        $needed = $target - $num;

        if (isset($seen[$needed])) {
            // make pair unique
            $a = min($num, $needed);
            $b = max($num, $needed);
            $key = "$a:$b";

            $pairs[$key] = "($b, $a)";
        }

        $seen[$num] = true;
    }

    if (empty($pairs)) {
        echo "Pair not found" . PHP_EOL;
    } else {
        echo "Pair found " . implode(" or ", $pairs) . PHP_EOL;
    }
}

// Call function
findAllPairsWithOr($nums, $target);
