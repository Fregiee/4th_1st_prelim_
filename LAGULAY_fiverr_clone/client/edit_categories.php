<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit;
}
if (!$userObj->isfiverrAdmin()) {
  header("Location: ../freelancer/index.php");
  exit;
}

$categories = $categoryObj->getCategories();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <title>Edit Categories</title>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container mt-4">
    <h2>Manage Categories & Subcategories</h2>

    <?php  
    if (isset($_SESSION['message'])) {
        $color = ($_SESSION['status'] == "200") ? "green" : "red";
        echo "<p style='color:$color;'>{$_SESSION['message']}</p>";
        unset($_SESSION['message']);
        unset($_SESSION['status']);
    }
    ?>

    <!-- Add Category -->
    <div class="card p-3 mb-4">
      <h4>Add New Category</h4>
      <form action="core/handleForms.php" method="POST">
        <div class="form-group">
          <input type="text" class="form-control" name="category_name" placeholder="Enter category name" required>
        </div>
        <button type="submit" class="btn btn-primary" name="addCategoryBtn">Add Category</button>
      </form>
    </div>

    <!-- Add Subcategory -->
    <div class="card p-3 mb-4">
      <h4>Add Subcategory</h4>
      <form action="core/handleForms.php" method="POST">
        <div class="form-group">
          <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?php echo $category['category_id']; ?>">
                <?php echo $category['category_name']; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <input type="text" class="form-control" name="subcategory_name" placeholder="Enter subcategory name" required>
        </div>
        <button type="submit" class="btn btn-primary" name="addSubcategoryBtn">Add Subcategory</button>
      </form>
    </div>

    <!-- Display Categories and Subcategories -->
    <div class="card p-3">
      <h4>Existing Categories</h4>
      <ul class="list-group">
        <?php foreach ($categories as $category): ?>
          <li class="list-group-item">
            <strong><?php echo $category['category_name']; ?></strong>
            <ul>
              <?php 
              $subcategories = $categoryObj->getSubcategoriesByCategory($category['category_id']);
              if ($subcategories) {
                foreach ($subcategories as $sub) {
                  echo "<li>{$sub['subcategory_name']}</li>";
                }
              } else {
                echo "<li><em>No subcategories yet</em></li>";
              }
              ?>
            </ul>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
