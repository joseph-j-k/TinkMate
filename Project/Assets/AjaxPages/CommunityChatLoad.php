<?php
include("../Connection/Connection.php");
session_start();

$uid = $_SESSION['uid'] ?? 0;
$mid = $_SESSION['mid'] ?? 0;
$communityId = $_GET['cid'] ?? 0;

$sel = "SELECT c.*, 
            u.user_name, u.user_photo, 
            m.moderator_name, m.moderator_photo,
            r.communitychat_content AS reply_content,
            r.communitychat_file AS reply_file
        FROM tbl_communitychat c
        LEFT JOIN tbl_user u ON c.fromuser_id = u.user_id
        LEFT JOIN tbl_moderator m ON c.frommoderator_id = m.moderator_id
        LEFT JOIN tbl_communitychat r ON c.reply_to = r.communitychat_id
        WHERE c.community_id = '$communityId'
        ORDER BY c.communitychat_datetime ASC";

$res = $Con->query($sel);
$currentDate = '';

while ($row = $res->fetch_assoc()) {
    $msgDate = date('Y-m-d', strtotime($row["communitychat_datetime"]));
    if ($msgDate != $currentDate) {
        $currentDate = $msgDate;
        echo "<div class='date-divider'>".date('M d, Y', strtotime($currentDate))."</div>";
    }

    // ✅ Determine if this message was sent by the logged-in person
    $isSent = ($row['fromuser_id'] == $uid && $uid > 0) || ($row['frommoderator_id'] == $mid && $mid > 0);
    $messageClass = $isSent ? "sent" : "received";

    // ✅ Get sender info
    $senderName = $row['fromuser_id'] ? $row['user_name'] : $row['moderator_name'];
    $senderPhoto = $row['fromuser_id']
        ? ($row['user_photo'] ? "../Assets/Files/UserPhotos/".$row['user_photo'] : "../Assets/Files/default.png")
        : ($row['moderator_photo'] ? "../Assets/Files/Moderator/Photo/".$row['moderator_photo'] : "../Assets/Files/default.png");
    ?>
    
    <div class="message <?php echo $messageClass; ?>" data-chat-id="<?php echo $row['communitychat_id']; ?>">
        
        <!-- Sender info -->
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
            <img src="<?php echo $senderPhoto; ?>" style="width:30px; height:30px; border-radius:50%;">
            <strong><?php echo htmlspecialchars($senderName); ?></strong>
        </div>

        <!-- Reply box -->
        <?php if ($row['reply_content'] || $row['reply_file']) { ?>
            <div class="reply-box" style="background:#f1f1f1; padding:5px; border-left:3px solid #ccc; margin-bottom:5px;">
                <small>Replying to:</small>
                <?php if ($row['reply_content']) echo "<div>".htmlspecialchars($row['reply_content'])."</div>"; ?>
                <?php if ($row['reply_file']) echo "<a href='../Assets/Files/CommunityChat/".$row['reply_file']."' target='_blank'>📎 Attachment</a>"; ?>
            </div>
        <?php } ?>

        <!-- Message text -->
        <?php if ($row["communitychat_content"]) { ?>
            <div class="message-content"><?php echo nl2br(htmlspecialchars($row['communitychat_content'])); ?></div>
        <?php } ?>

        <!-- File -->
        <?php if ($row["communitychat_file"]) { 
            $fileName = $row["communitychat_file"]; ?>
            <div class="file-preview">
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $fileName)) { ?>
                    <img src="../Assets/Files/CommunityChat/<?php echo $fileName; ?>" style="max-width:200px; border-radius:8px;">
                <?php } else { ?>
                    <a href="../Assets/Files/CommunityChat/<?php echo $fileName; ?>" target="_blank">Download File</a>
                <?php } ?>
            </div>
        <?php } ?>

        <!-- Time + actions -->
        <div class="message-time"><?php echo date('h:i A', strtotime($row['communitychat_datetime'])); ?></div>

        <?php if ($isSent) { ?>
            <span class="delete-btn" onclick="deleteMessage(<?php echo $row['communitychat_id']; ?>)">
                <i class="fas fa-trash"></i>
            </span>
        <?php } ?>
    </div>
    <?php
}
?>
