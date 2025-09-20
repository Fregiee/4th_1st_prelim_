<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body { font-family: "Arial"; }
  </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="display-4 mb-4">Manage Categories</div>
      
      <div class="card shadow p-4">
        
        <form action="core/handleForms.php" method="POST">
          <div class="form-group">
            <label for="category_title">Category Name</label>
            <input type="text" class="form-control" name="category_title" id="category_title" placeholder="Enter new category" required>
          </div>
          <input type="submit" name="addCategoryBtn" class="btn btn-primary" value="Add Category">
        </form>
      </div>

      
      <?php $categories = $articleObj->getAllCategories(); ?>
      <?php foreach ($categories as $category) { ?>
        <div class="card mt-3 shadow">
          <div class="card-body d-flex justify-content-between align-items-center">
            <strong><?php echo htmlspecialchars($category['category_title']); ?></strong>
            <form class="deleteCategoryForm" method="POST" action="core/handleForms.php">
              <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
              <input type="submit" name="deleteCategoryBtn" class="btn btn-danger btn-sm" value="Delete">
            </form>
          </div>
        </div>
      <?php } ?>

    </div>
  </div>
</div>

</body>
</html>
