<?php
include("../Connection/Connection.php");
session_start();

$uid = $_SESSION['uid'] ?? 0;
$mid = $_SESSION['mid'] ?? 0;

// ✅ Delete Single Message
if (isset($_GET['action']) && $_GET['action'] == "delete" && isset($_GET['chat_id'])) {
    $chatId = intval($_GET['chat_id']);
    $del = "DELETE FROM tbl_communitychat 
            WHERE communitychat_id = '$chatId' 
            AND ((fromuser_id = '$uid' AND fromuser_id != 0) 
              OR (frommoderator_id = '$mid' AND frommoderator_id != 0))";
    echo $Con->query($del) ? "Deleted" : "Failed to delete";
    exit;
}

$message = trim($_POST['message'] ?? '');
$communityId = $_POST['cid'] ?? 0;
$replyTo = isset($_POST['reply_to']) ? intval($_POST['reply_to']) : "NULL";
$filePath = '';

// ✅ File Upload
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = [
        'image/jpeg','image/png','image/gif','image/jpg',
        'application/pdf','application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/zip','application/x-zip-compressed'
    ];
    $fileType = $_FILES['file']['type'];
    $fileSize = $_FILES['file']['size'];
    $maxFileSize = 5 * 1024 * 1024;

    if (in_array($fileType, $allowedTypes) && $fileSize <= $maxFileSize) {

        // ✅ FIXED PATH HERE
        $targetDir = "../Files/CommunityChat/";  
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

// ✅ Insert Message
if ($message !== '' || $filePath !== '') {
    $dateTime = date('Y-m-d H:i:s');
    $fromUser = $uid > 0 ? $uid : "NULL";
    $fromModerator = $mid > 0 ? $mid : "NULL";

    $ins = "INSERT INTO tbl_communitychat 
            (communitychat_datetime, communitychat_content, communitychat_file, fromuser_id, frommoderator_id, community_id, reply_to) 
            VALUES ('$dateTime', '$message', '$filePath', $fromUser, $fromModerator, '$communityId', $replyTo)";
    echo $Con->query($ins) ? "Message sent" : "Failed to send message";
} else {
    echo "Empty message or file";
}
?>
