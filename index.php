<?php
// index.php

// 1. Connect to your database
$conn = new mysqli('localhost', 'root', '', 'db_evote');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';

// 2. Process the vote when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $voterId = $_POST['voter_id'];
    $candidate = $_POST['candidate'];
    
    // --- NEW: DOUBLE VOTING CHECK ---
    // Secure the input to prevent SQL injection
    $safe_voter_id = $conn->real_escape_string($voterId);
    
    // Search the ledger to see if this Voter ID is already inside any block's vote_data
    $check_query = "SELECT id FROM blockchain_ledger WHERE vote_data LIKE '%\"voter_id\":\"$safe_voter_id\"%'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        // The query found the ID in the database. Reject the vote!
        $message = "❌ Error: Student ID $voterId has already voted. Double voting is not allowed!";
    } else {
        // The ID was not found. Proceed to create the block!
        
        // Format the vote data as a JSON string
        $voteData = json_encode(['voter_id' => $voterId, 'candidate' => $candidate]);
        $timestamp = date('Y-m-d H:i:s');

        // 3. Get the last block from the database to link our new vote to it
        $result = $conn->query("SELECT block_index, current_hash FROM blockchain_ledger ORDER BY id DESC LIMIT 1");

        // If the database is completely empty, we must create a "Genesis Block" first
        if ($result->num_rows == 0) {
            $genesis_data = "Genesis Block - Election Started";
            $genesis_hash = hash('sha256', '0' . $timestamp . $genesis_data . '0');
            
            $conn->query("INSERT INTO blockchain_ledger (block_index, timestamp, vote_data, previous_hash, current_hash) 
                          VALUES (0, '$timestamp', '$genesis_data', '0', '$genesis_hash')");
            
            $result = $conn->query("SELECT block_index, current_hash FROM blockchain_ledger ORDER BY id DESC LIMIT 1");
        }

        // 4. Set up the new block's details
        $last_block = $result->fetch_assoc();
        $new_index = $last_block['block_index'] + 1;
        $previous_hash = $last_block['current_hash'];

        // 5. Calculate the new cryptographic hash
        $data_string = $new_index . $timestamp . $voteData . $previous_hash;
        $new_hash = hash('sha256', $data_string);

        // 6. Save the new, secure vote block into the MySQL database
        $stmt = $conn->prepare("INSERT INTO blockchain_ledger (block_index, timestamp, vote_data, previous_hash, current_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $new_index, $timestamp, $voteData, $previous_hash, $new_hash);
        
        if ($stmt->execute()) {
            $message = "✅ Vote successfully cast and secured in the database!";
        } else {
            $message = "Error casting vote: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Voting Dashboard</title>
</head>
<body style="font-family: Arial; padding: 20px;">

    <h2>Client Dashboard: Cast Your Vote</h2>
    
    <?php if($message): ?>
        <p style="color: green; font-weight: bold; background: #d4edda; padding: 10px; border: 1px solid #c3e6cb; width: 280px;">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST" style="border: 1px solid #ccc; padding: 20px; width: 300px; background: #f9f9f9;">
        <label>Student ID:</label><br>
        <input type="text" name="voter_id" placeholder="e.g., 2024-0001" required style="width: 100%; margin-bottom: 15px; padding: 8px; box-sizing: border-box;"><br>
        
        <label>Select Candidate:</label><br>
        <select name="candidate" required style="width: 100%; margin-bottom: 20px; padding: 8px; box-sizing: border-box;">
            <option value="" disabled selected>-- Choose your President --</option>
            <option value="Candidate A">Candidate A</option>
            <option value="Candidate B">Candidate B</option>
            <option value="Candidate C">Candidate C</option>
        </select><br>
        
        <button type="submit" style="width: 100%; padding: 10px; background: #0056b3; color: white; border: none; cursor: pointer; font-size: 16px;">Submit Secure Vote</button>
    </form>
    
    <br>
    <a href="admin.php" style="color: #555; text-decoration: none;">&rarr; Go to Admin Dashboard</a>

</body>
</html>