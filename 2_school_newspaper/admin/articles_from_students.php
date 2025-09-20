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
  <title>Admin - Manage Articles</title>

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
    .form-box, .article-card {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
    }
    .status-badge {
      font-size: 0.85rem;
      padding: 5px 10px;
      border-radius: 5px;
    }
    .status-pending {
      background: #f8d7da;
      color: #721c24;
    }
    .status-active {
      background: #d4edda;
      color: #155724;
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

    <!-- Add New Article -->
    <div class="form-box">
      <h4 class="mb-3">Add Article (as Admin)</h4>
      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <input type="text" class="form-control" name="title" placeholder="Article title" required>
        </div>
        <div class="form-group">
          <textarea name="description" class="form-control" placeholder="Write content here..." rows="4" required></textarea>
        </div>
        <div class="form-group">
          <label>Category</label>
          <select name="category_id" class="form-control">
            <option value="">Select a category (optional)</option>
            <?php 
            $categories = $categoryObj->getCategories();
            foreach ($categories as $category) { ?>
              <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
            <?php } ?>
          </select>
        </div>
        <div class="form-group">
          <label>Article Image (optional)</label>
          <input type="file" class="form-control-file" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-danger btn-block" name="insertArticleBtn">Post Article</button>
      </form>
    </div>

    <!-- Pending Articles -->
    <h4 class="mb-3 text-danger">Manage Articles</h4>
    <?php $articles = $articleObj->getArticles(); ?>
    <?php foreach ($articles as $article) { ?>
      <div class="article-card">
        <h5><?php echo $article['title']; ?></h5>
        <small class="text-muted">
          <strong><?php echo $article['username']; ?></strong> • <?php echo $article['created_at']; ?>
          <?php if ($article['category_name']) { ?>
            • <span class="category-badge"><?php echo htmlspecialchars($article['category_name']); ?></span>
          <?php } ?>
        </small>
        
        <!-- Status -->
        <p class="mt-2">
          <?php if ($article['is_active'] == 0) { ?>
            <span class="status-badge status-pending">Pending</span>
          <?php } else { ?>
            <span class="status-badge status-active">Active</span>
          <?php } ?>
        </p>

        <!-- Content -->
        <p><?php echo $article['content']; ?></p>

        <!-- Status Update -->
        <form class="updateArticleStatus mb-2">
          <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
            <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded" alt="Article Image" style="max-height: 300px;">
          <select name="is_active" class="form-control form-control-sm is_active_select mt-4" article_id="<?php echo $article['article_id']; ?>">
            <option value="">Change status...</option>
            <option value="0">Pending</option>
            <option value="1">Active</option>
          </select>
        </form>

        <!-- Delete -->
        <form class="deleteArticleForm d-inline">
          <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
          <button type="submit" class="btn btn-sm btn-outline-danger deleteArticleBtn">Delete</button>
        </form>
      </div>
    <?php } ?>
  </div>

  <script>
    // Update article status
    $('.is_active_select').on('change', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).attr('article_id'),
        status: $(this).val(),
        updateArticleVisibility: 1
      }
      if (formData.article_id !== "" && formData.status !== "") {
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: formData,
          success: function (data) {
            if (data) {
              location.reload();
            } else {
              alert("Visibility update failed");
            }
          }
        })
      }
    });

    // Delete article
    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      }
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: formData,
          success: function (data) {
            if (data) {
              location.reload();
            } else {
              alert("Deletion failed");
            }
          }
        })
      }
    });
  </script>
</body>
</html>
