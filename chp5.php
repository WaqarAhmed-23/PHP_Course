<!-- ******** String funtions in PHP ******** -->
<?php
$str = "This is PHP";
echo $str;echo "<br>";
echo strlen($str);echo "<br>";
// Here dot(.) is Concatination operator;
echo "The length of " . "my string is:" . strlen($str);// This will give the len of a string;
echo "<br>";
echo str_word_count($str); echo "<br>";// This will count the words of a string;
echo strrev($str);echo "<br>";// This will reverse the string;
echo strpos($str, "is");echo "<br>";// Thsi will find the index num of a string on frist ouccurance basis;
echo str_replace("is", "at", $str);echo "<br>";// This will replace the string in form of:("Main_content", Replace_cont, $variable);
echo str_repeat($str,10); echo "<br>";//Thisi will repeat a string in for of:($var, Num_of_times like:100);
echo "<pre>";
echo rtrim("            |Close the tab|            ");echo "<br>";// This will remove the White_spaces from right side;
echo ltrim("            |Close the tab|            ");//This will remove the White_spaces from left side;
echo "</pre>";
?>