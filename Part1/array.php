<form action="array.php" method="GET">
    <input type="text" name="name">
    <input type="submit">
</form>


<?php

$name = $_GET['name'];


//$family = array("father", "mother", "brother");

//Associative Array:
$family = ["Programmer" => "Amine", "Designer" => "Anass", "Gamer" =>"Abdallah"];
$score = [
    "Anass" => ["Score" => "18", "Grade" => "C"],
    "Abdallah" => ["Score" => "19", "Grade" => "B"], 
    "Amine" => ["Score" => "20", "Grade" => "A"]
    ];

echo "Score :". $score[$name]["Score"];
echo "<br>";
echo "Grade :". $score[$name]["Grade"];

//$family[1] = "love";
//$family[3] = "sister";

//echo $family[1];
//echo $family[3];
//echo count($family); // count tat9ol 3tini a3dad l family.

?>