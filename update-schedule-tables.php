<?php
require_once 'config/database.php';

echo "<h1>Update Schedule Tables</h1>";

try {
    // Create tournament_matches table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tournament_matches (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tournament_id INT NOT NULL,
            round_number INT NOT NULL,
            match_number INT NOT NULL,
            team1_id INT DEFAULT NULL,
            team2_id INT DEFAULT NULL,
            player1_id INT DEFAULT NULL,
            player2_id INT DEFAULT NULL,
            match_type ENUM('team', 'solo') NOT NULL,
            status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
            scheduled_time DATETIME DEFAULT NULL,
            duration INT DEFAULT NULL,
            team1_score INT DEFAULT NULL,
            team2_score INT DEFAULT NULL,
            winner_id INT DEFAULT NULL,
            match_data JSON DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE,
            FOREIGN KEY (team1_id) REFERENCES teams(id) ON DELETE SET NULL,
            FOREIGN KEY (team2_id) REFERENCES teams(id) ON DELETE SET NULL,
            FOREIGN KEY (player1_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (player2_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (winner_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");
    echo "<p>✅ Created tournament_matches table</p>";

    // Create tournament_schedule table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tournament_schedule (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tournament_id INT NOT NULL,
            phase ENUM('registration', 'qualifiers', 'group_stage', 'knockout', 'finals', 'completed') NOT NULL,
            phase_name VARCHAR(100) NOT NULL,
            start_date DATETIME NOT NULL,
            end_date DATETIME NOT NULL,
            description TEXT DEFAULT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE
        )
    ");
    echo "<p>✅ Created tournament_schedule table</p>";

    // Create indexes
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_matches_tournament_id ON tournament_matches(tournament_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_matches_round_number ON tournament_matches(round_number)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_matches_status ON tournament_matches(status)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_matches_scheduled_time ON tournament_matches(scheduled_time)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_schedule_tournament_id ON tournament_schedule(tournament_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_schedule_phase ON tournament_schedule(phase)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_tournament_schedule_start_date ON tournament_schedule(start_date)");
    echo "<p>✅ Created indexes</p>";

    // Insert sample schedule data for existing tournaments
    $stmt = $pdo->query("SELECT id, title, start_date, end_date FROM tournaments LIMIT 3");
    $tournaments = $stmt->fetchAll();
    
    foreach ($tournaments as $tournament) {
        // Check if schedule already exists
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM tournament_schedule WHERE tournament_id = ?");
        $checkStmt->execute([$tournament['id']]);
        $exists = $checkStmt->fetchColumn();
        
        if ($exists == 0) {
            // Create sample schedule phases
            $phases = [
                [
                    'phase' => 'registration',
                    'phase_name' => 'Registration Phase',
                    'start_date' => date('Y-m-d H:i:s', strtotime($tournament['start_date'] . ' -7 days')),
                    'end_date' => $tournament['start_date'],
                    'description' => 'Open registration for participants'
                ],
                [
                    'phase' => 'qualifiers',
                    'phase_name' => 'Qualification Round',
                    'start_date' => $tournament['start_date'],
                    'end_date' => date('Y-m-d H:i:s', strtotime($tournament['start_date'] . ' +1 day')),
                    'description' => 'Initial qualification matches'
                ],
                [
                    'phase' => 'knockout',
                    'phase_name' => 'Knockout Stage',
                    'start_date' => date('Y-m-d H:i:s', strtotime($tournament['start_date'] . ' +1 day')),
                    'end_date' => date('Y-m-d H:i:s', strtotime($tournament['start_date'] . ' +3 days')),
                    'description' => 'Single elimination knockout matches'
                ],
                [
                    'phase' => 'finals',
                    'phase_name' => 'Grand Finals',
                    'start_date' => date('Y-m-d H:i:s', strtotime($tournament['start_date'] . ' +3 days')),
                    'end_date' => $tournament['end_date'],
                    'description' => 'Championship match'
                ]
            ];
            
            foreach ($phases as $phase) {
                $stmt = $pdo->prepare("
                    INSERT INTO tournament_schedule (tournament_id, phase, phase_name, start_date, end_date, description)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $tournament['id'],
                    $phase['phase'],
                    $phase['phase_name'],
                    $phase['start_date'],
                    $phase['end_date'],
                    $phase['description']
                ]);
            }
            echo "<p>✅ Created sample schedule for tournament: " . htmlspecialchars($tournament['title']) . "</p>";
        }
    }

    echo "<h2>✅ Database update completed successfully!</h2>";
    echo "<p><a href='tournament-schedule.php?id=1'>Test Tournament Schedule</a></p>";
    echo "<p><a href='admin/schedule-management.php'>Admin Schedule Management</a></p>";

} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Schedule Tables - Esports Hub</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        a { color: #007cba; text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
