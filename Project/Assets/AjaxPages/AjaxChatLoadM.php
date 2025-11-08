
<?php
include("../Connection/Connection.php");
session_start();

if (!isset($_SESSION['mid'])) {
    echo "Unauthorized";
    exit;
}

$mid = $_SESSION['mid'];
$uid = $_GET["user_id"] ?? "";

if (empty($uid)) {
    echo "User ID missing";
    exit;
}

// Fetch chat messages between moderator and user
$selQry = "SELECT * FROM tbl_chat
           WHERE (fromuser_id = '$uid' AND to_moderator_id = '$mid')
              OR (frommoderator_id = '$mid' AND touser_id = '$uid')
           ORDER BY chat_datetime";
$result = $Con->query($selQry);

$currentDate = '';

while ($data = $result->fetch_assoc()) {
    $messageDate = date('Y-m-d', strtotime($data["chat_datetime"]));
    if ($messageDate != $currentDate) {
        $currentDate = $messageDate;
        echo "<div class='date-divider'>" . date('M d, Y', strtotime($currentDate)) . "</div>";
    }

    $isSent = $data["frommoderator_id"] == $mid;
    $messageClass = $isSent ? "sent" : "received";
    ?>
    <div class="message <?php echo $messageClass ?>" data-chat-id="<?php echo $data['chat_id'] ?>">
        <!-- Action icons -->
        <div class="action-icons">
            <i class="fas fa-reply" onclick="replyMessage(<?php echo $data['chat_id']; ?>,'<?php echo htmlspecialchars($data['chat_content']); ?>')"></i>
            <?php if ($isSent) { ?>
                <i class="fas fa-trash" onclick="deleteMessage(<?php echo $data['chat_id']; ?>)"></i>
            <?php } ?>
        </div>

        <!-- Reply preview -->
        <?php if (!empty($data["reply_to"])) {
            $replyQry = $Con->query("SELECT chat_content FROM tbl_chat WHERE chat_id = '" . $data["reply_to"] . "'");
            if ($replyQry && $replyQry->num_rows > 0) {
                $replyData = $replyQry->fetch_assoc();
                echo "<div class='reply-box'>" . htmlspecialchars($replyData['chat_content']) . "</div>";
            }
        } ?>

        <!-- File -->
        <?php if (!empty($data["chat_file"])) { ?>
            <div class="file-preview">
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $data["chat_file"])) { ?>
                    <img src="../Assets/Files/Chat/<?php echo $data["chat_file"] ?>" alt="Attachment">
                <?php } else { ?>
                    <a href="../Assets/Files/Chat/<?php echo $data["chat_file"] ?>" target="_blank">Download File</a>
                <?php } ?>
            </div>
        <?php } ?>

        <!-- Message -->
        <div class="message-content"><?php echo htmlspecialchars($data["chat_content"]); ?></div>
        <div class="message-time"><?php echo date('h:i A', strtotime($data["chat_datetime"])); ?></div>
    </div>
<?php
}
?>
