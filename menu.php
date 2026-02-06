<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Queen Chef Restaurant</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  
</head>
<body>
<?php include_once "header.php"?>
<section class="container-fluid  py-5 muu" id="menu">
    <h2 class="text-center mee  ">Our Menu</h2>
    <h4 class="row ms-4 see">Non Veg items:</h4> 
    <div class="row g-2 ">
      <?php
        $dishes = [
          ['img' => 'images/tandoori.PNG', 'name' => 'Tandoori Chicken-₹220'],
          ['img' => 'images/mutton curry.PNG', 'name' => 'Mutton Curry-₹270'],
          ['img' => 'images/briyani.PNG','name'=>'Chicken Briyani-₹250'],
          ['img' => 'images/madurai speacial.PNG','name'=>'Madurai Special-₹279'],
          ['img' => 'images/chicken burger.PNG', 'name' => 'Chicken Burger-₹199'],
          ['img' => 'images/prawn.PNG', 'name' => 'Prawn-₹250'],
          
        ];

        foreach ($dishes as $dish) {
          echo "<div class='col-md-4 g-2 bg-dark p-3 rounded shadow'>
                  <div class='card h-100 zoom-wrapper'>
                    <img src='{$dish['img']}' class='card-img-top h-100 ' alt='{$dish['name']}'>
                    <div class='card-body'>
                      <h5 class='card-title'>{$dish['name']}</h5>
                    </div>
                  </div>
                </div>";
        }
      ?>
    </div>
    <h4 class="row mt-5 ms-4 see"> Veg items:</h4> 
    <div class="row g-2  " >
      <?php
        $dishes = [
          
          ['img' => 'images/veg thali.PNG','name'=>'Veg thali-₹150'],
          ['img' => 'images/idly sambar.PNG', 'name' => 'Idly Sambar-₹69'],
          ['img' => 'images/paneer.PNG', 'name' => 'Paneer Tikka Masala-₹180'],
          ['img' => 'images/thosas.PNG', 'name' => 'Thosa-₹99'],
          ['img' => 'images/veg burger.PNG', 'name' => 'Veg Burger-₹199'],
          ['img' => 'images/veg fired rice.PNG', 'name' => 'Veg Fried rice-₹99'],
        ];

        foreach ($dishes as $dish) {
          echo "<div class='col-md-4 g-2 bg-dark p-3 rounded shadow'>
                  <div class='card h-100 zoom-wrapper'>
                    <img src='{$dish['img']}' class='card-img-top h-100' alt='{$dish['name']}'>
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