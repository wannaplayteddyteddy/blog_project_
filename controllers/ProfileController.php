<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../models/UserModel.php';
$model = new UserModel();


$user = $model->findById($_SESSION['user_id']);
$bio = $_POST['bio'] ?? '';
$twitter = $_POST['twitter'] ?? '';
$github = $_POST['github'] ?? '';
$socialLinks = json_encode(['twitter' => $twitter, 'github' => $github]);

$picPath = $user['profile_pic_path'] ?? '';
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
    $newName = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
    $targetDir = __DIR__ . '/../public/uploads/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetDir . $newName)) {
        $picPath = 'public/uploads/' . $newName;
    }
}

$model->updateProfile($_SESSION['user_id'], $bio, $picPath, $socialLinks);
echo json_encode(['success' => true]);
exit;