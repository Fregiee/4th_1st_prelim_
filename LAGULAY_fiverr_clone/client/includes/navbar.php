<?php 
require_once 'classloader.php'; 
require_once 'classes/Category.php';

$categoryObj = new Category();
$categories = $categoryObj->getCategories();
?>

<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">

      <!-- Static links -->
      <li class="nav-item">
        <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>

      <!-- ✅ Dynamic Categories + Dropdown Subcategories -->
      <?php foreach ($categories as $cat): ?>
        <?php 
          // fetch subcategories here
          $subcategories = $categoryObj->getSubcategoriesByCategory($cat['category_id']);
        ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown<?php echo $cat['category_id']; ?>" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php echo htmlspecialchars($cat['category_name']); ?>
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown<?php echo $cat['category_id']; ?>">
            <?php if (!empty($subcategories)): ?>
              <?php foreach ($subcategories as $sub): ?>
                <a class="dropdown-item" href="subcategory_page.php?subcategory_id=<?php echo $sub['subcategory_id']; ?>">
                  <?php echo htmlspecialchars($sub['subcategory_name']); ?>
                </a>
              <?php endforeach; ?>
            <?php else: ?>
              <span class="dropdown-item text-muted">(No subcategories)</span>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>

      <?php if ($userObj->isfiverrAdmin()) : ?> 
        <li class="nav-item">
          <a class="nav-link" href="edit_categories.php">Edit Categories</a>
        </li>
      <?php endif; ?>

      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>
