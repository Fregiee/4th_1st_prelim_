<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");

 
}  
 $categories = $articleObj->getAllCategories();
?>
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
         background-image: url('../images/background.jpg');
         background-size: cover; 
         background-position: center; 
         height: 200px;
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center"  style="font-family: 'Bangers', system-ui" >Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Here are all the articles</div>
      <div class="row justify-content-center">
        <div class="col-md-7">
          <!--//where we write new articles -->
          
          <form action="core/handleForms.php" method="POST"  enctype="multipart/form-data" >
            <div class="form-group">
              <input type="text" class="form-control mt-4" name="title" placeholder="Input title here">
            </div>
            <div class="form-group">
              <textarea name="description" class="form-control mt-4" placeholder="Submit an article!"></textarea>
            </div>

              <div class="form-group mt-4">
                  <label for="category">Select Category</label>
                  <select name="category_id" id="category" class="form-control" required>
                      <option value="" disabled selected>-- Choose a Category --</option>
                      <?php foreach ($categories as $category): ?>
                          <option value="<?= $category['category_id']; ?>">
                              <?= htmlspecialchars($category['category_title']); ?>
                          </option>
                      <?php endforeach; ?>
                  </select>
              </div>

            <div class="form-group">
              <label for="image" class="mt-4">Add background</label>
              <input type="file" class="form-control" id="image" name="image">
            </div>
            <input type="submit" class="btn btn-primary form-control float-right mt-4 mb-4" name="insertArticleBtn">
          </form>


          <?php $articles = $articleObj->getActiveArticles(); ?>
            <?php foreach ($articles as $article) { ?>
              <div class="card mt-4 shadow">
                <div class="card-header" style="background-image: url('../images/<?php echo $article['image'] ?>');  
                  background-size: cover; 
                  background-position: center; 
                  height: 200px;">
                </div>

                <div class="card-body">
                  <h1  style="font-family: 'Bangers', system-ui" ><?php echo $article['title']; ?></h1> 

                  <?php if ($article['is_admin'] == 1) { ?>
                    <p><small class="bg-primary text-white p-1">  
                      Message From Admin
                    </small></p>
                  <?php } ?>

                  <small>
                    <strong><?php echo $article['username'] ?></strong> - <?php echo $article['created_at']; ?> - <strong><?php echo $article['category_title']; ?> </strong>
                  </small>
                  <p><?php echo $article['content']; ?></p>

                  <?php if ($article['user_id'] != $_SESSION['user_id']) { ?>
                    <!-- Handle article sharing -->
                    <form action="core/handleForms.php" method="POST">
                      <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                      <button type="submit" name="requestEditbtn" class="btn btn-outline-primary mt-2">
                        Request Article Edit
                      </button>
                    </form>
                  <?php } ?>
                </div>
              </div>  
            <?php } ?>

        </div>
        <div class = "col-md-5">
          <div class="card mt-4 shadow">
            <div class="card-header">Notifications</div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <?php $notifications = $articleObj->getNotificationByUserID($_SESSION['user_id']); ?>
                <?php foreach ($notifications as $notification) { ?>
                <div class="card mt-4 shadow">
                  <div class="card-body">
                    <p style="font-family: 'Coming Soon', cursive"><?php echo $notification['notif_body']; ?></p> 
                  </div>
                </div>  
                <?php } ?> 

            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>