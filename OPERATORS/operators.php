<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!--    concatenating assignment operator (.=)    --> 
    <?php
    $a = 'hellow';
    $b = 'duniya';
    $c = $a ." ". $b;   // using " " space between them 'hellow duniya' 
    echo $c
    ?>
    
    <?php
    $greeting = "Good";
    $greeting .= " Morning"; // Appends " Morning" to $greeting
    echo $greeting; // Output: Good Morning
    ?>

<!-- Arithematic operators -->
    <?php
    $sum = 10 + 5; // $sum will be 15
        $difference = 10 - 5; // $difference will be 5
            $product = 10 * 5; // $product will be 50
                $product = 10 / 5; // $product will be 2
                    $remainder = 10 % 3; // $remainder will be 1
                        $power = 2 ** 3; // $power will be 8 (2 * 2 * 2)
     ?>      
     
     <!-- Assignment operators -->
     <?php
     $a = 2;
     $a *= 6;
     echo $a = $a *6;
     ?>

     <!-- Comparsion operators -->
      <?php
        $a = 10;
        $b = "10";
        var_dump($a == $b); // true (10 is equal to "10" after type conversion)

        $a = 10;
        $b = "10";
        var_dump($a === $b); // false (10 is an integer, "10" is a string)

        $a = 10;
        $b = 20;
        var_dump($a != $b); // true

        $a = 10;
        $b = "10";
        var_dump($a !== $b); // true (types are different)

        $a = 20;
        $b = 10;
        var_dump($a > $b); // true

        $a = 10;
        $b = 20;
        var_dump($a < $b); // true

        $a = 20;
        $b = 20;
        var_dump($a >= $b); // true

        $a = 20;
        $b = 20;
        var_dump($a >= $b); // true

        ?>

    <!-- Logical opertors -->

    <?php
    $x = 10;
    $y = 20;
    if ($x < 15 && $y > 15) {
        echo "Both conditions are true.";
    }
    
    $a = 10;
    $b = 20;
    if ($a < 5 || $b > 15) {
        echo "At least one condition is true.";
    }

    $p = 10;
    $q = 20;
    $m = 30;
    $n = 30;

    if( $m == $n || $p == $ $q && $p == $m){
        echo "This Statement is true" ; //  "At least one condition is true." 
    }
    ?>

    <!-- incrementing operators -->

     <?php

     // pre-increment
        $x = 5;
        $y = ++$x; // $x becomes 6, then $y is assigned 6
        echo "x: " . $x . "\n"; // Output: x: 6
        echo "y: " . $y . "\n"; // Output: y: 6

    // post-increment
        $a = 5;
        $b = $a++; // $b is assigned 5, then $a becomes 6
        echo "a: " . $a . "\n"; // Output: a: 6
        echo "b: " . $b . "\n"; // Output: b: 5
        
        ?>

        

</body>
</html>