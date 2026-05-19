<?php
session_start();
if (!isset($_SESSION['student_usn'])) {
    header("Location: student_login.php");
    exit;
}

$candidates = json_decode(file_get_contents('data/candidates.json'), true);
$settings = json_decode(file_get_contents('data/settings.json'), true);
$endTime = strtotime($settings['end_time']);
$currentTime = time();
$timeRemaining = max(0, $endTime - $currentTime);
$isActive = $settings['status'] === 'active' && $timeRemaining > 0;

$boys = array_filter($candidates, function($c) { return isset($c['gender']) && $c['gender'] === 'M'; });
$girls = array_filter($candidates, function($c) { return isset($c['gender']) && $c['gender'] === 'F'; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Your Vote</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .candidate-card { cursor: pointer; border: 3px solid transparent; transition: all 0.3s ease; }
        .candidate-card.selected { border-color: #00ff88; transform: scale(1.05); box-shadow: 0 0 15px rgba(0, 255, 136, 0.5); }
        .section-title { text-align: left; margin-bottom: 15px; color: #fff; font-size: 1.5rem; border-bottom: 2px solid rgba(255,255,255,0.2); padding-bottom: 5px; }
        .submit-btn-container { margin-top: 30px; text-align: center; }
        .submit-btn { padding: 15px 40px; font-size: 1.2rem; }
    </style>
</head>
<body>
    <div class="shapes"><div class="shape"></div><div class="shape"></div><div class="shape"></div></div>

    <div class="glass-container" style="max-width: 900px; padding: 30px;">
        <h2>Select Your Class Representatives</h2>
        
        <?php if (!$isActive): ?>
            <div class="timer-box">Voting Closed</div>
        <?php else: ?>
            <div class="timer-box" id="timerDisplay">Loading Timer...</div>
            <div class="timer-box" id="sessionTimerDisplay" style="border-color: orange; color: #ffa500; background: rgba(255, 165, 0, 0.1);">⏱ Time Left to Vote: 02:00</div>
            
            <h3 class="section-title">👦 Select Boy CR</h3>
            <div class="candidate-grid" id="boy-section">
                <?php foreach($boys as $candidate): ?>
                <div class="candidate-card selectable-card" data-type="boy" data-candidate="<?php echo htmlspecialchars($candidate['name']); ?>">
                    <img src="<?php echo htmlspecialchars($candidate['photo']); ?>" alt="<?php echo htmlspecialchars($candidate['name']); ?>" onerror="this.src='https://via.placeholder.com/100x100?text=<?php echo substr($candidate['name'], 0, 1); ?>'">
                    <div class="candidate-info">
                        <h3><?php echo htmlspecialchars($candidate['name']); ?></h3>
                        <div class="symbol"><?php echo htmlspecialchars($candidate['symbol']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <h3 class="section-title" style="margin-top: 30px;">👧 Select Girl CR</h3>
            <div class="candidate-grid" id="girl-section">
                <?php foreach($girls as $candidate): ?>
                <div class="candidate-card selectable-card" data-type="girl" data-candidate="<?php echo htmlspecialchars($candidate['name']); ?>">
                    <img src="<?php echo htmlspecialchars($candidate['photo']); ?>" alt="<?php echo htmlspecialchars($candidate['name']); ?>" onerror="this.src='https://via.placeholder.com/100x100?text=<?php echo substr($candidate['name'], 0, 1); ?>'">
                    <div class="candidate-info">
                        <h3><?php echo htmlspecialchars($candidate['name']); ?></h3>
                        <div class="symbol"><?php echo htmlspecialchars($candidate['symbol']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="submit-btn-container">
                <button class="btn btn-blue submit-btn" id="submitVotesBtn">Submit Votes</button>
            </div>
        <?php endif; ?>
            </div>
        </form>
        <a href="index.php" style="color: #ccc; display: block; margin-top: 15px; text-decoration: none;">⬅ Back to Home</a>
    </div>

    </div>
    
    <div id="toast"></div>

    <script>
        const timeRemaining = <?php echo $timeRemaining; ?>;
        let secondsLeft = timeRemaining;
        const timerDisplay = document.getElementById('timerDisplay');
        
        if (timerDisplay && secondsLeft > 0) {
            const interval = setInterval(() => {
                secondsLeft--;
                if (secondsLeft <= 0) {
                    clearInterval(interval);
                    timerDisplay.innerText = "Voting Closed";
                    document.getElementById('submitVotesBtn').disabled = true;
                    setTimeout(() => window.location.reload(), 2000);
                } else {
                    const m = Math.floor(secondsLeft / 60).toString().padStart(2, '0');
                    const s = (secondsLeft % 60).toString().padStart(2, '0');
                    timerDisplay.innerText = `Voting Ends In: ${m}:${s} Minutes`;
                }
            }, 1000);
        }

        // 2-Minute Voting Session Timer
        let sessionSeconds = 120;
        const sessionTimerDisplay = document.getElementById('sessionTimerDisplay');
        
        if (sessionTimerDisplay) {
            const sessionInterval = setInterval(() => {
                sessionSeconds--;
                if (sessionSeconds <= 0) {
                    clearInterval(sessionInterval);
                    sessionTimerDisplay.style.color = '#ff4d4d';
                    sessionTimerDisplay.style.borderColor = '#ff4d4d';
                    sessionTimerDisplay.innerText = '⏱ Time Expired! Redirecting...';
                    document.getElementById('submitVotesBtn').disabled = true;
                    setTimeout(() => { window.location.href = 'index.php'; }, 1500);
                } else {
                    const m = Math.floor(sessionSeconds / 60).toString().padStart(2, '0');
                    const s = (sessionSeconds % 60).toString().padStart(2, '0');
                    sessionTimerDisplay.innerText = `⏱ Time Left to Vote: ${m}:${s}`;
                    if (sessionSeconds <= 30) {
                        sessionTimerDisplay.style.color = '#ff4d4d';
                        sessionTimerDisplay.style.borderColor = '#ff4d4d';
                    }
                }
            }, 1000);
        }

        let selectedBoy = null;
        let selectedGirl = null;

        document.querySelectorAll('.selectable-card').forEach(card => {
            card.addEventListener('click', function() {
                const type = this.getAttribute('data-type');
                const candidate = this.getAttribute('data-candidate');
                
                // Deselect others in the same group
                document.querySelectorAll(`.selectable-card[data-type="${type}"]`).forEach(c => {
                    c.classList.remove('selected');
                });
                
                // Select this one
                this.classList.add('selected');

                if (type === 'boy') selectedBoy = candidate;
                if (type === 'girl') selectedGirl = candidate;
            });
        });

        const submitBtn = document.getElementById('submitVotesBtn');
        if (submitBtn) {
            submitBtn.addEventListener('click', function() {
                if (!selectedBoy || !selectedGirl) {
                    const toast = document.getElementById('toast');
                    toast.innerText = "Please select exactly one Boy CR and one Girl CR!";
                    toast.className = "show";
                    toast.style.backgroundColor = '#f44336';
                    setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
                    return;
                }

                if(confirm(`Confirm votes:\nBoy CR: ${selectedBoy}\nGirl CR: ${selectedGirl}`)) {
                    const formData = new FormData();
                    formData.append('candidate_boy', selectedBoy);
                    formData.append('candidate_girl', selectedGirl);
                    
                    fetch('api/vote_handler.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        const toast = document.getElementById('toast');
                        toast.innerText = data.message;
                        toast.className = "show";
                        if(data.status === 'success') {
                            toast.style.backgroundColor = '#4CAF50';
                            this.disabled = true;
                            setTimeout(() => { window.location.href = 'index.php'; }, 1000);
                        } else {
                            toast.style.backgroundColor = '#f44336';
                            setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>
