
<?php
include("../Connection/Connection.php");
session_start();

if (!isset($_SESSION['mid'])) {
    echo "Unauthorized";
    exit;
}

$mid = $_SESSION["mid"]; // logged-in moderator id

// DELETE a single message
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $chatId = $_GET['chat_id'];
    $delQry = "DELETE FROM tbl_chat 
               WHERE chat_id = '$chatId' AND frommoderator_id = '$mid'";
    echo $Con->query($delQry) ? "Message deleted" : "Deletion failed";
    exit;
}

// CLEAR all messages between this moderator and a user
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $uid = $_GET['user_id'];
    $delQry = "DELETE FROM tbl_chat 
               WHERE (frommoderator_id = '$mid' AND touser_id = '$uid') 
                  OR (fromuser_id = '$uid' AND to_moderator_id = '$mid')";
    echo $Con->query($delQry) ? "Chat cleared" : "Clear failed";
    exit;
}

// Sending a message
if (!isset($_POST['message']) || !isset($_POST['user_id'])) {
    echo "Invalid request";
    exit;
}

$msg = trim($_POST['message']);
$uid = $_POST['user_id'];
$filePath = '';
$replyTo = !empty($_POST['reply_to']) ? $_POST['reply_to'] : "NULL";

// Handle file upload
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/jpg',
        'application/pdf', 'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/x-zip-compressed', 'application/zip'
    ];
    $fileType = $_FILES['file']['type'];
    $fileSize = $_FILES['file']['size'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB

    if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {
        $targetDir = "../Files/Chat/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $fileName = time() . "_" . basename($_FILES["file"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $filePath = $fileName;
        } else {
            echo "File upload failed";
            exit;
        }
    } else {
        echo "Invalid file type or size";
        exit;
    }
}

// Prevent duplicate messages within 1 minute
$checkQry = "SELECT 1 FROM tbl_chat 
             WHERE frommoderator_id = '$mid' 
               AND touser_id = '$uid' 
               AND chat_content = '$msg' 
               AND chat_file = '$filePath' 
               AND chat_datetime > NOW() - INTERVAL 1 MINUTE";
$checkResult = $Con->query($checkQry);

if ($checkResult->num_rows == 0 && ($msg !== '' || $filePath !== '')) {
    $insQry = "INSERT INTO tbl_chat 
               (chat_content, chat_datetime, fromuser_id, touser_id, frommoderator_id, to_moderator_id, chat_file, reply_to) 
               VALUES 
               ('$msg', NOW(), NULL, '$uid', '$mid', NULL, '$filePath', $replyTo)";
    echo $Con->query($insQry) ? "Message sent" : "Failed to send message";
} else {
    echo "Duplicate message ignored";
}
?>
