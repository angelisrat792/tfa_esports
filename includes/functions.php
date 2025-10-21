<?php
// Helper functions for the application

// Get featured tournaments
function getFeaturedTournaments($pdo, $limit = 3) {
    $stmt = $pdo->prepare("
        SELECT t.*, g.name as game_name, 
               COUNT(r.id) as registered_count
        FROM tournaments t 
        LEFT JOIN games g ON t.game_id = g.id 
        LEFT JOIN registrations r ON t.id = r.tournament_id
        WHERE t.status = 'upcoming' AND t.featured = 1
        GROUP BY t.id
        ORDER BY t.created_at DESC
        LIMIT " . (int)$limit
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get upcoming tournaments
function getUpcomingTournaments($pdo, $limit = 6) {
    $stmt = $pdo->prepare("
        SELECT t.*, g.name as game_name,
               COUNT(r.id) as registered_count
        FROM tournaments t 
        LEFT JOIN games g ON t.game_id = g.id 
        LEFT JOIN registrations r ON t.id = r.tournament_id
        WHERE t.status = 'upcoming'
        GROUP BY t.id
        ORDER BY t.start_date ASC
        LIMIT " . (int)$limit
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get leaderboard data
function getLeaderboardData($pdo, $limit = 10) {
    $stmt = $pdo->prepare("
        SELECT u.name, 
               COALESCE(SUM(CASE WHEN r.winner = 1 THEN 1 ELSE 0 END), 0) as wins,
               COALESCE(SUM(CASE WHEN r.winner = 0 THEN 1 ELSE 0 END), 0) as losses,
               CASE 
                   WHEN (COALESCE(SUM(CASE WHEN r.winner = 1 THEN 1 ELSE 0 END), 0) + 
                         COALESCE(SUM(CASE WHEN r.winner = 0 THEN 1 ELSE 0 END), 0)) > 0 
                   THEN ROUND((COALESCE(SUM(CASE WHEN r.winner = 1 THEN 1 ELSE 0 END), 0) * 100.0) / 
                              (COALESCE(SUM(CASE WHEN r.winner = 1 THEN 1 ELSE 0 END), 0) + 
                               COALESCE(SUM(CASE WHEN r.winner = 0 THEN 1 ELSE 0 END), 0)), 1)
                   ELSE 0 
               END as win_rate
        FROM users u
        LEFT JOIN registrations reg ON u.id = reg.user_id
        LEFT JOIN results r ON reg.id = r.registration_id
        GROUP BY u.id, u.name
        HAVING (wins + losses) > 0
        ORDER BY wins DESC, win_rate DESC
        LIMIT " . (int)$limit
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

// Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Format currency
function formatCurrency($amount, $currency = 'USD') {
    return '$' . number_format($amount, 2);
}

// Format date
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

// Get user by ID
function getUserById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get tournament by ID
function getTournamentById($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT t.*, g.name as game_name,
               COUNT(r.id) as registered_count
        FROM tournaments t 
        LEFT JOIN games g ON t.game_id = g.id 
        LEFT JOIN registrations r ON t.id = r.tournament_id
        WHERE t.id = ?
        GROUP BY t.id
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Check if user is registered for tournament
function isUserRegisteredForTournament($pdo, $userId, $tournamentId) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM registrations 
        WHERE user_id = ? AND tournament_id = ?
    ");
    $stmt->execute([$userId, $tournamentId]);
    $result = $stmt->fetch();
    return $result['count'] > 0;
}

// Get user's tournaments
function getUserTournaments($pdo, $userId) {
    $stmt = $pdo->prepare("
        SELECT t.*, g.name as game_name, r.registration_date, r.status as registration_status, 
               r.registration_type, r.payment_status, r.amount_paid, r.payment_method, r.payment_id
        FROM registrations r
        JOIN tournaments t ON r.tournament_id = t.id
        LEFT JOIN games g ON t.game_id = g.id
        WHERE r.user_id = ?
        ORDER BY r.registration_date DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Send email notification
function sendEmail($to, $subject, $message) {
    // This is a placeholder - in production, use a proper email service
    // like PHPMailer, SendGrid, or AWS SES
    return mail($to, $subject, $message);
}

// Log activity
function logActivity($pdo, $userId, $action, $details = '') {
    try {
        // Check if user exists before logging
        if ($userId) {
            $checkStmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
            $checkStmt->execute([$userId]);
            if (!$checkStmt->fetch()) {
                $userId = null; // Set to null if user doesn't exist
            }
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, details, created_at) 
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$userId, $action, $details]);
    } catch (PDOException $e) {
        // Log error but don't break the application
        error_log("Activity log error: " . $e->getMessage());
    }
}

// Get pagination data
function getPaginationData($pdo, $table, $where = '', $params = [], $page = 1, $perPage = 10) {
    $offset = ($page - 1) * $perPage;
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM $table";
    if ($where) {
        $countSql .= " WHERE $where";
    }
    $stmt = $pdo->prepare($countSql);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    // Get data
    $sql = "SELECT * FROM $table";
    if ($where) {
        $sql .= " WHERE $where";
    }
    $sql .= " LIMIT $perPage OFFSET $offset";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();
    
    return [
        'data' => $data,
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'total_pages' => ceil($total / $perPage)
    ];
}

// Wallet functions
function getWallet($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT * FROM wallets WHERE user_id = ?");
    $stmt->execute([$userId]);
    $wallet = $stmt->fetch();
    
    if (!$wallet) {
        // Create wallet if it doesn't exist
        $stmt = $pdo->prepare("INSERT INTO wallets (user_id, balance) VALUES (?, 0.00)");
        $stmt->execute([$userId]);
        $walletId = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("SELECT * FROM wallets WHERE id = ?");
        $stmt->execute([$walletId]);
        $wallet = $stmt->fetch();
    }
    
    return $wallet;
}

function addWalletTransaction($pdo, $walletId, $userId, $type, $amount, $description, $referenceType, $referenceId = null, $paymentMethod = null, $paymentId = null) {
    try {
        // Only start a transaction if we're not already in one
        $inTransaction = $pdo->inTransaction();
        if (!$inTransaction) {
            $pdo->beginTransaction();
        }
        
        // Get current balance
        $stmt = $pdo->prepare("SELECT balance FROM wallets WHERE id = ?");
        $stmt->execute([$walletId]);
        $currentBalance = $stmt->fetchColumn();
        
        // Calculate new balance
        $newBalance = $type === 'credit' ? $currentBalance + $amount : $currentBalance - $amount;
        
        // Update wallet balance
        $stmt = $pdo->prepare("UPDATE wallets SET balance = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$newBalance, $walletId]);
        
        // Add transaction record
        $stmt = $pdo->prepare("
            INSERT INTO wallet_transactions (wallet_id, user_id, type, amount, balance_after, description, reference_type, reference_id, payment_method, payment_id, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$walletId, $userId, $type, $amount, $newBalance, $description, $referenceType, $referenceId, $paymentMethod, $paymentId]);
        
        // Only commit if we started the transaction
        if (!$inTransaction) {
            $pdo->commit();
        }
        return true;
    } catch (PDOException $e) {
        // Only rollback if we started the transaction
        if (!$inTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Wallet transaction failed: " . $e->getMessage());
        return false;
    }
}

function getWalletTransactions($pdo, $userId, $limit = 20) {
    $stmt = $pdo->prepare("
        SELECT wt.*, w.balance as current_balance
        FROM wallet_transactions wt
        JOIN wallets w ON wt.wallet_id = w.id
        WHERE wt.user_id = ?
        ORDER BY wt.created_at DESC
        LIMIT " . (int)$limit
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function hasSufficientBalance($pdo, $userId, $amount) {
    $wallet = getWallet($pdo, $userId);
    return $wallet['balance'] >= $amount;
}

// Tournament Schedule Functions
function getTournamentSchedule($pdo, $tournamentId) {
    $stmt = $pdo->prepare("
        SELECT * FROM tournament_schedule 
        WHERE tournament_id = ? 
        ORDER BY start_date ASC
    ");
    $stmt->execute([$tournamentId]);
    return $stmt->fetchAll();
}

function getTournamentMatches($pdo, $tournamentId, $roundNumber = null) {
    $sql = "
        SELECT tm.*, 
               t1.name as team1_name, t2.name as team2_name,
               u1.name as player1_name, u2.name as player2_name,
               winner.name as winner_name
        FROM tournament_matches tm
        LEFT JOIN teams t1 ON tm.team1_id = t1.id
        LEFT JOIN teams t2 ON tm.team2_id = t2.id
        LEFT JOIN users u1 ON tm.player1_id = u1.id
        LEFT JOIN users u2 ON tm.player2_id = u2.id
        LEFT JOIN users winner ON tm.winner_id = winner.id
        WHERE tm.tournament_id = ?
    ";
    
    $params = [$tournamentId];
    
    if ($roundNumber !== null) {
        $sql .= " AND tm.round_number = ?";
        $params[] = $roundNumber;
    }
    
    $sql .= " ORDER BY tm.round_number ASC, tm.match_number ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function createTournamentSchedule($pdo, $tournamentId, $phases) {
    try {
        $pdo->beginTransaction();
        
        foreach ($phases as $phase) {
            $stmt = $pdo->prepare("
                INSERT INTO tournament_schedule (tournament_id, phase, phase_name, start_date, end_date, description)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $tournamentId,
                $phase['phase'],
                $phase['phase_name'],
                $phase['start_date'],
                $phase['end_date'],
                $phase['description'] ?? null
            ]);
        }
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Failed to create tournament schedule: " . $e->getMessage());
        return false;
    }
}

function createTournamentMatches($pdo, $tournamentId, $participants, $format = 'single_elimination') {
    try {
        $pdo->beginTransaction();
        
        if ($format === 'single_elimination') {
            $rounds = ceil(log(count($participants), 2));
            $matchNumber = 1;
            
            for ($round = 1; $round <= $rounds; $round++) {
                $matchesInRound = pow(2, $rounds - $round);
                
                for ($match = 1; $match <= $matchesInRound; $match++) {
                    $stmt = $pdo->prepare("
                        INSERT INTO tournament_matches (tournament_id, round_number, match_number, match_type, status)
                        VALUES (?, ?, ?, 'solo', 'scheduled')
                    ");
                    $stmt->execute([$tournamentId, $round, $match]);
                }
            }
        }
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Failed to create tournament matches: " . $e->getMessage());
        return false;
    }
}

function updateMatchResult($pdo, $matchId, $team1Score, $team2Score, $winnerId = null) {
    try {
        $stmt = $pdo->prepare("
            UPDATE tournament_matches 
            SET team1_score = ?, team2_score = ?, winner_id = ?, status = 'completed', updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$team1Score, $team2Score, $winnerId, $matchId]);
        return true;
    } catch (Exception $e) {
        error_log("Failed to update match result: " . $e->getMessage());
        return false;
    }
}

function getTournamentBracket($pdo, $tournamentId) {
    $matches = getTournamentMatches($pdo, $tournamentId);
    $bracket = [];
    
    foreach ($matches as $match) {
        $round = $match['round_number'];
        if (!isset($bracket[$round])) {
            $bracket[$round] = [];
        }
        $bracket[$round][] = $match;
    }
    
    return $bracket;
}
?>
