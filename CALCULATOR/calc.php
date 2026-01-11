<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">

        <input type="number" name="num01" placeholder="Number One" > 

        <select name="operator" >
            <option value="add">+</option>
            <option value="subs">-</option>
            <option value="mult">*</option>
            <option value="div">/</option>
        </select>

        <input type="number" name="num02" placeholder="Number two" >

        <button>Calculate</button>

        <?php
        # sanitizing data what the user input serves by  client side
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $num01 = filter_input(INPUT_POST, "num01" , FILTER_SANITIZE_NUMBER_FLOAT);
            $num02 = filter_input(INPUT_POST, "num02" , FILTER_SANITIZE_NUMBER_FLOAT);
            $operator = htmlspecialchars($_POST["operator"]);

        }

        # error handlers
        $errors = false;

        if (empty($num01) || empty($num02) || empty($operator)) {
            echo "<p> Please, Fill the required fields! </p>";
            $errors = true;
        
        }
        if (!is_numeric($num01) || !is_numeric($num02)) {
            echo "Only writes numbers!" ;
            $errors = true;
            
        }
        if (!$errors) {
            # $value = 0;
            switch($operator){
                case "add":
                    $value = $num01 + $num02;
                    break;

                case "subs":
                    $value = $num01 - $num02;
                    break;

                case "mult":
                    $value = $num01 * $num02;
                    break;

                case "div":
                    $value = $num01 / $num02;
                    break;

                    default:
                    echo "<p> Something went wrong! </p>";
            }
            echo " <p> Result = " . $value . "</p>" ;
        }

        ?>

    </form>  <!-- method tell us how we want submit this data by 'get' or 'post' methods -->
</body>
</html>