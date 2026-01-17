<!-- ******** Data types in PHP ******** -->
<?php
/* PHP data types:
1st--> String;
2nd--> Interger;
3rd--> Float;
4th--> Boolean;
5th--> Object;
6th--> Array;
7th--> NULL;
*/
$str_s = 'This is single qoutes string'; // Single qoutes string;
$str_d = "This is double qoutes string"; // Double qoutes string;
$income = 200; // Integer;
$income_min = -200; // Integer in negative sign;
$salary = 12.5; // Float;
$salary_min = -12.5; // Float in negative sign;
// Both are bool values;
$bool_1 = TRUE;
$bool_2 = FALSE;

// Object - Instences of classes;
// Employee is a class --> Waqar cab be one object;


$list = array("Waqar", "Ahmed", "Power", "Beast", 23); // Array;
$var = NULL; //NULL;

// Here var_dump() function will show the data type of a variable;
echo $str_s;
echo "<br>";

echo $str_d;
echo "<br>";

echo $income;
echo "<br>";

echo $income_min;
echo "<br>";

echo $salary;
echo "<br>";

echo $salary_min;
echo "<br>";

echo  var_dump($bool_1);
echo "<br>";

echo var_dump($bool_2);
echo "<br>";

echo $list;
echo "<br>";
echo var_dump($list);
echo "<br>";
echo $list[0];
echo "<br>";
echo $list[1];
echo "<br>";
echo $list[2];
echo "<br>";
echo $list[3];
echo "<br>";
echo $list[4];
echo "<br>";
echo $var;
echo "<br>";
echo var_dump($var);
?>