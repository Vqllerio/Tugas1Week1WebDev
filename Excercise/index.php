<?php
    //print
    echo "Hello, World";

    //declare a variable
    $name = "Vallerio";
    $isActive = true; //boolean
    $age = 25; //integer
    $amount = 99.95; //float
    $fruits = ['orange', 'apple', 'banana']; //array
    const MAX_USERS = 50; //constant
    // or use the syntax bellow
    // define('MAX_USERS', 50);

    //print result of an operation
    echo 10 * 10;

    $x = 25;
    $y = 10;

    //print result of variable operation
    echo $x + $y;

    //for loop
    for($i = 0; $i < 5 ; $i++){
        echo "Hello";
    }
    
    //while loop
    $i = 0;
    while($i < 5){
        echo "<br> HELLOO";
        $i++;
    }

    //do while
    $i = 15;
    do{
        echo "<br> Hello";
        $i++;
    }while($i < 5);

    // Type conversion
    echo 'Your age is ' . (string)$age;
    echo "<br>";
    echo gettype($age); // int
    echo "<br>";
    echo "<br>" . is_int($age); // true
    echo "<br>" . is_float(12.5); // true
    echo "<br>" . is_string($name); // true

    $condition = 10;
    $condition2 = 5;
    
    // If / elseif / else
    if ($condition == 10) {
        echo 'condition 10';
    } elseif  ($condition == 5) {
        echo 'condition 5';
    } else {
        echo 'all other conditions';
    }

    // And condition = &&
    if ($condition === 10 && $condition2 === 5) {
        echo '10 and 5';
    }

    // Or condition = ||
    if ($condition === 10 || $condition2 === 5) {
        echo '10 or 5';
    }

    // One line 
    if ($isActive) return true;

    // Null check
    if (is_null($name)) {
        echo 'name is null';
    } else {
        echo 'name is not null';
    }


?>