<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- if  statement -->
<?php
if ($age > 18) {
    echo "Adult";
}
?>

<!--  if-else statements-->
  <?php
  if ($age >= 18) {
    echo "Adult";
} else {
    echo "Minor";
}
?>

<!-- elif statements--> 
 <?php
 if ($score >= 90) {
    echo "Grade A";
} elseif ($score >= 75) {
    echo "Grade B";
} else {
    echo "Grade C or lower";
}
?>


<!-- Switch-break -->
<?php
$role = "admin";
switch ($role) {
    case 'admin':
        echo "Welcome Admin";
        break;
    case 'editor':
        echo "Welcome Editor";
        break;
    default:
        echo "Welcome Guest";
}
?>

<!-- match -->
<?php
$bool = true;
$a = 1;

$result = match($a){
    1,3,5 => "Variable is equal to one",
    2,4 => "not equal to one",
    default => "none were a match"
};
echo $result;
?>


</body>
</html>