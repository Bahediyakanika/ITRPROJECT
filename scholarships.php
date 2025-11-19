<!-- divyanshi jain -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ApplyAid</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assests/css/scholarships.css">
  
</head>
<body>

    <!--Header-->
<?php
include("header.php");
?>

    <section class="erf"></section>
    
  <div class="container text-center">
    
    <h2 class="section-title">Choose the scholarship category:</h2>
    
    <section class="erfx"></section>
    <div class="category-wrapper">

      <!-- Merit-Based -->
      <a class="nav-link text-white" href="sch_details.php">
      <div class="category-btn">
        <i class="fas fa-award"></i>
        <div>Merit-Based</div></a>
      </div>

      <!-- Need-Based -->
       
      <a class="nav-link text-white" href="sch_details2.php">
      <div class="category-btn">
        <i class="fas fa-hand-holding-usd"></i>
        <div>Need-Based</div></a>
      </div>

      <!-- Sports Quota -->
      <a class="nav-link text-white" href="sch_details3.php">     
      <div class="category-btn">
        <i class="fas fa-futbol"></i>
        <div>Sports Quota</div></a> 
      </div>
    </div>
  </div>

    <section class="erfxq"></section>
    
<!-- Footer -->
<?php
include("footer.php");
?>

</body>
</html>
