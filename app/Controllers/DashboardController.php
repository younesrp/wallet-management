<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\AutomaticExpense;

class DashboardController {
    public function index() {
        $userId = $_SESSION['user_id'];
        $user = User::findById($userId);
        
        if (!$user) {
            session_destroy();
            header('Location: /login');
            exit;
        }
        
        $wallet = Wallet::findByUserId($userId);
        $stats = $wallet->getMonthlyStats();
        $categories = $wallet->getCategoryBreakdown();
        
        $this->processAutomaticExpenses($wallet->getId());
        
        require_once __DIR__ . '/../../views/dashboard/index.php';
    }
    
    private function processAutomaticExpenses($walletId) {
        $today = date('Y-m-d');
        $lastProcessed = $_SESSION['last_auto_process'] ?? '';
        
        if ($lastProcessed !== $today) {
            $autoExpenses = AutomaticExpense::findByWallet($walletId);
            foreach ($autoExpenses as $autoExpense) {
                if ($autoExpense->shouldTriggerToday()) {
                    $autoExpense->triggerExpense();
                }
            }
            $_SESSION['last_auto_process'] = $today;
        }
    }
}