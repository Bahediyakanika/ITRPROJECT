<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ApplyAid</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assests/css/faq.css">
</head>
<body>

    <!--Header-->
<?php
include("header.php");
?>
    <section class="erf"></section>
  <h2>Frequently asked questions</h2>

  <div class="accordion-container">
    <div class="section-heading">General Questions</div>
    <div class="accordion" id="faqGeneral">
      <!-- FAQ 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q1">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a1">
            What types of scholarships are available on this portal?
          </button>
        </h2>
        <div id="a1" class="accordion-collapse collapse" data-bs-parent="#faqGeneral">
          <div class="accordion-body">
            This portal offers scholarships across various categories including:<br>
            • Merit-Based (for academic excellence)<br>
            • Need-Based (for financial support)<br>
            • Sports Quota (for athletic achievements)<br>
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q2">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a2">
            Can I apply for more than one scholarship at a time?
          </button>
        </h2>
        <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqGeneral">
          <div class="accordion-body">
            Yes, you can apply for multiple scholarships if you meet the eligibility criteria for each.
            However, the final awarding depends on the specific terms and conditions of the providers.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q3">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a3">
            Are these scholarships only for Indian students?
          </button>
        </h2>
        <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faqGeneral">
          <div class="accordion-body">
            Most scholarships listed here are for Indian citizens studying in Indian institutions.
            International scholarships will be specifically marked and described in detail.
          </div>
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q4">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a4">
            What is the best time to apply for scholarships?
          </button>
        </h2>
        <div id="a4" class="accordion-collapse collapse" data-bs-parent="#faqGeneral">
          <div class="accordion-body">
            The best time to apply is well before the deadline mentioned for each scholarship.
            Most applications open 2–3 months in advance.
          </div>
        </div>
      </div>
    </div>

    <div class="section-heading">Application Process</div>
    <div class="accordion" id="faqApply">
      <!-- FAQ 5 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q5">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a5">
            How do I apply for a scholarship through this portal?
          </button>
        </h2>
        <div id="a5" class="accordion-collapse collapse" data-bs-parent="#faqApply">
          <div class="accordion-body">
            Click on the “Apply” button under each scholarship. It redirects you to the official application page where you can register and submit required documents.
          </div>
        </div>
      </div>

      <!-- FAQ 6 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q6">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a6">
            What documents are generally required while applying?
          </button>
        </h2>
        <div id="a6" class="accordion-collapse collapse" data-bs-parent="#faqApply">
          <div class="accordion-body">
            Common documents include:<br>
            • Recent passport-size photograph<br>
            • All mark sheets<br>
            • Identity proof (Aadhaar/PAN)<br>
          </div>
        </div>
      </div>

      <!-- FAQ 7 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q7">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a7">
            Is there any application fee?
          </button>
        </h2>
        <div id="a7" class="accordion-collapse collapse" data-bs-parent="#faqApply">
          <div class="accordion-body">
            No, applying for scholarships listed on this portal is free of cost unless stated otherwise by the external scholarship provider.
          </div>
        </div>
      </div>
    </div>

    <div class="section-heading">Eligibility and Selection</div>
    <div class="accordion" id="faqEligibility">
      <!-- FAQ 8 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q8">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a8">
            Who can apply for merit-based scholarships?
          </button>
        </h2>
        <div id="a8" class="accordion-collapse collapse" data-bs-parent="#faqEligibility">
          <div class="accordion-body">
            Students with high percentages or ranks in their academic exams pursuing higher education are eligible. Specific performance criteria are mentioned per scholarship.
          </div>
        </div>
      </div>

      <!-- FAQ 9 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q9">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a9">
            What is considered as financial need for need-based scholarships?
          </button>
        </h2>
        <div id="a9" class="accordion-collapse collapse" data-bs-parent="#faqEligibility">
          <div class="accordion-body">
            Students with a family annual income below ₹2.5–₹5lakhs (depending on the scholarship) are considered financially needy. A valid income certificate is required.
          </div>
        </div>
      </div>

      <!-- FAQ 10 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q10">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a10">
            What are sports quota scholarships?
          </button>
        </h2>
        <div id="a10" class="accordion-collapse collapse" data-bs-parent="#faqEligibility">
          <div class="accordion-body">
            These are for students who have excelled in sports at zonal, state, or national levels. Participation proof and certificates are necessary.
          </div>
        </div>
      </div>
    </div>

    <div class="section-heading">Other Common Questions</div>
    <div class="accordion" id="faqOther">
      <!-- FAQ 11 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q11">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a11">
            How will I know if I’m selected for a scholarship?
          </button>
        </h2>
        <div id="a11" class="accordion-collapse collapse" data-bs-parent="#faqOther">
          <div class="accordion-body">
            You will be notified via email or SMS on your registered details. You can also check your application status on the official scholarship site.
          </div>
        </div>
      </div>

      <!-- FAQ 12 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q12">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a12">
            Can I edit my application after submission?
          </button>
        </h2>
        <div id="a12" class="accordion-collapse collapse" data-bs-parent="#faqOther">
          <div class="accordion-body">
            Usually no. Most portals don’t allow edits post submission. Always review carefully before submitting.
          </div>
        </div>
      </div>

      <!-- FAQ 13 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q13">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a13">
            What happens if I miss the deadline?
          </button>
        </h2>
        <div id="a13" class="accordion-collapse collapse" data-bs-parent="#faqOther">
          <div class="accordion-body">
            Late applications are not accepted. You may apply in the next cycle if it's offered annually.
          </div>
        </div>
      </div>

      <!-- FAQ 14 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="q14">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a14">
            Are scholarships renewable every year?
          </button>
        </h2>
        <div id="a14" class="accordion-collapse collapse" data-bs-parent="#faqOther">
          <div class="accordion-body">
            Some scholarships are renewable based on academic performance and attendance. Check renewal conditions on the official page.
          </div>
        </div>
      </div>
    </div>
  </div>
  
    
    <section class="erf"></section>
    
    <section class="erf"></section>

<?php
include("footer.php");
?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>