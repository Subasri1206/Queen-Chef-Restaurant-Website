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
<section class="container-fluid py-5" id="offers">
    <h2 class="text-center off ">Special Offers</h2>
     
    <div class="row g-2" >
      <?php
        $dishes = [
          ['img' => 'images/drinks.PNG', 'name' => '🎉 Combo Offer: Buy 1 Briyani + 1 Drink = ₹270 only!'],
          ['img' => 'images/festival.PNG', 'name' => '🎊 Festival Offer: 15% OFF on orders above ₹500'],
          ['img' => 'images/dinner.PNG','name'=>'👨‍👩‍👧‍👦 Family Pack: 4 Meals + 4 Drinks = ₹899'],
         
        ];

        foreach ($dishes as $dish) {
          echo "<div class='col-md-4 g-2 bg-dark p-3 rounded shadow'>
                  <div class='card h-100 '>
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