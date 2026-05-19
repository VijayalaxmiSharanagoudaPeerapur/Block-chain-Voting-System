<?php
session_start();
// Include access control later if needed, handled in API
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .winner-box {
            background: rgba(0, 255, 0, 0.1); 
            padding: 20px; 
            border-radius: 15px; 
            margin-bottom: 20px;
            flex: 1;
            min-width: 300px;
        }
        .winner-box h3 { color: #00ff00; font-size: 1.8rem; margin-bottom: 10px; }
        .winner-box p { font-size: 1.2rem; }
        .chart-container {
            width: 100%; 
            max-width: 300px; 
            background: rgba(255,255,255,0.05); 
            padding: 15px; 
            border-radius: 10px;
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="shapes"><div class="shape"></div><div class="shape"></div></div>

    <div class="glass-container" style="max-width: 900px;">
        <h2>Election Results</h2>
        
        <div id="resultError" style="display: none; color: #ff4d4d; font-size: 1.2rem; margin-bottom: 20px; font-weight: bold;"></div>
        
        <div id="resultContent" style="display: none;">
            
            <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">
                <div class="winner-box">
                    <h2>👦 Boy CR Winner</h2>
                    <h3 id="boyWinnerName"></h3>
                    <p>Total Votes: <span id="boyWinnerVotes"></span></p>
                </div>
                
                <div class="winner-box">
                    <h2>👧 Girl CR Winner</h2>
                    <h3 id="girlWinnerName"></h3>
                    <p>Total Votes: <span id="girlWinnerVotes"></span></p>
                </div>
            </div>
            
            <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
                <div class="chart-container">
                    <h3 style="margin-bottom: 15px; text-align: center;">Boy CR Votes</h3>
                    <canvas id="boyPieChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3 style="margin-bottom: 15px; text-align: center;">Girl CR Votes</h3>
                    <canvas id="girlPieChart"></canvas>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="index.php" class="btn">Back to Home</a>
        </div>
    </div>

    <script>
        fetch('api/results.php')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'error') {
                    const errDiv = document.getElementById('resultError');
                    errDiv.innerText = data.message;
                    errDiv.style.display = 'block';
                } else {
                    document.getElementById('resultContent').style.display = 'block';
                    
                    document.getElementById('boyWinnerName').innerText = data.winner_boy;
                    document.getElementById('boyWinnerVotes').innerText = data.winner_boy_votes;
                    
                    document.getElementById('girlWinnerName').innerText = data.winner_girl;
                    document.getElementById('girlWinnerVotes').innerText = data.winner_girl_votes;
                    
                    const boyLabels = Object.keys(data.boy_data);
                    const boyVotes = Object.values(data.boy_data);
                    
                    const girlLabels = Object.keys(data.girl_data);
                    const girlVotes = Object.values(data.girl_data);
                    
                    const bgColors = [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)'
                    ];

                    // Boy Pie Chart
                    new Chart(document.getElementById('boyPieChart'), {
                        type: 'pie',
                        data: {
                            labels: boyLabels,
                            datasets: [{
                                data: boyVotes,
                                backgroundColor: bgColors
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { labels: { color: '#fff' } }
                            }
                        }
                    });

                    // Girl Pie Chart
                    new Chart(document.getElementById('girlPieChart'), {
                        type: 'pie',
                        data: {
                            labels: girlLabels,
                            datasets: [{
                                data: girlVotes,
                                backgroundColor: bgColors.slice().reverse() // Different color order for variety
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { labels: { color: '#fff' } }
                            }
                        }
                    });
                }
            });
    </script>
</body>
</html>
