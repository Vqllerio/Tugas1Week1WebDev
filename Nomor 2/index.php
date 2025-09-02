<?php
/*
m is the length of nums1
n is the length of nums2
*/
function merge(&$nums1, $m, $nums2, $n) {
    $originalnums1 = $nums1; // keep original nums1 for printing later
    $originalnums2 = $nums2; // keep original nums2 for printing later
    $pointer1 = $m - 1; // pointer for nums1 starting from the edge
    $pointer2 = $n - 1; // pointer for nums2 starting from the edge
    $target = $m + $n - 1; // pointer for target index
    
    // Merge
    while ($pointer1 >= 0 && $pointer2 >= 0) {
        if ($nums1[$pointer1] > $nums2[$pointer2]) {
            $nums1[$target] = $nums1[$pointer1]; // switch
            $pointer1--;
        } else {
            $nums1[$target] = $nums2[$pointer2];
            $pointer2--;
        }
        $target--;
    }
    
    //Remaining nums2
    while ($pointer2 >= 0) {
        $nums1[$target] = $nums2[$pointer2];
        $pointer2--;
        $target--;
    }

    //Result printing
    echo "Input Array 1: ";
    foreach ($originalnums1 as $num) {
        echo "[" . $num . "] ";
    }
    echo "<br>";
    echo "Input Array 2: ";
    foreach ($originalnums2 as $num) {
        echo "[" . $num . "] ";
    }
    echo "<br>";
    echo "Merged Array: ";
    foreach ($nums1 as $num) {
        echo "[" . $num . "] ";
    }
}

$nums1 = [1,2,3,0,0,0]; 
$m = 3;
$nums2 = [2,5,6];
$n = 3;

merge($nums1, $m, $nums2, $n);

echo "<br><br>";

$nums1 = [0,0,0]; 
$m = 0;
$nums2 = [2,5,10];
$n = 3;

merge($nums1, $m, $nums2, $n);

echo "<br><br>";

$nums1 = [2,2,3,5,8,0]; 
$m = 5;
$nums2 = [0];
$n = 0;

merge($nums1, $m, $nums2, $n);