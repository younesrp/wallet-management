<?php
namespace App\Models;

class User {
    private $id;
    private $email;
    private $password;
    private $fullName;
    private $createdAt;
    // Declare properties that match DB column names to avoid dynamic-property deprecation
    public $full_name;
    public $created_at;
    
    public static function findById($id) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        
        $user = $stmt->fetchObject(__CLASS__);
        if ($user) {
            $user->id = (int)$user->id;
            if (isset($user->full_name)) {
                $user->fullName = $user->full_name;
            }
            if (isset($user->created_at)) {
                $user->createdAt = $user->created_at;
            }
        }
        return $user;
    }
    
    public static function findByEmail($email) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        $user = $stmt->fetchObject(__CLASS__);
        if ($user) {
            $user->id = (int)$user->id;
            if (isset($user->full_name)) {
                $user->fullName = $user->full_name;
            }
            if (isset($user->created_at)) {
                $user->createdAt = $user->created_at;
            }
        }
        return $user;
    }
    
    public function save() {
        $db = Database::getInstance()->getConnection();
        
        if ($this->id) {
            $stmt = $db->prepare("UPDATE users SET email = ?, password = ?, full_name = ? WHERE id = ?");
            $stmt->execute([$this->email, $this->password, $this->fullName, $this->id]);
        } else {
            $stmt = $db->prepare("INSERT INTO users (email, password, full_name) VALUES (?, ?, ?)");
            $stmt->execute([$this->email, $this->password, $this->fullName]);
            $this->id = $db->lastInsertId();
        }
    }
    
    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = filter_var($email, FILTER_SANITIZE_EMAIL); }
    public function setPassword($password) { 
        $this->password = password_hash($password, PASSWORD_DEFAULT); 
    }
    public function verifyPassword($password) { 
        return password_verify($password, $this->password); 
    }
    public function getFullName() { return $this->fullName; }
    public function setFullName($fullName) { $this->fullName = htmlspecialchars($fullName); }
}