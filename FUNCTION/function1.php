<?php
declare(strict_types=1);  // type declarations

use LDAP\Result;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
# hello function
function sayHello(){
    return "Say hello to all students";
}
echo sayHello();
?>


<?php
function sayHellow($name){
    return "Say hello to " . $name. "!";
}
echo sayHellow("Daniel");
?>

<?php
function sayHellow2( string $name){
    return "Say hello to " . $name. "!";
}
echo sayHellow2('Arryan');
?>


<?php
function calculator( int $num1,  int $num2){
    $result = $num1 + $num2;
    return $result;
}
 $output = calculator(2,5);
 echo $output;
?>

<?php
$scope = " " ; 
function scope( string $str){
    global $scope;                                 // global scope
    return "Say hello to " . $str. "!";
}
echo scope('accesing global scope');
?>

</body>
</html>