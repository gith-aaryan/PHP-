<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- CONSTANT IN PHP -->

<!-- define()
 The define() function is used to define a constant at runtime. 
  -->
 <?php
define("PI" , 3.14);
define('IS_ADMIN' , "true");
define("NAME" , "Aryan");
echo PI;

# accesing the constant propeties and methods inside the function likewise global variable
function myfunc(){
     echo PI;
}
myfunc();

?>

<!-- const
The const keyword is used to declare a constant at compile time. It is typically used for constants within the global scope or within classes (class constants). 
-->
<?php
const MAX_VALUE = 100;
const SITE_NAME = " My Website";

echo MAX_VALUE;
echo SITE_NAME;

class MyClass {
    const CLASS_CONSTANT = " This is a class constant";
}

echo MyClass::CLASS_CONSTANT;
?>


</body>
</html>