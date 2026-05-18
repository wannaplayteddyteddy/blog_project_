<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../models/UserModel.php';

$model = new UserModel();
$requestedId = intval($_GET['id'] ?? 0);

$showSingleAuthor = false;
$author = null;
$articles = [];

if ($requestedId > 0) {
    $author = $model->findById($requestedId);
    if ($author && ($author['role'] === 'author' || $author['role'] === 'admin')) {
        $showSingleAuthor = true;
        $articles = $model->getAuthorArticles($requestedId);
        $social = json_decode($author['social_links'] ?? '{}', true);
    }
}

if (!$showSingleAuthor) {
    $allAuthors  = $model->getAllAuthors();
    $allArticles = $model->getAllArticles();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $showSingleAuthor ? htmlspecialchars($author['name']) . " - Profile" : "Global Community Feed" ?></title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body style="background: #f1f5f9; font-family: system-ui, sans-serif; margin: 0; padding: 30px;">

<div style="max-width: 950px; margin: 0 auto;">

  <div style="margin-bottom: 25px;">
    <a href="edit.php" style="color: #2563eb; text-decoration: none; font-weight: 600; font-size: 15px;">← Back to Profile Dashboard</a>
  </div>

  <?php if ($showSingleAuthor): ?>
    <div style="background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center; max-width: 650px; margin: 0 auto;">
      
      <?php if (!empty($author['profile_pic_path'])): ?>
        <img src="../../<?= htmlspecialchars($author['profile_pic_path']) ?>" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #cbd5e1;">
      <?php else: ?>
        <div style="width: 120px; height: 120px; background: #e2e8f0; border-radius: 50%; display: inline-block; line-height: 120px; color: #64748b; font-weight: bold;">No Avatar</div>
      <?php endif; ?>

      <h1 style="margin: 15px 0 5px 0; color: #0f172a; font-size: 28px;"><?= htmlspecialchars($author['name']) ?></h1>
      <span style="background: #dcfce7; color: #15803d; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase;"><?= htmlspecialchars($author['role']) ?></span>

      <p style="color: #475569; line-height: 1.6; margin: 20px auto; max-width: 550px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        <?= nl2br(htmlspecialchars($author['bio'] ?? 'This author has not written a biography yet.')) ?>
      </p>

      <div style="margin-bottom: 30px;">
        <?php if (!empty($social['twitter'])): ?>
          <a href="<?= htmlspecialchars($social['twitter']) ?>" target="_blank" style="color: #2563eb; margin: 0 12px; text-decoration: none; font-weight: 500;">Twitter</a>
        <?php endif; ?>
        <?php if (!empty($social['github'])): ?>
          <a href="<?= htmlspecialchars($social['github']) ?>" target="_blank" style="color: #2563eb; margin: 0 12px; text-decoration: none; font-weight: 500;">GitHub</a>
        <?php endif; ?>
      </div>

      <h3 style="text-align: left; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; color: #1e293b;">Articles Published By This Creator</h3>
      <?php if (empty($articles)): ?>
        <p style="text-align: left; color: #94a3b8; font-style: italic;">No items currently found online.</p>
      <?php else: ?>
        <?php foreach ($articles as $art): ?>
          <div style="text-align: left; padding: 20px 0; border-bottom: 1px solid #f1f5f9;">
            <span style="color: #2563eb; font-weight: bold; font-size: 18px; display: block; margin-bottom: 4px;"><?= htmlspecialchars($art['title']) ?></span>
            <span style="color: #94a3b8; font-size: 12px;"><?= date('F j, Y', strtotime($art['created_at'])) ?></span>
            <p style="color: #334155; line-height: 1.6; margin-top: 10px; font-size: 15px;"><?= nl2br(htmlspecialchars($art['content'])) ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
      
      <br>
      <a href="public.php" style="color: #475569; text-decoration: none; font-size: 14px; font-weight: 600;">← View All Global Feed Content</a>
    </div>

  <?php else: ?>
    <div style="display: grid; grid-template-columns: 1fr 2.5fr; gap: 30px; align-items: start;">
      
      <div style="background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <h3 style="margin-top: 0; color: #0f172a; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; font-size: 16px;">Platform Authors</h3>
        <?php if (empty($allAuthors)): ?>
          <p style="color: #94a3b8; font-style: italic; font-size: 14px;">No approved authors found.</p>
        <?php else: ?>
          <?php foreach ($allAuthors as $aut): ?>
            <div style="display: flex; align-items: center; margin-bottom: 15px;">
              <?php if (!empty($aut['profile_pic_path'])): ?>
                <img src="../../<?= htmlspecialchars($aut['profile_pic_path']) ?>" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; margin-right: 12px; border: 1px solid #e2e8f0;">
              <?php else: ?>
                <div style="width: 36px; height: 36px; background: #e2e8f0; border-radius: 50%; display: inline-block; text-align: center; line-height: 36px; font-size: 11px; color: #64748b; margin-right: 12px; font-weight: bold;">User</div>
              <?php endif; ?>
              <a href="public.php?id=<?= $aut['id'] ?>" style="color: #2563eb; font-weight: 600; text-decoration: none; font-size: 14px;"><?= htmlspecialchars($aut['name']) ?></a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div style="background: #ffffff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <h2 style="margin-top: 0; color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; font-size: 22px;">Latest Published Articles</h2>
        
        <?php if (empty($allArticles)): ?>
          <p style="color: #94a3b8; font-style: italic; padding: 20px 0;">There are no public articles published on the platform yet.</p>
        <?php else: ?>
          <?php foreach ($allArticles as $article): ?>
            <div style="padding: 20px 0; border-bottom: 1px solid #e2e8f0;">
              <h3 style="margin: 0 0 6px 0; color: #1e293b; font-size: 20px;"><?= htmlspecialchars($article['title']) ?></h3>
              <div style="font-size: 13px; color: #64748b; margin-bottom: 12px;">
                By <a href="public.php?id=<?= $article['author_id'] ?>" style="color: #2563eb; text-decoration: none; font-weight: 600;"><?= htmlspecialchars($article['author_name']) ?></a> 
                • Filed on <?= date('F j, Y', strtotime($article['created_at'])) ?>
              </div>
              <p style="color: #334155; line-height: 1.6; font-size: 15px; margin: 0;"><?= nl2br(htmlspecialchars($article['content'])) ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
  <?php endif; ?>

</div>

</body>
</html>