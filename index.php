<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CALCULATOR </title>
        <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
   <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
        <input type="number" placeholder="Enter the first number" name="number1">
<br>
<select name="operator" >
        <option value="add">+</option>
        <option value="subtract">-</option>
        <option value="divide">/</option>
        <option value="multiply">*</option>
</select>
<br>
<input type="number" placeholder="Enter the second number"name="number2" >
<br>
<button type="submit" class="cal">Calculate</button>
   </form> 
</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD']==="POST"){
//pick data from inputs 
//sanitising data to prevent js and sql injections 
    $number1=filter_input(INPUT_POST,'number1',FILTER_SANITIZE_NUMBER_FLOAT) ; 
    $number2=filter_input(INPUT_POST,'number2',FILTER_SANITIZE_NUMBER_FLOAT) ;
    $operator = htmlspecialchars($_POST['operator']);
    $value;
//error check incase nothing is put 
$errors=false;//boolean meaning no errors found 

if(empty($number1) || empty($number2) || empty($operator)){
    echo"<p class='red-text'> Please fill in all fields  </p> <br>";
    $errors=true;//boolean meaning errors are found  
    header("Location../index.php");
 }

if(!is_numeric($number1)|| !is_numeric($number2)){
    echo"<p class='red-text'> Please only write numbers   </p> <br>";
    $errors=true;
    header("Location../index.php");
}

//use calculator normally 
if (!$errors){
   switch($operator){
        case 'add':
        $value=$number1+$number2;
        echo"<p class='green-text'>The total is : $value </p> <br>";
        break;
        case 'subtract':
        $value=$number1-$number2;
         echo"<p class='green-text'>The total is : $value </p> <br>";
        break;
         case 'divide':
        $value=$number1/$number2;
        echo"<p class='green-text'>The total is : $value </p> <br>";
        break;
         case 'multiply':
        $value=$number1*$number2;
        echo"<p class='green-text'>The total is : $value </p> <br>";
        break;
        default:
        echo"<p class='red-text'> Oops something went wrong !!</p> <br>";
   }
}

}
