<!-- ******** Varibales in PHP ********  -->
<?php
// Keywords in php  are not case sensitive;
// Echo, ECHO, eCHo, echo "Like that";
// A variables in PHP is starts with a Dollar($);
// Variables are case sansetive in PHP;
$name = "waqar";
$income =  100;
echo "A student who's name is $name has $income incom per day! <br>";
echo "$name is a good boy <br>";
echo "$name is a feal gangsta ";
?><hr>
<!-- ******** Rules for createing a varibles in PHP ******** -->
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Title</title>
  </head>
  <body>
    <h1><?php echo "Hello world"; ?></h1><hr>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">
    <?php 
    // This is navbar
    echo "Navbar";
    ?> 
</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Link</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Dropdown
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Action</a>
          <a class="dropdown-item" href="#">Another action</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#">Something else here</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
      </li>
    </ul>
    <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
  </div>
</nav><hr>
 <div class="container my-3">
    <h2>More on PHP variables</h2>
    <h4>Rules for creating variables in PHP:</h4>
    <ul>
      <li>Starts witha $ sign</li>
      <li>Cannot starts with a number</li>
      <li>Must start with a latter or a underscore character</li>
      <li>Can only contains alphanumeric characters & underscrore</li>
      <li>Variables in PHP are case sensitive</li>
      <?php $name = "Waqar"; echo $name; ?>
    </ul>
  </div> 
</body>
</html>