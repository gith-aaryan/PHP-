
<?php
// 1. print helllo world1
echo"hello world!";
?>


<body>
 <?php
 // 2. conditional statement
    if(true){
        echo"<p>hello php</p>";
    }
    ?>
</body>


<body>
    <?php 
    // optimal way to writing condtional satement in php 
    if(true) {?>
    <p>hello world</p>
    <?php }?>
</body>

<body>
    <p>Tihis is a <?php echo "AWESOME"; ?>  paragrapgh!  writing in HTML using </p>
    <?php echo "This is also a paragraph! in php " ; ?>
</body>

<body>
    <?php 
    $var = 'Aryan yadav';
    echo $var;
    ?>
</body>


<?php 
    // scalar types (contains one values)
    $string = 'daniel';
    $integer = "123";
    $float = "2.45"; 
    $bool = true;

    echo $string;
    echo $integer;
    echo $float;
    echo $bool;

    // Array type
    $names = array("daneil , julie , frida ")
    
?>

<?php
$name = "Aryan Yadav "
?>
<p> Hi! My name is <?php echo $name; ?> , and I'm learning PHP !</p>

<?php 
echo $_SERVER["DOCUMENT_ROOT"];
echo "<br>"; // breakline 
echo $_SERVER["PHP_SELF"];
echo "<br>";
echo $_SERVER["SERVER_NAME"];
echo "<br>";
echo $_SERVER['REQUEST_METHOD'];
echo "<br>";
if (isset($_GET['name'])) {
    echo $_GET['name'];
}

?>

<?php

echo "hello";
echo "world"
?>

<?php
// super global variables
// $_COOKIE[""];
// $_ENV[""];
// $_FILES[""];
// $_GET[""];
// $_POST[""];
// $_REQUEST[""];
// $_SERVER[""];

?>




