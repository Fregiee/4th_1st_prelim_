<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
  <html lang="en">
  <head>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Coming+Soon&display=swap" rel="stylesheet">

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
     body {
        font-family: "Arial";
         background-image: url('../images/background.jpg');
         background-size: cover; 
         background-position: center; 
         height: 200px;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #4D96FF;">
      <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="#" style="font-family: 'Bangers', system-ui; font-size: 1.8rem;">
          Lagulay Publication
        </a>

        <!-- Mobile toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" href="writer/register.php" style="font-family: 'Bangers', system-ui; font-size: 1.2rem;">
                Register
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="writer/login.php" style="font-family: 'Bangers', system-ui; font-size: 1.2rem;">
                Login
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <div class="container-fluid mx-auto" style="max-width: 900px;">
      <div class="display-4 text-center my-4" style="font-family: 'Bangers', system-ui">Hello there and welcome to the main homepage!</div>
      <div class="row">
        <div class="col-sm-8">
          <div class="card shadow">
            <div class="card-header" style="font-family: 'Bangers', system-ui; background-color: #4D96FF; color:white;">
              <h1>Writers</h1>
            </div>
            <div class="card-body">
              
              <img src="https://images.unsplash.com/photo-1577900258307-26411733b430?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid">
              <p  style="font-family: 'Coming Soon', cursive" >Content writers create clear, engaging, and informative content that helps businesses communicate their services or products effectively, build brand authority, attract and retain customers, and drive web traffic and conversions.</p>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card shadow">
             <div class="card-header" style="font-family: 'Bangers', system-ui; background-color: #4D96FF; color:white;">
              <h1>Admin</h1>
            </div>
            <div class="card-body">
              <img src="https://plus.unsplash.com/premium_photo-1661582394864-ebf82b779eb0?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid">
              <p  style="font-family: 'Coming Soon', cursive">Admin writers play a key role in content team development. They are the highest-ranking editorial authority responsible for managing the entire editorial process, and aligning all published material with the publication’s overall vision and strategy. </p>
            </div>
          </div>
        </div>
      </div>
      <div class="display-4 text-center mt-4" style="font-family: 'Bangers', system-ui">Today's Top Writing!</div>
      <div class="row justify-content-center">
        <div class="col-md-6">
        <?php $articles = $articleObj->getActiveArticles(); ?>
          <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-header" style="background-image: url('../images/<?php echo $article['image'] ?>');  background-size: cover; 
            background-position: center; 
            height: 200px;  ">
            </div>
            <div class="card-body">
              <h1 style="font-family: 'Coming Soon', cursive"><?php echo $article['title']; ?></h1> 
              <?php if ($article['is_admin'] == 1) { ?>
                <p ><small class="bg-primary text-white p-1">  
                  Message From Admin
                </small></p>
              <?php } ?>
              <small><strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> </small> - <strong><?php echo $article['category_title'] ?></strong>
              <p style="font-family: 'Coming Soon', cursive"><?php echo $article['content']; ?> </p>
            </div>
          </div>  
          <?php } ?>   
        </div>
      </div>
    </div>
  </body>
  </html>