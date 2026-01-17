<!-- ******** If else statement in PHP ******** -->
<?php
// If else ladder;
$a = 23;
$b = 20;
if($a > $b){
    echo "The value of a is grater than b :)";
    echo "<br>";
}
else{
    echo "The value of a is not greater than b :(";
    echo "<br>";
}

// Elseif ladder with one if; 
$age = 106;
if ($age ==  18 ){
    echo " Welcome you are eligible :)";
    echo "<br>";
}
elseif($age > 18 && $age <= 45){
    echo "you are eligible :)";
    echo "<br>";
}
elseif($age > 45 && $age <= 100){
    echo "Sorry this is a time to leave company...";
}
elseif($age < 18 && $age > 12){
    echo "Sorry you are not eligilbe :(";
    echo "<br>";
}
elseif($age <= 12 && $age >= 1) {
    echo "You are child!";
    echo "<br>";
}
elseif($age < 1){
    echo "You are not born yet!";
    echo "<br>";
}
elseif($age > 100){
    echo "Please enter a correct age!";
    echo "<br>";  
}


// More than one if; 
$num = 106;
if ($num == 106){
    echo 'This is more than one if statement!';
    echo "<br>";
}
if ($num ==  18 ){
    echo " Welcome you are eligible :)";
    echo "<br>";
}
elseif($num > 18 && $num <= 45){
    echo "you are eligible :)";
    echo "<br>";
}
elseif($num > 45 && $num <= 100){
    echo "Sorry this is a time to leave company...";
}
elseif($num < 18 && $num > 12){
    echo "Sorry you are not eligilbe :(";
    echo "<br>";
}
elseif($num <= 12 && $num >= 1) {
    echo "You are child!";
    echo "<br>";
}
elseif($num < 1){
    echo "You are not born yet!";
    echo "<br>";
}
elseif($num > 100){
    echo "Please enter a correct number!";
    echo "<br>";  
}
?>