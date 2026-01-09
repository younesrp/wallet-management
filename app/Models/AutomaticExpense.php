<?php
namespace App\Models;

class AutomaticExpense {
    private $id;
    private $walletId;
    private $categoryId;
    private $title;
    private $amount;
    private $isActive;
    private $dayOfMonth;
    private $createdAt;
    
    public static function findByWallet($walletId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM automatic_expenses WHERE wallet_id = ? AND is_active = 1");
        $stmt->execute([$walletId]);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, __CLASS__);
    }
    
    public function save() {
        $db = Database::getInstance()->getConnection();
        
        if ($this->id) {
            $stmt = $db->prepare("UPDATE automatic_expenses SET title = ?, amount = ?, category_id = ?, is_active = ?, day_of_month = ? WHERE id = ?");
            $stmt->execute([$this->title, $this->amount, $this->categoryId, $this->isActive, $this->dayOfMonth, $this->id]);
        } else {
            $stmt = $db->prepare("INSERT INTO automatic_expenses (wallet_id, category_id, title, amount, is_active, day_of_month) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$this->walletId, $this->categoryId, $this->title, $this->amount, $this->isActive, $this->dayOfMonth]);
            $this->id = $db->lastInsertId();
        }
    }
    
    public function shouldTriggerToday() {
        return date('j') == $this->dayOfMonth;
    }
    
    public function triggerExpense() {
        $expense = new Expense();
        $expense->setTitle($this->title . " (Automatique)");
        $expense->setAmount($this->amount);
        $expense->setCategoryId($this->categoryId);
        $expense->setDate(date('Y-m-d'));
        $expense->setWalletId($this->walletId);
        $expense->save();
        return $expense;
    }
    
    // Getters and Setters
    public function setTitle($title) { $this->title = htmlspecialchars($title); }
    public function setAmount($amount) { $this->amount = (float)$amount; }
    public function setCategoryId($categoryId) { $this->categoryId = (int)$categoryId; }
    public function setWalletId($walletId) { $this->walletId = (int)$walletId; }
    public function setIsActive($isActive) { $this->isActive = (bool)$isActive; }
    public function setDayOfMonth($day) { 
        $day = (int)$day;
        if ($day < 1 || $day > 31) throw new \Exception("Le jour du mois doit être entre 1 et 31");
        $this->dayOfMonth = $day; 
    }
    public function activate() { $this->isActive = true; }
    public function deactivate() { $this->isActive = false; }
    public function isActive() { return $this->isActive; }
}