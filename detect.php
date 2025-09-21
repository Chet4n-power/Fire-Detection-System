<?php 
require_once 'includes/functions.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

$source = $_GET['source'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fire Detection - Fire Detection System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Fire Detection</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="detection-area">
            <?php if ($source === 'webcam'): ?>
                <h2>Webcam Fire Detection</h2>
                <div class="video-feed">
                    <!-- Placeholder for webcam feed -->
                    <p>Webcam feed will appear here when detection starts</p>
                    
                    <form action="run_detection.php" method="post">
                        <input type="hidden" name="source_type" value="webcam">
                        <select name="model">
                            <option value="1">InceptionV1-OnFire</option>
                            <option value="3">InceptionV3-OnFire</option>
                            <option value="4">InceptionV4-OnFire</option>
                        </select>
                        <button type="submit" class="btn">Start Detection</button>
                    </form>
                </div>
                
            <?php elseif ($source === 'upload'): ?>
                <h2>Upload Video for Fire Detection</h2>
                <form action="run_detection.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="video_file" accept="video/*" required>
                    <select name="model">
                        <option value="1">InceptionV1-OnFire</option>
                        <option value="3">InceptionV3-OnFire</option>
                        <option value="4">InceptionV4-OnFire</option>
                    </select>
                    <button type="submit" class="btn">Start Detection</button>
                </form>
                
            <?php else: ?>
                <p>Invalid detection source. Please select from the dashboard.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>