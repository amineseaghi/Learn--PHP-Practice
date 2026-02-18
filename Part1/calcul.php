<?php 

$number1 = $_GET['number1'];
$number2 = $_GET['number2'];
$op = $_GET['op'];


if(empty($number1)){
    $result = "number1 is empty";
}elseif(empty($number2)){
    $result = "number2 is empty";
}elseif(empty($op)){
    $result = "enter your Oprération";
}else{
    if($op === "+"){
    $result = $_GET['number1'] + $_GET['number2'];
    }elseif($op === "-"){
    $result = $_GET['number1'] - $_GET['number2'];
    }elseif($op === "*"){
    $result = $_GET['number1'] * $_GET['number2'];
    }elseif($op === "/"){
    $result = $_GET['number1'] / $_GET['number2'];
    }
}







?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Calculator</title>
</head>
<body>
    
    <div class="container">
        <form action="calcul.php" method="GET" class="form">
            <div>
                <label>Enter Number 1 :</label>
                <input type="number" name="number1" class="form-control">
            </div>
            <div>
                <label>Enter Number 2 :</label>
                <input type="number" name="number2" class="form-control">
            </div>
            <br>
            <div>
                <label>Operation :</label>
                <input type="text" name="op" class="form-control">
            </div>
            <br>
            <div class="alert alert-success">
                <?php echo $result ?>
            </div>
            <br>
            <input type="submit" class="btn btn-primary">
        </form>
    </div>


</body>
</html>