<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
} 
$categories = $categoryObj->getCategories(); 
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Add Proposal Here!</div>
      <div class="row">
        <div class="col-md-5">
          <div class="card mt-4 mb-4">
            <div class="card-body">
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <h1 class="mb-4 mt-4">Add Proposal Here!</h1>

                  <div class="form-group">
                    <label for="categorySelect">Category</label>
                    <select id="categorySelect" class="form-control">
                      <option value="">-- Select Category --</option>
                      <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['category_id']; ?>">
                          <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="subcategorySelect">Subcategory</label>
                    <select name="subcategory_id" id="subcategorySelect" class="form-control" required>
                      <option value="">-- Select Subcategory --</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Description</label>
                    <input type="text" class="form-control" name="description" required>
                  </div>

                  <div class="form-group">
                    <label>Minimum Price</label>
                    <input type="number" class="form-control" name="min_price" required>
                  </div>

                  <div class="form-group">
                    <label>Max Price</label>
                    <input type="number" class="form-control" name="max_price" required>
                  </div>

                  <div class="form-group">
                    <label>Image</label>
                    <input type="file" class="form-control" name="image" required>
                    <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewProposalBtn">
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <?php $getProposals = $proposalObj->getProposals(); ?>
          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>"><?php echo $proposal['username']; ?></a></h2>
              <img src="<?php echo '../images/' . $proposal['image']; ?>" alt="">
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?php echo $proposal['description']; ?></p>
              <p class="mt-2"><?php echo $proposal['subcategory_name']; ?></p>
              <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>
              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <script>
  $('#categorySelect').change(function() {
    var categoryId = $(this).val();
    if (categoryId) {
      $.ajax({
        url: 'core/handleForms.php',
        type: 'GET',
        data: { get_subcategories: 1, category_id: categoryId },
        success: function(data) {
          let subcategories = JSON.parse(data);
          let subcategorySelect = $('#subcategorySelect');
          subcategorySelect.empty();
          subcategorySelect.append('<option value="">-- Select Subcategory --</option>');
          subcategories.forEach(function(sub) {
            subcategorySelect.append(
              '<option value="' + sub.subcategory_id + '">' + sub.subcategory_name + '</option>'
            );
          });
        }
      });
    } else {
      $('#subcategorySelect').empty().append('<option value="">-- Select Subcategory --</option>');
    }
  });
</script>

  </body>
</html>