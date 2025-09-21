<?php 
require_once 'includes/functions.php';
if (!isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Fire Detection System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
        <nav>
            <a href="detect.php">Fire Detection</a>
            <a href="logout.php">Logout</a>
        </nav>
        
        <div class="dashboard-content">
            <h2>Fire Detection System</h2>
            <p>Select an option below to start fire detection:</p>
            
            <div class="options">
                <a href="detect.php?source=webcam" class="btn">Use Webcam</a>
                <a href="detect.php?source=upload" class="btn">Upload Video</a>
            </div>
        </div>
    </div>
</body>
</html>