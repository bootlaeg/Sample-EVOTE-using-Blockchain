<?php
// admin.php

// 1. Connect to your database
$conn = new mysqli('localhost', 'root', '', 'db_evote');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Fetch the entire ledger from MySQL
$result = $conn->query("SELECT * FROM blockchain_ledger ORDER BY id ASC");
$chain = $result->fetch_all(MYSQLI_ASSOC);

// 3. The Validation Logic (Assuming secure until proven otherwise)
$status = [
    'is_secure' => true, 
    'tampered_block' => null, 
    'reason' => ''
];

// Only run validation if there is more than 1 vote in the database
if (count($chain) > 1) {
    for ($i = 1; $i < count($chain); $i++) {
        $current_row = $chain[$i];
        $previous_row = $chain[$i - 1];

        // Recalculate what the hash SHOULD be based on the data in the database
        $data_string = $current_row['block_index'] . $current_row['timestamp'] . $current_row['vote_data'] . $current_row['previous_hash'];
        $recalculated_hash = hash('sha256', $data_string);

        // Scenario 1: Data was altered
        if ($current_row['current_hash'] !== $recalculated_hash) {
            $status = [
                'is_secure' => false, 
                'tampered_block' => $current_row['block_index'],
                'reason' => 'Data altered inside this specific block.'
            ];
            break; 
        }

        // Scenario 2: A block was deleted, breaking the chain
        if ($current_row['previous_hash'] !== $previous_row['current_hash']) {
            $status = [
                'is_secure' => false, 
                'tampered_block' => $current_row['block_index'],
                'reason' => 'Chain link broken! A previous block was altered or deleted.'
            ];
            break; 
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Election Ledger</title>
</head>
<body style="font-family: Arial; padding: 20px;">

    <h2>Admin Dashboard: Live Election Ledger</h2>
    
    <?php if ($status['is_secure']): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb;">
            <strong>System Status: SECURE.</strong> All votes are valid and mathematically verified.
        </div>
    <?php else: ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb;">
            <strong>CRITICAL ALERT: DATABASE TAMPERING DETECTED!</strong><br><br>
            <strong>Corrupted Block #:</strong> <?php echo $status['tampered_block']; ?><br>
            <strong>Error Details:</strong> <?php echo $status['reason']; ?>
        </div>
    <?php endif; ?>

    <h3>Blockchain Records:</h3>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left;">
        <tr style="background: #f4f4f4;">
            <th>ID / Block Index</th>
            <th>Timestamp</th>
            <th>Vote Data</th>
            <th>Previous Hash</th>
            <th>Current Hash</th>
        </tr>
        
        <?php foreach ($chain as $row): ?>
        <tr>
            <td><?php echo $row['block_index']; ?></td>
            <td><?php echo $row['timestamp']; ?></td>
            <td><?php echo $row['vote_data']; ?></td>
            <td style="font-size: 11px; color: gray;"><?php echo $row['previous_hash']; ?></td>
            <td style="font-size: 11px; color: blue;"><?php echo $row['current_hash']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="index.php">Back to Voting Client</a>

</body>
</html>