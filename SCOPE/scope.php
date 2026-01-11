<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<!-- Local Variable-->
    <?php  
    function myfunction(){
        $localvar = "Hellow World! ";

        return $localvar;
    }
    echo myfunction();
    ?>

<!-- Accessing Global Variables-->
 
    <?php 
    #Code 1
    $test = "Daniel";
      function myfunction2($test){
        $localvar = "Hellow World! ";
        return $test;
    }
    echo $test;
    echo myfunction2("Daniel Krossing");
    ?>

<?php
#Code 2
$scope = " " ; 
function scope( string $str){
    global $scope;                                 // global scope
    return "Say hello to " . $str. "!";
}
echo scope('accesing global scope');
?>

     <?php
     #Code 3
    $globalVariable = "I am global";

    function accessGlobal() {
        global $globalVariable; // Using the global keyword
        echo $globalVariable;
    }

    function accessGlobalWithSuperglobal() {
        echo $GLOBALS['globalVariable']; // Using the $GLOBALS array
    }

    accessGlobal();
    accessGlobalWithSuperglobal();
    echo $globalVariable;
    ?>


<!-- Static Scope -->
    <?php 
    # code 1
    $staticscope = "PHP lanuguage";
    function myfunction3 ()
    {
        # declare a static variable 
        static $staticvar = 0;                  // static keyword is must for static function 

        # Increment the static variablee
        $staticvar++;
        
        # Use the static variable
        return $staticvar;

    }
    echo myfunction3();
    echo myfunction3();
    echo myfunction3();
    echo $staticscope
    ?>

    <?php
    # Code 2
        function myCounter() {
        static $count = 0;

        # decrement the values
        $count--;                        
        echo $count . "\n";
    }

    myCounter(); // Output: 1
    myCounter(); // Output: 2
    myCounter(); // Output: 3
    ?>

    <!-- Class Scope in PHP -->

    <?php
        class MyClass {
        public $publicProperty = "I am public.";   // Public Variable for propeeties

        # methods 
        public function publicMethod() {                 
            return "This is a public method.";
        }
    }

    $obj = new MyClass();
    echo $obj->publicProperty; // Accessible
    echo $obj->publicMethod(); // Accessible
   ?>




</body>
</html>