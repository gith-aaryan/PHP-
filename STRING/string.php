<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- In PHP, a string is a fundamental data type used to represent a sequence of characters. It is essentially text data, which can include letters, numbers, symbols, and even special characters. Strings are crucial for handling and manipulating textual information within PHP applications. 
 -->
    
<!-- strlen() -->
<?php
$string = "hellow world!";
echo strlen($string);              // character length of string
?>

    <?php
    $name = "Alice";
    $singleQuoteString = 'Hello, $name!'; 
    $literalQuote = 'It\'s a beautiful day.'; // Output: It's a beautiful day.
    echo $literalQuote;
    ?>


<!-- strpos()-->

<?php
$text = "Hello, world! This is a test.";

// Find the position of "world"
$pos1 = strpos($text, "world");
echo "Position of 'world': " . $pos1 . "\n"; // Output: Position of 'world': 7

// Find the position of "test" starting from a specific offset
$pos2 = strpos($text, "test", 15);
echo "Position of 'test' (offset 15): " . $pos2 . "\n"; // Output: Position of 'test' (offset 15): 20

// Search for a non-existent substring
$pos3 = strpos($text, "PHP");
if ($pos3 === false) {
    echo "'PHP' not found.\n"; // Output: 'PHP' not found.
}

// Case-sensitive search
$pos4 = strpos($text, "hello");
if ($pos4 === false) {
    echo "'hello' (lowercase) not found because it's case-sensitive.\n"; // Output: 'hello' (lowercase) not found because it's case-sensitive.
}
?> 

<!-- str_replace()-->

 <?php
$value = "say hii";
echo str_replace("hii" , "helloww " , $value);
?>

<!-- strtoupper() , strtolower() -->

<?php
$chararcter = "good morning! ";
$chararcter2 = "HAVE A NICE DAY ";

echo strtoupper($chararcter);
echo strtolower($chararcter2);
?>

<!--substr() -->

<?php
$string = "fullstack development";
echo substr($string , 2 , -3 ); // 2 refers escape the starting two letter & -3 refers escape the end of the three letters 
?>

<!-- explode--->
<?php
$string = 'PHP LANGUAGE';
print_r(explode(" ", $string))
?>



<!--maths function() -->
<?php
// Absolute value
$absoluteValue = abs(-10); // 10

// Rounding
$roundedUp = ceil(4.3); // 5
$roundedDown = floor(4.7); // 4
$roundedNearest = round(4.5); // 5

// Square root
$squareRoot = sqrt(25); // 5

// Power
$powerResult = pow(2, 3); // 8 (2 to the power of 3)

// Sine (requires radians)
$sineValue = sin(M_PI / 2); // 1 (sine of 90 degrees)

// Number formatting
$formattedNumber = number_format(1234567.89, 2); // "1,234,567.89"

// Random number
echo rand(1 , 99)
?>

<!--reverse -->

<?php 
$array = ["apple " , 'banana' , "orange"];
print_r(array_reverse($array));
?>

<!-- array_merge
Elements from subsequent arrays are appended to the end of the first array.
-->
<?php
$array1 = ['apple', 'banana'];
$array2 = ['orange', 'grape'];

$mergedArray = array_merge($array1, $array2);
print_r($mergedArray);
?>


<!-- date() -->
<?php 
echo date("Y-m-d H:i:s");
/*
Common format characters:
Y: Four-digit year (e.g., 2025)
m: Month with leading zeros (e.g., 01 to 12)
d: Day of the month with leading zeros (e.g., 01 to 31)
H: Hour in 24-hour format with leading zeros (e.g., 00 to 23)
i: Minutes with leading zeros (e.g., 00 to 59)
s: Seconds with leading zeros (e.g., 00 to 59)
l (lowercase L): Full day of the week (e.g., Monday)
F: Full month name (e.g., December)
U: Unix timestamp (seconds since the Unix epoch)
*/

?>

<?php 
echo time() // Returns the current time measured in the number of seconds since the Unix Epoch (January 1 1970 00:00:00 GMT).
?>

<?php 
$date = "2023-04-11 12:00:00";
echo strtotime($date);  // timestamp
?>


</body>
</html>