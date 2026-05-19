<?php
session_start();
if (!isset($_SESSION['student_usn'])) {
    header("Location: student_login.php");
    exit;
}
if (isset($_SESSION['voted']) && $_SESSION['voted'] === true) {
    header("Location: index.php?msg=already_voted");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Instructions</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shapes"><div class="shape"></div><div class="shape"></div></div>

    <div class="glass-container">
        <h2>Voting Instructions</h2>
        <div class="instruction-box">
            <ul>
             

<h2>Please Read Carefully Before Voting</h2>

<li>Each student is allowed to vote only once.</li>

<li> Enter valid Name and USN during login.</li>

<li>Voting must be completed within the given time limit.</li>

<li>Once a vote is submitted, it cannot be changed.</li>

<li>Do not refresh or close the browser during voting.</li>

<li>Choose your candidate carefully before clicking the Vote button.</li>

<li>Any attempt to vote multiple times will be rejected automatically.</li>

<li>Maintain discipline and fairness during the election process.</li>

<li>Results will be declared only after all students complete voting.</li>

<li>The voting system is secured using Blockchain technology for transparency and security.</li>

   <p class="valuable-text"><h2>"Your One Vote is Valuable"</h2></p>

<h2> Vote Responsibly and Select the Best Candidate for CR Election.</h2>

            </ul>
        </div>

 
        <div style="margin-top: 30px;">
            <input type="checkbox" id="agreeCheck" style="transform: scale(1.5); margin-right: 10px; accent-color: #00f2fe;">
            <label for="agreeCheck" style="font-size: 1.2rem; cursor: pointer;">✅ I Agree to the terms and rules</label>
        </div>
        
        <button id="proceedBtn" class="btn btn-blue" style="margin-top: 20px; opacity: 0.5; pointer-events: none;">Proceed to Vote</button>
    </div>

    <script>
        const agreeCheck = document.getElementById('agreeCheck');
        const proceedBtn = document.getElementById('proceedBtn');

        agreeCheck.addEventListener('change', (e) => {
            if(e.target.checked) {
                proceedBtn.style.opacity = '1';
                proceedBtn.style.pointerEvents = 'auto';
            } else {
                proceedBtn.style.opacity = '0.5';
                proceedBtn.style.pointerEvents = 'none';
            }
        });

        proceedBtn.addEventListener('click', () => {
            window.location.href = 'voting.php';
        });
    </script>
</body>
</html>
