<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    $fruits = array("apple" , "banana" , "mango",);
    echo $fruits[2];

    $fruits[] = "cherry";   # assigning new value in an array
    echo $fruits[3];

    unset($fruits[2]);
    echo $fruits[2];
    ?>

    <?php
    $vegeies = ['brinjal' , 'carrot' , 'raddish', ];
    unset($vegeies[3]);  # The unset() built-in function in PHP serves to destroy specified variables, freeing up the memory they occupied. Its primary role is in memory management and maintaining code cleanliness by removing unnecessary data.
    echo $vegeies[3];
    echo $vegeies[1];

    ?>

    <?php
    # The array_splice() function in PHP manipulates an array by removing a portion of it and optionally replacing it with new elements. It also returns an array containing the elements that were removed.

    $sports = ["cricket" , "football" , "baseball" , "kho-kho" ];
    array_splice($sports, 0 , 2 ,);
    echo $sports[0]; # baseball index=0 
    ?>

    <?php
    ## objects like key:value pair
    $tasks = [
        "laundry" => "daniel",
        "trash" => "frida", 
        "vaccum" => "basse",
        "dishes" => "bella"

    ];
    echo $tasks["trash"];
    print_r($tasks);                  // print all values in key value pair

    echo count($tasks);  // The count() function returns the number of elements in an array

    echo sort($tasks);  // sorting the elements in ascending order like A-Z , 0-9 
    print_r($tasks);

    ?>

    <?php
    $nums = [5 , 7, 9 , 11 ];
    array_push($nums, "13"); # The array_push() function adds one or more elements to the end of an array. 

    print_r($nums);
    echo $nums[13]; 
    ?>

   <?php
   $fruits = ["apple", "orange"];
   array_push($fruits, "mango", "banana");
   print_r($fruits);
   ?>


   <?php
   $equipments = ["pen" , "pencil" , "eraser" , ""];
   array_splice($equipments , 2 , 0 , "sharpner");
   print_r($equipments);
   ?>


   <?php
   $equipments = ["pen" , "pencil" , "eraser" , ];
   $nums = [5 , 7, 9 , 11 ];
   array_splice($equipments , 2 , 0 , $nums);
   print_r($equipments);
   ?> 


    
</body>
</html>