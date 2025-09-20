<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Shared Articles</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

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

    .welcome-box {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      margin: 30px auto;
      text-align: center;
      max-width: 900px;
    }

    .welcome-box h1 {
      font-size: 1.8rem;
      font-weight: 600;
    }

    .card.article-card {
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .card.article-card h4 {
      font-weight: 600;
    }

    .admin-badge {
      font-size: 0.8rem;
      border-radius: 8px;
      padding: 3px 8px;
    }

    .shared-badge {
      background-color: #28a745;
      color: white;
      font-size: 0.8rem;
      border-radius: 8px;
      padding: 3px 8px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="welcome-box">
      <h1>Shared Articles with 
        <span class="text-success"><?php echo $_SESSION['username']; ?></span> 👥
      </h1>
      <p class="text-muted mb-0">Articles you have edit access to:</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        
        <!-- Shared Articles -->
        <?php $sharedArticles = $articleObj->getSharedArticles($_SESSION['user_id']); ?>
        <?php if (empty($sharedArticles)) { ?>
          <div class="card article-card mb-4">
            <div class="card-body text-center">
              <h4>No Shared Articles</h4>
              <p class="text-muted">You don't have edit access to any articles yet.</p>
            </div>
          </div>
        <?php } else { ?>
          <?php foreach ($sharedArticles as $article) { ?>
          <div class="card article-card mb-4">
            <div class="card-body">
              <h4><?php echo $article['title']; ?></h4> 

              <p><span class="badge shared-badge">Shared by <?php echo $article['shared_by_name']; ?></span></p>

              <?php if ($article['is_admin'] == 1) { ?>
                <p><span class="badge badge-primary admin-badge">Message From Admin</span></p>
              <?php } ?>

              <small class="text-muted d-block mb-2">
                <strong><?php echo $article['username']; ?></strong> · <?php echo $article['created_at']; ?>
                <br>Shared on: <?php echo $article['shared_at']; ?>
              </small>

              <?php if (!empty($article['image_path'])) { ?>
                <div class="mb-3">
                  <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded" alt="Article Image" style="max-height: 300px;">
                </div>
              <?php } ?>

              <p><?php echo $article['content']; ?></p>
              
              <div class="mt-3">
                <a href="articles_submitted.php?edit=<?php echo $article['article_id']; ?>" class="btn btn-sm btn-warning">
                  Edit Article
                </a>
              </div>
            </div>
          </div>  
          <?php } ?> 
        <?php } ?>

      </div>
    </div>
  </div>
</body>
</html>
