<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Queen Chef Restaurant</title</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include_once "header.php"; ?>
<h1 class="main-heading text-center">About Us</h1>
<div class="container-fluid " >
<div class="accordion" id="aboutAccordion">
    <!-- OUR STORY -->
  <div class="accordion-item ">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        <img src="images/ourstory.PNG" alt="Story Icon" width="50" height="50">
        OUR STORY
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
      data-bs-parent="#aboutAccordion">
      <div class="accordion-body fw-b">
      Queen Chef Restaurant was founded in 2005 with the vision of bringing authentic Indian flavors to everyone’s table. What started as a small kitchen has now grown into a beloved restaurant known for its warm hospitality and delicious cuisine.
      </div>
    </div>
  </div>
<!-- OBJECTIVE -->
  <div class="accordion-item  ">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        <img src="images/objectives.PNG" alt="Objective Icon" width="50" height="50">
        OBJECTIVE
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
      data-bs-parent="#aboutAccordion">
      <div class="accordion-body  fw-b">
      Our main objective is to serve hygienic, tasty, and freshly cooked meals that capture the true essence of Indian tradition, while maintaining high standards of customer service and ambiance.
      </div>
    </div>
  </div>
<!-- WHY CHOOSE US -->
  <div class="accordion-item mb-5 fw-b">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button collapsed d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        <img src="images/whychoose.PNG" alt="Choose Us Icon" width="50" height="50">
        WHY DO YOU CHOOSE US?
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
      data-bs-parent="#aboutAccordion">
      <div class="accordion-body fw-b">
      From top-notch chefs to quality ingredients and cozy ambiance, Queen Chef offers a dining experience like no other. We care deeply about our guests and constantly strive to exceed expectations.
      </div>
    </div>
  </div>
</div>
<script src="js/bootstrap.js"></script>
<?php include_once "footer.php"?>
</body>
</html>      
  
