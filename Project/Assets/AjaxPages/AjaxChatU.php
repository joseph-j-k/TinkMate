<?php
include("../Connection/Connection.php");
session_start();

$uid = $_SESSION["uid"] ?? 0;

// ===== DELETE a single message =====
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $chatId = intval($_GET['chat_id']);
    $delQry = "DELETE FROM tbl_chat WHERE chat_id = '$chatId' AND fromuser_id = '$uid'";
    echo $Con->query($delQry) ? "Message deleted" : "Deletion failed";
    exit;
}

// ===== CLEAR chat =====
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $mid = intval($_GET['moderator_id']);
    $delQry = "DELETE FROM tbl_chat 
               WHERE (fromuser_id = '$uid' AND to_moderator_id = '$mid')
                  OR (frommoderator_id = '$mid' AND touser_id = '$uid')";
    echo $Con->query($delQry) ? "Chat cleared" : "Clear failed";
    exit;
}

// ===== SEND MESSAGE =====
if (!isset($_POST['message']) || !isset($_POST['moderator_id'])) {
    echo "Invalid request";
    exit;
}

$msg = trim($_POST['message']);
$mid = intval($_POST['moderator_id']);
$replyTo = !empty($_POST['reply_to']) ? intval($_POST['reply_to']) : "NULL";
$filePath = '';

// ===== File Upload =====
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = [
        'image/jpeg', 'image/png', 'image/gif', 'image/jpg',
        'application/pdf', 'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/x-zip-compressed', 'application/zip'
    ];
    $fileType = $_FILES['file']['type'];
    $fileSize = $_FILES['file']['size'];
    $maxFileSize = 5 * 1024 * 1024;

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

// Prevent duplicates
$checkQry = "SELECT 1 FROM tbl_chat 
             WHERE fromuser_id = '$uid' 
               AND to_moderator_id = '$mid' 
               AND chat_content = '$msg' 
               AND chat_file = '$filePath' 
               AND chat_datetime > NOW() - INTERVAL 1 MINUTE";
$checkResult = $Con->query($checkQry);

if ($checkResult->num_rows == 0 && ($msg !== '' || $filePath !== '')) {
    $insQry = "INSERT INTO tbl_chat 
               (chat_content, chat_datetime, fromuser_id, touser_id, frommoderator_id, to_moderator_id, chat_file, reply_to)
               VALUES
               ('$msg', NOW(), '$uid', NULL, NULL, '$mid', '$filePath', $replyTo)";
    echo $Con->query($insQry) ? "Message sent" : "Failed to send message";
} else {
    echo "Duplicate message ignored";
}
?>
