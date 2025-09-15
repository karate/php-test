<?php
/*
 * Solution to the "Matrix Rotations" problem as part of job interview
 *
 * Usage:
 *   php Solve.php < example1.in
 *   php Solve.php < example2.in
 */

// Open file
$f = fopen('php://stdin', 'r');
// Read first line (parameters)
$N = trim(fgets($f));

$output = [];
$input = [];

// Populate input array from stdin
for ($r = 0; $r < $N; $r++) {
  $input[$r] = explode(' ', trim(fgets($f)));
}

for ($i = 0; $i < $N; $i++) {
  for ($j = 0; $j < $N; $j++) {
    # Get values from all four rotations
    $input0   = $input[$i][$j];
    $input90  = $input[$N - $j - 1][$i];
    $input180 = $input[$N - $i - 1][$N - $j - 1];
    $input270 = $input[$j][$N - $i - 1];

    # Set output to 1 only if at least one of the rotations is 1
    $output[$i][$j] = max($input0, $input90, $input180, $input270);
  }
}

# Print output
for ($r = 0; $r < $N; $r++) {
  print(implode(' ', $output[$r]) . "\n");
}
