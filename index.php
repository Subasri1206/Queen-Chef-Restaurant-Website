<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Queen Chef Restaurant</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="style.css">
  
</head>
<body>
<?php include_once "header.php"?> 
<header class="bg-image text-dark text-center  " id="home">
    <div class="container-fluid welcome mt-5 pt-5  ">
    </header>
  <!-- Home Section -->
  <section class="container-fluid ho ">
  <div class="row align-items-center">
      <div class="col-md-6 p-5">
        <h2 class="rest">Welcome to our Restaurant</h2>
        <p>Queen Chef Restaurant was founded in <b>2005</b> with a mission to deliver authentic flavors to every food lover. With years of culinary experience, our chefs prepare each dish with passion and excellence.An overview of <b>Queen Chef</b>,a mordern Indian restaurant thet brings the <b>richness of traditional Indian cuisine to life.</b>The restaurant aims to provide customers with a memorable dining experience through <b>authentic flavors,warm hospitality,and a culturally immersive environment.</b>Enjoy a royal dining experience with authentic Indian cuisine served with love and tradition.</p>
        </p>
      </div>
      <div class="col-md-6 mt-2 mb-2">
        <img src="images/ori.PNG" class="img-fluid rounded shadow" alt="Queen Chef Restaurant">
      </div>
    </div>
</section>
<section class="container p-5 bg-light text-center " id="fssai">
  <div class="row justify-content-center">
  <h3 class=" text-danger fw-bold">FSSAI Approved Certificate</h3>
  <p class="text-muted italic">Food Safety & Standards Authority of India</p>
  <div class="row justify-content-center mt-4">
    <div class="col-md-8">
      <ul class="list-unstyled">
        <li><strong>License No:</strong> 22223028000424</li>
        <li><strong>Issued Date:</strong> 29-Dec-2023</li>
        <li><strong>Valid Till:</strong> <span class="text-success">28-Dec-2026</span></li>
        <li><strong>Issued By:</strong> FSSAI, Government of India</li>
      </ul>
    </div>
  </div>
  <a href="images/fssai-sample-2025-26.jpg" class="btn btn-outline-success mt-3" download>
    View Certificate
  </a>
</section>
<h1 class="main-heading">About Us</h1>
<div class="container-fluid ">
<div class="accordion" id="aboutAccordion">
    <!-- OUR STORY -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        <img src="images/ourstory.PNG" alt="Story Icon" width="50" height="50">
        OUR STORY
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
      data-bs-parent="#aboutAccordion">
      <div class="accordion-body">
      Queen Chef Restaurant was founded in 2005 with the vision of bringing authentic Indian flavors to everyone’s table. What started as a small kitchen has now grown into a beloved restaurant known for its warm hospitality and delicious cuisine.
      </div>
      </div>
    </div>
  </div>
<!-- OBJECTIVE -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
        <img src="images/objectives.PNG" alt="Objective Icon" width="50" height="50">
        OBJECTIVE
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
      data-bs-parent="#aboutAccordion">
      <div class="accordion-body">
      Our main objective is to serve hygienic, tasty, and freshly cooked meals that capture the true essence of Indian tradition, while maintaining high standards of customer service and ambiance.
      </div>
    </div>
  </div>
<!-- WHY CHOOSE US -->
  <div class="accordion-item mb-5">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button collapsed d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse"
        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
        <img src="images/whychoose.PNG" alt="Choose Us Icon" width="50" height="50">
        WHY DO YOU CHOOSE US?
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
      data-bs-parent="#aboutAccordion">
      <div class="accordion-body">
      From top-notch chefs to quality ingredients and cozy ambiance, Queen Chef offers a dining experience like no other. We care deeply about our guests and constantly strive to exceed expectations.
      </div>
    </div>
  </div>
</div>
<section class="container-fluid py-5" id="offers">
    <h2 class="text-center offs ">Special Offers</h2>
     
    <div class="row g-2" >
      <?php
        $dishes = [
          ['img' => 'images/drinks.PNG', 'name' => '🎉 Combo Offer: Buy 1 Briyani + 1 Drink = ₹270 only!'],
          ['img' => 'images/festival.PNG', 'name' => '🎊 Festival Offer: 15% OFF on orders above ₹500'],
          ['img' => 'images/dinner.PNG','name'=>'👨‍👩‍👧‍👦 Family Pack: 4 Meals + 4 Drinks = ₹899'],
         
        ];

        foreach ($dishes as $dish) {
          echo "<div class='col-md-4 g-2 bg-dark p-3 rounded shadow'>
                  <div class='card h-100'>
                    <img src='{$dish['img']}' class='card-img-top  h-100' alt='{$dish['name']}'>
                    <div class='card-body'>
                      <h5 class='card-title'>{$dish['name']}</h5>
                    </div>
                  </div>
                </div>";
        }
      ?>
    </div>
</section>
<script src="js/bootstrap.js"></script>
<?php include_once "footer.php"?>
</body>
</html>      
  