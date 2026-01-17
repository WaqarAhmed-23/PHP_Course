<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation Letter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    




<?php
// define variables and set to empty values
$materials = $to =$sub = $amount = $reAdd="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $to = test_input($_POST["to"]);
  $materials= test_input($_POST["matr"]);
  $amount = test_input($_POST["rS"]);
  $sub = test_input($_POST["sub"]);
  $reAdd = test_input($_POST['Radd']);
  $date = test_input($_POST['date']);

}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

// if (isset($_POST['submit'])){
//     if(!empty($_POST['Quotations'])) {
//         $selected = $_POST['Quotations'];
//         echo 'You have chosen: ' . $selected;
//       } else {
//         echo 'Please select the value.';
//       }
//     }



// echo "<h2>Your Input:</h2>";
// echo $to;
// echo "<br>";
// echo $materials;
// echo "<br>";
// echo $amount;
// echo "<br>";
// echo $sub;
// echo "<br>";
// ?>


<h1>sana scrap traders</h1>
<div class="logo">
  <img src="img/logo.png" alt="">
</div>
<p>Dealers in: All Kinds of Furniture, & Plywood, A. C. Plants, Lift Wastage Paper,Raddi,<br>
 Machinery, Motor, Electrical Items, All Disposal Items & Shifting & Demolition</p>
<small>ADD: Shop No.3,Ground Floor , 77/81, Municiple Tenements, Sukhlaji Street, Kamathipura Mumbai Central, Mumbai City MH</small> <br>
<div class="mail">
  <p>Email:-sanascraptraders@gmail.com</p>
  <p>Mobile No:- 9892032865 </p>
  <p>GSTIN No: 27BBJPS3963F1Z9</p>
</div>
<br><br>
<div class="content">
  To,
  <h3> 
  <?php 
  echo $to; 
  echo "<br>";
  ?>
  </h3>
  <h4>
  <?php
  echo $reAdd;
  echo "<br>";
  echo "<br>";
  ?>
  </h4>
<div class="date">
  Date:- <u><?php echo $date; echo "<br>"; ?></u>
</div>
<div class="sub">
  <h2>
  <br>
    Sub:-
    <?php 
    echo $sub;
    echo "<br>";
    ?>
  </h2>
</div>
</div>
<div class="mater">
  <span> <b>Dear sir/madam,</b><br>
<p class='all_details'> I am proprietor of SANA SCRAP TRADERS ,In your respective store , As we have inspected and visited to your respective site, there materials such as <?php echo $materials ?>  
I am giving this quotation regarding for disposal scrap  materials, to your shop.
So I am giving this quotation, please kindly let me know to do  work for your esteemed company. 
I shall pay which is our competitive and suitable amount </p>
</span>
</div>
</div>

<footer>
  <tr>Thanking You</tr>
</footer>
</body>
</html>






























<div class="print no-print" >
        
        <button onclick="printpage()" id="printbtn">print</button>
        <p>Note<span class="extra"></span> <span style="color:red"> &nbsp;Please Make Sure to take print out or save pdf in A4 size paper.</span></p>
    </div>
<script>
    function printpage(){
    var printb = document.getElementsByClassName("print")[0];
    printb.style.visibility='hidden';
    window.print()
    printb.style.visibility='visible';
}

</script>