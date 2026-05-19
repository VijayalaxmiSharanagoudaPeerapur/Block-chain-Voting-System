<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$blockchain = json_decode(file_get_contents('data/blockchain.json'), true);
$candidates = json_decode(file_get_contents('data/candidates.json'), true);
$students = json_decode(file_get_contents('data/students.json'), true);
$settings = json_decode(file_get_contents('data/settings.json'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="glass-container" style="max-width: 1000px;">
        <h2>Admin Dashboard</h2>
        <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
            <a href="result.php" class="btn btn-blue">View Results</a>
            <button class="btn" id="logoutBtn">Logout</button>
        </div>

        <div style="display: flex; gap: 20px; text-align: left; margin-top: 30px; flex-wrap: wrap;">
            <!-- Add Student -->
            <div style="flex: 1; min-width: 300px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px;">
                <h3>Add Student</h3>
                <form id="addStudentForm">
                    <input type="text" id="stuName" placeholder="Student Name" required>
                    <input type="text" id="stuUsn" placeholder="Student USN" required>
                    <button type="submit" class="btn btn-blue" style="width:100%">Add</button>
                </form>
            </div>

            <!-- Add Candidate -->
            <div style="flex: 1; min-width: 300px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px;">
                <h3>Add Candidate</h3>
                <form id="addCandidateForm">
                    <input type="text" id="candName" placeholder="Candidate Name" required>
                    <input type="text" id="candSymbol" placeholder="Symbol (e.g. 🌟)" required>
                    <button type="submit" class="btn btn-blue" style="width:100%">Add</button>
                </form>
            </div>
            
            <!-- Settings -->
            <div style="flex: 1; min-width: 300px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px;">
                <h3>Settings</h3>
                <form id="updateSettingsForm">
                    <label>End Time:</label>
                    <input type="datetime-local" id="endTime" value="<?php echo date('Y-m-d\TH:i', strtotime($settings['end_time'])); ?>" required style="background: rgba(255,255,255,0.1); color: #fff; padding: 10px; width: 100%; border: none; border-radius: 5px;">
                    <label>Status:</label>
                    <select id="status" style="background: rgba(255,255,255,0.1); color: #fff; padding: 10px; width: 100%; border: none; border-radius: 5px; margin-top: 10px;">
                        <option value="active" <?php echo $settings['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="closed" <?php echo $settings['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                    </select>
                    <button type="submit" class="btn btn-blue" style="width:100%">Update Settings</button>
                </form>
            </div>
        </div>

        <div style="margin-top: 40px; text-align: left; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; overflow-x: auto;">
            <h3>Blockchain Ledger (Raw Votes)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Index</th>
                        <th>Timestamp</th>
                        <th>Student USN</th>
                        <th>Candidate</th>
                        <th>Hash</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($blockchain as $block): ?>
                    <tr>
                        <td><?php echo $block['index']; ?></td>
                        <td><?php echo $block['timestamp']; ?></td>
                        <td><?php echo htmlspecialchars($block['student_usn']); ?></td>
                        <td><?php echo htmlspecialchars($block['candidate']); ?></td>
                        <td style="font-size: 0.8rem; word-break: break-all;"><?php echo $block['hash']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div id="toast"></div>
    <script src="js/main.js"></script>
</body>
</html>
