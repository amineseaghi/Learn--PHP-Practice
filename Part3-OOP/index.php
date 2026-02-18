<?php 

class Car {
    //Attributs 
    var $model;
    var $color;
    var $doors;

    function __construct($model, $color, $doors)
    {
        $this->model = $model;
        $this->color = $color;
        $this->doors = $doors;
    }

    function doors($i) {
        if($i === $this->doors){
            echo $this->model;
        }else{
            echo "No Car for the moment !";
        }
    }

}

class SportCar extends Car {
    var $sport;
    function __construct($model, $color, $doors, $sport)
    {
        $this->model = $model;
        $this->color = $color;
        $this->doors = $doors;
        $this->sport = $sport;
    }
}

$nissan = new Car("Micra", "Red", 2);
$toyota = new Car("Yaris", "White", 4);

$ford = new SportCar("Focus", "Black", 6, "Yes");

echo $ford->sport;


?>