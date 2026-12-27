<?php

require_once '../Config/Connection/db_connect.php';

try {
  $stmt = $pdo->query("SELECT name, email, review_text FROM user_review LIMIT 3");
  $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  echo "Error fetching reviews: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php 
  require_once 'user_config.php';
  require_once 'usernav.php';
  ?>
  <title>CHIKARA</title>
</head>
<body>
  

<div class="main-banner">
    <div class="owl-carousel owl-banner">
      <div class="item item-1">
        <div class="header-text">
          <span class="category">Let's speak<em> with CHIKARA</em></span>
          <h2>Speak Out!<br>Be Brave and speak openly with our CHIKARA Team<br>
        </div>
      </div>
      <div class="item item-2">
        <div class="header-text">
          <span class="category">Dont't forget to <em>study JLPT </em></span>
          <h2>Let's Study Together to win the JLPT Exam!!Twice a year. Prepare for the exam.</h2>
        </div>
      </div>
      <div class="item item-3">
        <div class="header-text">
          <span class="category">Reading, <em>Classes</em></span>
          <h2>読解の　力<br>Understand complictated book with us and explore our Japanes cluture knowledge with us</h2>
        </div>
      </div>
    </div>
  </div>

  <div class="featured section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image">
            <img src="../Config/assets/images/intro.jpg" alt="">
            <a href=""><img src="../Config/assets/images/featured-icon.png" alt="" style="max-width: 60px; padding: 0px;"></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="section-heading">
            <h6>|    QUESTION &amp; Answer Section</h6>
            <h2>Best Study Partner &amp; Choice</h2>
          </div>
          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Where should I start my learning?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                Go to the <strong>Beginner level.</strong> Firstly, learn the Hiragana, Katakana and Romaji. After that, learn the expression of basic conversation. </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  What is the level in Japanes Language?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  There are <strong>5 levels</strong>, in Japanese Language.N5 is the beginner Level and N1 is the professional level.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Tell me about the Japanese Language Test?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                 Most famous tests are <strong>JLPT and NetTest</strong> . JLPT is held twice a year in July and December. NetTest is held in every even month of the year. 
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                 Which Text Book do you recommend to study Japanese?
                </button>
              </h2>
              <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                I really recommend the series of  <strong>Minna No Nihongo</strong> for the beginner level. For intermediate level and advanced level, you can pick the series of the book of <strong>Shinkensen Series, Mimikar Obokeru Series, Somatome Series.</strong>
                </div>
              </div>
            </div>

          </div>
        </div>
        <div class="col-lg-3">
          <div class="info-table">
            <ul>
              <li>
                <img src="../Config/assets/images/book_icon.png" alt="" style="max-width: 52px;">
                <h4>Avability<br><span>Can Study 24/7</span></h4>
              </li>
              <li>
                <img src="../Config/assets/images/timer_icon.png" alt="" style="max-width: 52px;">
                <h4>Accessibility<br><span>Life Time can watch</span></h4>
              </li>
              <li>
                <img src="../Config/assets/images/tool_icon.png" alt="" style="max-width: 52px;">
                <h4>Support Tool<br><span>Free PDF Book </span></h4>
              </li>
              <li>
                <img src="../Config/assets/images/help_icon.png" alt="" style="max-width: 52px;">
                <h4>Community<br><span>Ask question any time</span></h4>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>


 <!-- Review Section -->
 <div class="review-section" id="reviews">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="section-heading">
            <h6>| Reviews</h6>
            <h2>What Our Students Say</h2>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="review-cards">
            <?php foreach ($reviews as $review): ?>
              <div class="review-card">
                <h4><?php echo htmlspecialchars($review['name']); ?></h4>
                <p>Email: <?php echo htmlspecialchars($review['email']); ?></p>
                <p><?php echo htmlspecialchars($review['review_text']); ?></p>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="review-form-container">
            <form id="reviewForm" class="review-form" method="post">
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
              </div>
              <div class="form-group">
                <label for="feedback">Feedback</label>
                <textarea id="feedback" name="feedback" rows="4" required></textarea>
              </div>
              <button type="submit" class="btn">Leave a review</button>
            </form>
            <div id="formMessage"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript for handling form submission -->
  <script>
    document.getElementById('reviewForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        var form = event.target;
        var formData = new FormData(form);

        fetch('submit_review.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            var messageDiv = document.getElementById('formMessage');
            if (data.success) {
                messageDiv.innerHTML = `<p>${data.message}</p>`;
                form.reset(); // Clear the form
            } else {
                messageDiv.innerHTML = `<p>${data.message}</p>`;
            }
        })
        .catch(error => {
            var messageDiv = document.getElementById('formMessage');
            messageDiv.innerHTML = `<p>An error occurred: ${error.message}</p>`;
        });
    });
  </script>

  <!-- javascript folder  -->

<script src='https://kit.fontawesome.com/c8e4d183c2.js'></script>
<script src="../Config/vendor/jquery/jquery.min.js"></script>
  <script src="../Config/vendor/bootstrap/js/bootstrap.min.js"></script>
  <script src="../Config/assets/js/isotope.min.js"></script>
  <script src="../Config/assets/js/owl-carousel.js"></script>
  <script src="../Config/assets/js/counter.js"></script>
  <script src="../Config/assets/js/custom.js"></script>

  
</body>
</html>




