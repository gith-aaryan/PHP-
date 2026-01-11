<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- for loop-->
<?php 
/*
for (initialization; condition; increment/decrement) {
    // Code to be executed in each iteration
}
*/
for ($i = 1; $i <= 5; $i++) {
    echo "The number is: " . $i . "<br>";
}
?>

<!-- while loop-->

<?php
$i = 1; // Initialize a counter variable

while ($i <= 5) { // Condition: loop as long as $i is less than or equal to 5
    echo "Current value of i: " . $i . "<br>";
    $i++; // Increment the counter in each iteration
}
?>

<?php
$test = 5;
while($test <10 ){
    echo $test;
    $test++;
}
?>


<!-- do-while loop-->

<?php
# when the condition is true
$i = 1;
do {
    echo $i . "<br>";
    $i++;
} while ($i <= 5);
?>

<?php
# when th econdition is false , it can iterate the do block of code
$i = 1;
do {
    echo $i . "<br>";
    $i++;
} while ($i <= 5);
?>

<!-- foreach loop-->

<?php
#indexed array
$fruits = ["apple", "banana", "orange"];

echo "Iterating over values:<br>";
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
#associated arrays which has key => value pairs
echo "<br>Iterating over keys and values:<br>";
$student = ["name" => "Alice", "age" => 20, "major" => "Computer Science"];
foreach ($student as $key => $value) {
    echo $key . ": " . $value . "<br>";
}
?>
</body>
</html>