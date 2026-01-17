<!-- ******** Operators in PHP ******** -->
<?php
/* Types of operators:
1st--> Arithmatic operators;
2nd--> Asssimgment operators;
3rd--> Comparison operators;
4th--> Logical operators
*/
$a = 10;
$b = 2;

// Arithmatic operators;
echo "The value of $a + $b is:" . ($a + $b) . "<br>";
echo "The value of $a - $b is:" . ($a - $b) . "<br>";
echo "The value of $a * $b is:" . ($a * $b) . "<br>";
echo "The value of $a / $b is:" . ($a / $b) . "<br>";
echo "The value of $a % $b is:" . ($a % $b) . "<br>";
echo "The value of $a ^ $b is:" . ($a ^ $b) . "<br>";
echo "The value of $a ** $b is:" . ($a ** $b) . "<br>";

// Assingment operators;
echo "The value of a before changing:" . $a . "<br>";
$a += 2; // This will assing  a value to a in form of a = a + 2;
echo "The value of a is:" . $a . "<br>";

$a -= 2;
echo "The value of a is: " . $a . "<br>";

$a *= 3;
echo "The value of a is: " . $a . "<br>";

$a /= 3;
echo "The value of a is: " . $a . "<br>";

$a %= 3;
echo "The value of a is: " . $a . "<br>";

//Comparison operators;
$x = 10;
$y = 20;
echo "The value of x == y is:" . ($x == $y) . "<br>"; //This will return 1 if condition is TURE else blank str;
echo "The condition of x == y is:";
echo var_dump($x == $y) . "<br>";

echo "The value of x > y is:" . ($x > $y) . "<br>"; //This will return 1 if condition is TURE else blank str;

echo "The value of x < y is:" . ($x < $y) . "<br>"; //This will return 1 if condition is TURE else blank str;

echo "The value of x >= y is:" . ($x >= $y) . "<br>"; //This will return 1 if condition is TURE else blank str;

echo "The value of x <= y is:" . ($x <= $y) . "<br>"; //This will return 1 if condition is TURE else blank str;

echo "The value of x <= y is:" . ($x != $y) . "<br>"; //This will return 1 if condition is TURE else blank str;

//Logical operators;
$bool_1 = TRUE;
$bool_2 = FALSE;

echo ($bool_1 and $bool_2) . "<br>"; // This will return 1 if condition is TURE else blank str;
echo "The value of bool_1 and bool_2 is: ";
echo var_dump($bool_1 and $bool_2) . "<br>";
// Here we can write and operator like that: (and or &&);
echo var_dump($bool_1 && $bool_2) . "<br>";

echo ($bool_1 or $bool_2) . "<br>"; // This will return 1 if any one condition is TURE else blank str;
// Here we can write or operator like that: (or or ||);
echo ($bool_1 || $bool_2) . "<br>";

echo (!$bool_1) . "<br>"; // This will convert TRUE into FALSE;
echo "The value of not (!) bool_1 is :";
echo var_dump(!$bool_1) . "<br>";

?>