<?php
require_once __DIR__ . '/../config/database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function create($name, $email, $passHash, $role = 'reader', $pending = 0) {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password_hash, role, pending_author, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())"
        );
        $stmt->execute([$name, $email, $passHash, $role, $pending]);
        return $this->db->lastInsertId();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function saveRememberToken($userId, $token) {
        $stmt = $this->db->prepare(
            "UPDATE users SET remember_token = ? WHERE id = ?"
        );
        $stmt->execute([$token, $userId]);
    }

    public function findByToken($token) {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE remember_token = ?"
        );
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    public function clearToken($userId) {
        $stmt = $this->db->prepare(
            "UPDATE users SET remember_token = NULL WHERE id = ?"
        );
        $stmt->execute([$userId]);
    }

    public function updateProfile($userId, $bio, $picPath, $socialLinks) {
        $stmt = $this->db->prepare(
            "UPDATE users SET bio = ?, profile_pic_path = ?,
             social_links = ? WHERE id = ?"
        );
        $stmt->execute([$bio, $picPath, $socialLinks, $userId]);
    }

    public function getAllUsers() {
        return $this->db->query("SELECT * FROM users ORDER BY created_at DESC")
                        ->fetchAll();
    }

    public function promoteToAuthor($userId) {
        $stmt = $this->db->prepare(
            "UPDATE users SET role = 'author', pending_author = 0 WHERE id = ?"
        );
        $stmt->execute([$userId]);
    }

    public function getAuthorArticles($authorId) {
        $stmt = $this->db->prepare(
            "SELECT * FROM articles
             WHERE author_id = ? AND status = 'published'
             ORDER BY created_at DESC"
        );
        $stmt->execute([$authorId]);
        return $stmt->fetchAll();
    }
    public function getAllAuthors() {
        $stmt = $this->db->prepare(
            "SELECT id, name, bio, profile_pic_path FROM users 
             WHERE role = 'author' OR role = 'admin' 
             ORDER BY name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllArticles() {
        $stmt = $this->db->prepare(
            "SELECT articles.*, users.name as author_name 
             FROM articles 
             JOIN users ON articles.author_id = users.id 
             WHERE articles.status = 'published'
             ORDER BY articles.created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function saveArticle($authorId, $title, $content) {
        $stmt = $this->db->prepare(
            "INSERT INTO articles (author_id, title, content, status, created_at) 
             VALUES (?, ?, ?, 'published', NOW())"
        );
        return $stmt->execute([$authorId, $title, $content]);
    }
}