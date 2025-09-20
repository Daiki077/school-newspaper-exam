<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin - Manage Categories</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                  url("https://listium-res.cloudinary.com/image/upload/w_800,h_800,c_limit,q_auto,f_auto/tjwnzms00xurbrkdqwrd.jpg");
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: #333;
    }
    .form-box, .category-card {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
    }
    .category-badge {
      font-size: 0.85rem;
      padding: 5px 10px;
      border-radius: 5px;
      background: #007bff;
      color: white;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-4">
    <!-- Error/Success Messages -->
    <?php if (isset($_SESSION['message'])) { ?>
      <div class="alert alert-<?php echo $_SESSION['status'] == '200' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['message']; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php 
      unset($_SESSION['message']);
      unset($_SESSION['status']);
      ?>
    <?php } ?>

    <!-- Add New Category -->
    <div class="form-box">
      <h4 class="mb-3">Add New Category</h4>
      <form action="core/handleForms.php" method="POST">
        <div class="form-group">
          <input type="text" class="form-control" name="category_name" placeholder="Category name (e.g., News Reports, Editorials, Opinion)" required>
        </div>
        <div class="form-group">
          <textarea name="category_description" class="form-control" placeholder="Category description (optional)" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-danger btn-block" name="addCategoryBtn">Add Category</button>
      </form>
    </div>

    <!-- Categories List -->
    <h4 class="mb-3 text-danger">Manage Categories</h4>
    <?php $categories = $categoryObj->getCategoriesWithCounts(); ?>
    <?php if (empty($categories)) { ?>
      <div class="category-card">
        <p class="text-muted">No categories found. Add your first category above.</p>
      </div>
    <?php } else { ?>
      <?php foreach ($categories as $category) { ?>
        <div class="category-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <h5><?php echo htmlspecialchars($category['name']); ?></h5>
              <?php if ($category['description']) { ?>
                <p class="text-muted mb-2"><?php echo htmlspecialchars($category['description']); ?></p>
              <?php } ?>
              <small class="text-muted">
                Created: <?php echo $category['created_at']; ?> • 
                Articles: <span class="badge badge-secondary"><?php echo $category['article_count']; ?></span>
              </small>
            </div>
            <div>
              <button class="btn btn-sm btn-outline-primary edit-category-btn" 
                      data-id="<?php echo $category['category_id']; ?>"
                      data-name="<?php echo htmlspecialchars($category['name']); ?>"
                      data-description="<?php echo htmlspecialchars($category['description']); ?>">
                Edit
              </button>
              <button class="btn btn-sm btn-outline-danger delete-category-btn" 
                      data-id="<?php echo $category['category_id']; ?>"
                      data-name="<?php echo htmlspecialchars($category['name']); ?>">
                Delete
              </button>
            </div>
          </div>
        </div>
      <?php } ?>
    <?php } ?>
  </div>

  <!-- Edit Category Modal -->
  <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Category</h5>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <form id="editCategoryForm">
          <div class="modal-body">
            <div class="form-group">
              <label>Category Name</label>
              <input type="text" class="form-control" name="category_name" id="editCategoryName" required>
            </div>
            <div class="form-group">
              <label>Description</label>
              <textarea name="category_description" class="form-control" id="editCategoryDescription" rows="3"></textarea>
            </div>
            <input type="hidden" name="category_id" id="editCategoryId">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Edit category
    $('.edit-category-btn').on('click', function() {
      var id = $(this).data('id');
      var name = $(this).data('name');
      var description = $(this).data('description');
      
      $('#editCategoryId').val(id);
      $('#editCategoryName').val(name);
      $('#editCategoryDescription').val(description);
      $('#editCategoryModal').modal('show');
    });

    // Update category
    $('#editCategoryForm').on('submit', function(e) {
      e.preventDefault();
      var formData = {
        category_id: $('#editCategoryId').val(),
        category_name: $('#editCategoryName').val(),
        category_description: $('#editCategoryDescription').val(),
        updateCategoryBtn: 1
      };
      
      $.ajax({
        type: "POST",
        url: "core/handleForms.php",
        data: formData,
        success: function(data) {
          if (data) {
            location.reload();
          } else {
            alert("Category update failed");
          }
        }
      });
    });

    // Delete category
    $('.delete-category-btn').on('click', function() {
      var id = $(this).data('id');
      var name = $(this).data('name');
      
      if (confirm("Are you sure you want to delete the category '" + name + "'? This will remove the category from all articles.")) {
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: {
            category_id: id,
            deleteCategoryBtn: 1
          },
          success: function(data) {
            if (data) {
              location.reload();
            } else {
              alert("Category deletion failed");
            }
          }
        });
      }
    });
  </script>
</body>
</html>
