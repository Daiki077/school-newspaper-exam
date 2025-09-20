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
  <title>Admin Dashboard</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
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
    .header {
      padding: 20px 0;
      text-align: center;
    }
    .header h2 {
      font-weight: 600;
    }
    .article-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #fff;
      padding: 15px;
      margin-bottom: 20px;
    }
    .form-box {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin-bottom: 30px;
    }
    .welcome-box {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      margin: 30px auto;
      text-align: center;
      max-width: 900px;
    }
    .welcome-box h2 {
      font-size: 1.8rem;
      font-weight: 600;
    }
    .welcome-box p {
      font-size: 1.2rem;
      font-weight: 400;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="welcome-box">
      <h2>Welcome, <span class="text-success"><?php echo $_SESSION['username']; ?></span></h2>
      <p class="text-muted">Manage articles from the admin side</p>
    </div>

    <!-- Form -->
    <div class="form-box">
      <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <input type="text" class="form-control" name="title" placeholder="Article title" required>
        </div>
        <div class="form-group">
          <textarea name="description" class="form-control" placeholder="Message as admin" rows="4" required></textarea>
        </div>
        <div class="form-group">
          <label for="image">Article Image (Optional)</label>
          <input type="file" class="form-control-file" name="image" id="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-danger btn-block" name="insertAdminArticleBtn">Post Article</button>
      </form>
    </div>

    <!-- Articles -->
    <?php $articles = $articleObj->getActiveArticles(); ?>
    <?php foreach ($articles as $article) { ?>
      <div class="article-card">
        <h4><?php echo $article['title']; ?></h4>
        <small class="text-muted">
          <strong><?php echo $article['username']; ?></strong> • <?php echo $article['created_at']; ?>
          <?php if ($article['category_name']) { ?>
                · <span class="badge badge-info"><?php echo htmlspecialchars($article['category_name']); ?></span>
              <?php } ?>
        </small>
        
        <?php if (!empty($article['image_path'])) { ?>
          <div class="mb-3">
            <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded" alt="Article Image" style="max-height: 300px;">
          </div>
        <?php } ?>
        
        <p class="mt-2"><?php echo $article['content']; ?></p>
      </div>
    <?php } ?>
  </div>
</body>
</html>
