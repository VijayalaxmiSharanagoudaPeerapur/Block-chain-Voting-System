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
        <!-- Student List -->
        <div style="margin-top: 30px; text-align: left; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; overflow-x: auto;">
            <h3>👥 Registered Students</h3>
            <table id="studentTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>USN</th>
                        <th>Voted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $i => $stu): ?>
                    <tr id="stu-row-<?php echo htmlspecialchars($stu['usn']); ?>">
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($stu['name']); ?></td>
                        <td><?php echo htmlspecialchars($stu['usn']); ?></td>
                        <td><?php echo $stu['voted'] ? '✅ Yes' : '❌ No'; ?></td>
                        <td>
                            <button onclick="deleteStudent('<?php echo htmlspecialchars($stu['usn']); ?>')"
                                style="background: linear-gradient(45deg,#ff0844,#ff6b6b); color:#fff; border:none; padding:6px 14px; border-radius:20px; cursor:pointer; font-size:0.85rem; font-weight:600;">
                                🗑 Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Candidate List -->
        <div style="margin-top: 30px; text-align: left; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; overflow-x: auto;">
            <h3>🏅 Registered Candidates</h3>
            <table id="candidateTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Symbol</th>
                        <th>Gender</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($candidates as $i => $cand): ?>
                    <tr id="cand-row-<?php echo (int)$cand['id']; ?>">
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($cand['name']); ?></td>
                        <td><?php echo htmlspecialchars($cand['symbol']); ?></td>
                        <td><?php echo isset($cand['gender']) ? ($cand['gender'] === 'M' ? '👦 Boy' : '👧 Girl') : 'N/A'; ?></td>
                        <td>
                            <button onclick="deleteCandidate(<?php echo (int)$cand['id']; ?>, '<?php echo htmlspecialchars($cand['name']); ?>')"
                                style="background: linear-gradient(45deg,#ff0844,#ff6b6b); color:#fff; border:none; padding:6px 14px; border-radius:20px; cursor:pointer; font-size:0.85rem; font-weight:600;">
                                🗑 Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="toast"></div>
    <script src="js/main.js"></script>
    <script>
        function deleteStudent(usn) {
            if (!confirm('Delete student with USN: ' + usn + '?')) return;
            const fd = new FormData();
            fd.append('action', 'delete_student');
            fd.append('usn', usn);
            fetch('api/admin_actions.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    const toast = document.getElementById('toast');
                    toast.innerText = data.message;
                    toast.style.backgroundColor = data.status === 'success' ? '#4CAF50' : '#f44336';
                    toast.className = 'show';
                    setTimeout(() => { toast.className = toast.className.replace('show',''); }, 3000);
                    if (data.status === 'success') {
                        const row = document.getElementById('stu-row-' + usn);
                        if (row) row.remove();
                    }
                });
        }

        function deleteCandidate(id, name) {
            if (!confirm('Delete candidate: ' + name + '?')) return;
            const fd = new FormData();
            fd.append('action', 'delete_candidate');
            fd.append('id', id);
            fetch('api/admin_actions.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    const toast = document.getElementById('toast');
                    toast.innerText = data.message;
                    toast.style.backgroundColor = data.status === 'success' ? '#4CAF50' : '#f44336';
                    toast.className = 'show';
                    setTimeout(() => { toast.className = toast.className.replace('show',''); }, 3000);
                    if (data.status === 'success') {
                        const row = document.getElementById('cand-row-' + id);
                        if (row) row.remove();
                    }
                });
        }
    </script>
</body>
</html>
