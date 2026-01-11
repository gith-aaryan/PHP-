<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document_PHP</title>
</head>
<body>

    <main>
        <form action= "includes/formhandler.php"  method= "post">
            <label for="firstname"> Firstname?</label>
            <input type="text" id= "firstname" name= "firstname" placeholder="FIRSTNAME..."> <!--  // if we using required field on html input , in frontend we can manipulate over using browser , is not going to be any sort of security -->

             <label for="lastname"> Lastname?</label>
            <input type="text" id= "lastname" name= "lastname" placeholder="LASTNAME...">

            <label for="favouritepet"> Favourite Pet? </label>
            <select name="favouritepet" id="favouritepet">
                <option value="dog">Dog</option>
                <option value="cat">Cat</option>
                <option value="parrot">Parrot</option>
            </select>
            <button type="submit" > Submit </button>


        </form>
</main>

</body>
</html>