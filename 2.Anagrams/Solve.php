
<?php
/*
 * Solution to the "Anagrams" problem as part of job interview
 *
 * Usage:
 *   php Solve.php < example1.in
 *   php Solve.php < example2.in
 */

// Open file
$f = fopen('php://stdin', 'r');
// Read first line (parameters)
$N = trim(fgets($f));

$input = [];
$normalized_input = [];

# for each word
for ($r = 0; $r < $N; $r++) {
  # sort characters in the word alphabetically
  $word = trim(fgets($f));
  $chars =str_split($word);
  sort($chars);
  # put the sorted word into a new array
  $normalized_input[$r] = implode('', $chars);
}

# count the number of occurrences of each normalized word
# and return the maximum count
$value_counts = max(array_count_values($normalized_input));
print($value_counts."\n");
