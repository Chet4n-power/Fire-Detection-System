<?php
require_once 'includes/functions.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

// Handle webcam detection
if (isset($_POST['source_type']) && $_POST['source_type'] === 'webcam') {
    $model = intval($_POST['model']);
    
    // Execute Python script for webcam
    //$command = "python python/fire_detection.py " . escapeshellarg($model) . " 0";
    //$output = shell_exec($command);
    
    // Redirect back with results
    //$_SESSION['detection_result'] = $output;
    $pythonPath = 'C:\\Users\\yedui\\anaconda3\\envs\\fire_detection\\python.exe';
$scriptPath = 'C:\\xampp\\htdocs\\fire-detection\\python\\fire_detection.py';
$modelToUse = 3;
$videoSource = '0';

// Build the command to run in a visible session
$command = 'start "" cmd /K "call C:\\Users\\yedui\\anaconda3\\Scripts\\activate.bat fire_detection && ' .
    escapeshellarg($pythonPath) . ' ' .
    escapeshellarg($scriptPath) . ' --model_to_use ' . $modelToUse . ' ' . $videoSource . '"';

// Run the command
pclose(popen($command, 'r'));

// Respond to frontend
echo json_encode([
    'status' => 'started',
    'message' => 'Fire detection GUI launched in separate window'
]);
    
    // Process the output
    

    redirect('detect.php?source=webcam');
}

// Handle video upload detection
if (isset($_FILES['video_file'])) {
    $model = intval($_POST['model']);
    $uploadDir = 'uploads/';
    $pythonPath = 'C:\\Users\\yedui\\anaconda3\\envs\\fire_detection\\python.exe';
$scriptPath = 'C:\\xampp\\htdocs\\fire-detection\\python\\fire_detection.py';
$modelToUse = 3;

    // Create upload directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = basename($_FILES['video_file']['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['video_file']['tmp_name'], $targetPath)) {
        // Execute Python script with uploaded video
        $command = 'start "" cmd /K "call C:\\Users\\yedui\\anaconda3\\Scripts\\activate.bat fire_detection && ' .
    escapeshellarg($pythonPath) . ' ' .
    escapeshellarg($scriptPath) . ' --model_to_use ' . $model. ' ' . $targetPath . '"';

// Run the command
pclose(popen($command, 'r'));

// Respond to frontend
echo json_encode([
    'status' => 'started',
    'message' => 'Fire detection GUI launched in separate window'
]);
    
        redirect('detect.php?source=upload');
    } else {
        $_SESSION['error'] = "Error uploading file";
        redirect('detect.php?source=upload');
    }
}

//redirect('dashboard.php');
?>