<?php
namespace App\Controllers;

use App\Models\User;

class AuthController {
    public function login() {
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = User::findByEmail($email);
            
            if ($user && $user->verifyPassword($password)) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_email'] = $user->getEmail();
                $_SESSION['user_name'] = $user->getFullName();
                header('Location: /dashboard');
                exit;
            } else {
                $error = "Email ou mot de passe incorrect";
            }
        }
        
        require_once __DIR__ . '/../../views/auth/login.php';
    }
    
    public function register() {
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $fullName = $_POST['full_name'] ?? '';
            
            // Validation
            if (empty($email) || empty($password) || empty($fullName)) {
                $error = "Tous les champs sont obligatoires";
            } elseif ($password !== $confirmPassword) {
                $error = "Les mots de passe ne correspondent pas";
            } elseif (strlen($password) < 6) {
                $error = "Le mot de passe doit contenir au moins 6 caractères";
            } else {
                // Check if user exists
                $existingUser = User::findByEmail($email);
                if ($existingUser) {
                    $error = "Cet email est déjà utilisé";
                } else {
                    $user = new User();
                    $user->setEmail($email);
                    $user->setPassword($password);
                    $user->setFullName($fullName);
                    $user->save();
                    
                    $_SESSION['user_id'] = $user->getId();
                    $_SESSION['user_email'] = $user->getEmail();
                    $_SESSION['user_name'] = $user->getFullName();
                    header('Location: /dashboard');
                    exit;
                }
            }
        }
        
        require_once __DIR__ . '/../../views/auth/register.php';
    }
    
    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}