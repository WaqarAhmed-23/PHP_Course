<!-- ******** Loops in PHP ******** -->
<?php
/* Types of loops:
1st--> While loop;
2nd--> For loop;
3rd--> Do-while loop;
4th--> Foreach loop; */
// While loop;
echo "While loop in PHP: <br>";
/* $i = 0;
    while($i < 10){
    echo "The value of i is:";
    echo $i + 1;
    echo"<br>";
    $i++;
} */

// This is called as dey run;
$i = 0;
$j = 4;
while($i < 100 && $j < 6){
    echo "The value of i is:";
    echo $i + 1;
    echo"<br>";
    $i += 3;
    $j += 4;
}


?>