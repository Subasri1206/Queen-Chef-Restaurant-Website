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
<section class="container-fluid p-5 box" id="contact ">
    <h2 class="text-center text-white keela">Contact Us</h2>
    <form action="contact.php" method="POST" class="bg-light p-4 rounded shadow">
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</section>
<script src="js/bootstrap.js"></script>
<?php include_once "footer.php"?>
</body>
</html>    