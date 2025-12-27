<?php
$logFile = 'ip_log.txt';
?>
<!DOCTYPE html>
<html>
<head>
    <title>HACKER LOGS</title>
    <meta charset="UTF-8">
    <style>
        body { background: #1a1a1a; color: #00ff00; font-family: 'Share Tech Mono', monospace; padding: 20px; }
        .log-container { background: #000; border: 1px solid #00ff00; padding: 15px; border-radius: 5px; white-space: pre-wrap; word-wrap: break-word; box-shadow: 0 0 10px #00ff00; }
        h2 { color: #fff; }
        .refresh { background: #004d00; color: #00ff00; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 15px; border: 1px solid #00ff00; }
        .refresh:hover { background: #006600; }
    </style>
    <link href="http://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body>
    <h2>ACTIVE LOGS:</h2>
    <a href="view_logs.php" class="refresh">REFRESH LOGS >></a>
    <div class="log-container">
        <?php
        if (file_exists($logFile)) {
            echo htmlspecialchars(file_get_contents($logFile));
        } else {
            echo "AWAITING FIRST DATA PACKET...";
        }
        ?>
    </div>
</body>
</html>