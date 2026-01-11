<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<!-- multidimensional arrays-->
    <?php
    $food = [
        array("apple" , "mango"), 
        "banana",
        "cherry",

    ];
    echo $food[0] [0]; // apple
    echo $food[0] [1]; // mango
    echo $food[0]; // Array 

    ?>
    

<!-- Associative arrays can be declared using either the array() construct or the shorthand square bracket [] notation, using the => operator to associate keys with their corresponding values.-->

<?php
// Using array()
$person = array(
    "name" => "Alice",
    "age" => 30,
    "city" => "New York"
);

// Using shorthand []
$product = [
    "item_name" => "Laptop",
    "price" => 1200,
    "in_stock" => true
];
print_r($product);
?>

<!-- Array inside array -->
 <?php
 $food = [
    "fruits" => array("apple" , "banana" , 'cherry' , ),
    "meat" => array('chicken' , "fish", ),
    "vegtables" => array("cucumber" , 'carrot'),
 ];
echo $food["vegtables"][1];
 ?>

</body>


