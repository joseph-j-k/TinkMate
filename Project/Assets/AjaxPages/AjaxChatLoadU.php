<?php
include("../Connection/Connection.php");

$userId = $_GET["user_id"];
$moderatorId = $_GET["moderator_id"];

$qry = "SELECT * FROM tbl_chat 
        WHERE (fromuser_id = '$userId' AND to_moderator_id = '$moderatorId')
           OR (frommoderator_id = '$moderatorId' AND touser_id = '$userId')
        ORDER BY chat_datetime ASC";
$res = $Con->query($qry);

while ($row = $res->fetch_assoc()) {
    $isSender = ($row["fromuser_id"] == $userId);
    $class = $isSender ? "sent" : "received";

    echo "<div class='message $class'>";

    // Reply display
    if (!empty($row["reply_to"])) {
        $replyQry = "SELECT chat_content FROM tbl_chat WHERE chat_id='" . $row["reply_to"] . "'";
        $replyRes = $Con->query($replyQry);
        if ($replyRow = $replyRes->fetch_assoc()) {
            echo "<div class='reply-box'>" . htmlspecialchars($replyRow["chat_content"]) . "</div>";
        }
    }

    // Message text
    if (!empty($row["chat_content"])) {
        echo "<div class='message-content'>" . nl2br(htmlspecialchars($row["chat_content"])) . "</div>";
    }

    // ✅ File display (image or document)
    if (!empty($row["chat_file"])) {
    // Create an absolute web-accessible path
    $baseUrl = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
    $filePath = $baseUrl . "/../Files/Chat/" . $row["chat_file"];
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        echo "<div class='file-preview'><img src='$filePath' alt='Uploaded image' style='max-width:180px;border-radius:10px;margin-top:5px;'></div>";
    } else {
        echo "<div class='file-preview'><a href='$filePath' target='_blank'><i class='fas fa-file'></i> Download file</a></div>";
    }
}


    // Time
    echo "<div class='message-time'>" . date("h:i A", strtotime($row["chat_datetime"])) . "</div>";
    echo "</div>";
}
?>
