<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ApplyAid</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assests/css/style.css">
  <!-- js -->
  <script src="assests/js/script.js"></script>
  <!-- fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@300;500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  
</head>

<body>

    <!--Header-->
     <nav class="navbar navbar-expand-lg navbar-light px-4 shadow-lg fixed-top bg-light">
    
            <a class="navbar-brand text-primay fw-bold" href="home.php">ApplyAid Portal</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">

          <ul class="navbar-nav gap-3">
                <li class="nav-item "><a class="nav-link" href="home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="faq.php">FAQs</a></li>
                <li class="nav-item"><a class="nav-link" href="login.html">Scholarships</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>

    </div>
    <a href="login.html" style="background-color: #1a237e;" class="btn btn-primary">Login</a>
    </nav>
    <!--Hero Section-->
    <section class="hero-section">

        <div class="text-center">

      <div class="mb-3">

        <i class="fas fa-graduation-cap fa-3x text-primay"></i>

      </div>

            <h1 class="fw-semibold hgj">Scholarship Application Portal</h1>

             <p class="lead">
        Empowering academic excellence through accessible funding opportunities.<br>
        Apply securely, track your progress, and unlock your educational potential.
      </p>
      
      <div class="hero-buttons mt-4">

        <a class="btn btn-primary" href="login.html">Apply for Scholarship</a>
      </div>

      </div>

    </section>

    <!--Why choose section-->

    <section class="why-choose py-5 px-4">

        <div class="container">

            <h1 style="font-family: barlow condensed;" class="fw-semibold ant text-primay">Why Choose Our Scholarship Portal</h1>
            <p class="lead">Streamlined application process designed for student success.</p>
        
        <div class="row text-start g-4">

            <div class="col-md-4">

                <div class="icon-box mb-4 mt-4"><i class="fas fa-shield-alt"></i></div>
                <h3 class="fw-semibold">Secure Application Process</h3>
                <p class="lead">Bank-level encryption ensures your personal and academic information remains protected throughout the application process.</p>

            </div>
            
             <div class="col-md-4">

                <div class="icon-box mb-4 mt-4"><i class="fas fa-bell"></i></div>

               <h3 class="fw-semibold">Real-Time Application Tracking</h3>
            <p class="lead"> Monitor your application status, receive instant notifications, and stay informed about important deadlines and updates.</p>

            </div>

             <div class="col-md-4">

                <div class="icon-box mb-4 mt-4"><i class="fas fa-heart"></i></div>

                <h3 class="fw-semibold">Comprehensive Support</h3>
                <p class="lead">Access dedicated support resources, application guides, and personalized assistance throughout your scholarship journey.</p>
            
            </div>

        </div>

        </div>

    </section>

    <section class="apply-section">

  <div class="container">

    <h2 class="apply-title">Ready to Apply for <br>Your Scholarship?</h2>
    <p class="apply-description md-4 mt-5 lead">
      Join thousands of students who have successfully secured funding for their education.
      Start your application today and take the first step towards achieving your academic goals.
    </p>

    <div class="apply-buttons">

      <a href="login.html" class="btn-primary">Start Application</a>
      
      <a href="#" class="btn-link">Learn More About Eligibility</a>

    </div>

  </div>

</section>

    <section class="erf"></section>

<!-- Footer -->
<?php
include("footer.php");
?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>


</body>
</html>