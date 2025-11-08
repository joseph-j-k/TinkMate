<?php
include("../Assets/Connection/Connection.php");
session_start();

if(!isset($_SESSION['mid'])) {
    header("location:../Login/Login.php");
    exit;
}

$mid = $_SESSION['mid'];

// ✅ Get moderator & brand info
$selModerator = "SELECT * FROM tbl_moderator m 
                 INNER JOIN tbl_brand b ON m.brand_id = b.brand_id 
                 WHERE m.moderator_id = '".$mid."'";
$resMod = $Con->query($selModerator);

if($resMod->num_rows == 0) {
    echo "Moderator not found";
    exit;
}

$modData = $resMod->fetch_assoc();
$brandId = $modData['brand_id'];

// ✅ Check if community already exists for this brand
$selCommunity = "SELECT * FROM tbl_community WHERE brand_id = '".$brandId."'";
$resCom = $Con->query($selCommunity);

if($resCom->num_rows == 0) {
    // 🆕 AUTO-CREATE COMMUNITY
    $communityName = $modData['brand_name'] . " Official Community";
    $communityLogo = "default.png"; // make sure this file exists in Assets/Files/Community/
    $communityDescription = "Welcome to the " . $modData['brand_name'] . " community!";

    $createCommunity = "INSERT INTO tbl_community (community_name, brand_id, community_logo, community_description)
                        VALUES ('$communityName', '$brandId', '$communityLogo', '$communityDescription')";
    if($Con->query($createCommunity)) {
        // Reload the page to load the new community
        header("Refresh:0");
        exit;
    } else {
        echo "Failed to create community automatically: " . $Con->error;
        exit;
    }
}

// ✅ Load existing or newly created community
$community = $resCom->fetch_assoc();
$communityId = $community['community_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Community Chat: <?php echo $community["community_name"]; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<style>
body { background-color: #f0f2f5; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
.chat-container { width: 100%; max-width: 900px; background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden; display: flex; flex-direction: column; height: 90vh; position: relative; }
.chat-header { background: #0084ff; color: white; padding: 15px 20px; display: flex; align-items: center; gap: 15px; }
.chat-header img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid white; }
.chat-header .info { display: flex; flex-direction: column; }
.chat-header h3 { margin: 0; font-size: 18px; font-weight: 600; }
.chat-header p { margin: 2px 0 0; font-size: 13px; color: #e0e0e0; }
.chat-body { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 10px; }
.message { max-width: 70%; padding: 8px 12px; border-radius: 8px; display: flex; flex-direction: column; gap: 4px; position: relative; }
.message.sent { background: #dcf8c6; align-self: flex-end; }
.message.received { background: white; align-self: flex-start; box-shadow: 0 1px 0.5px rgba(0,0,0,0.13); }
.chat-footer { padding: 10px 20px; background: #f0f2f5; display: flex; align-items: center; gap: 10px; border-top: 1px solid #d9d9d9; }
.message-input { flex: 1; padding: 10px 15px; border: none; border-radius: 20px; background: white; font-size: 14px; outline: none; }
.send-btn, .attach-btn { background: none; border: none; cursor: pointer; font-size: 20px; color: #0084ff; }
.delete-btn { display: none; position: absolute; top: 5px; right: 5px; cursor: pointer; color: #ff4444; font-size: 14px; }
.message.sent:hover .delete-btn { display: block; }
.file-preview { margin-top: 8px; max-width: 200px; }
.file-preview img { max-width: 100%; border-radius: 8px; }
.replying { background: #e8f0fe; padding: 5px; border-left: 3px solid #0084ff; margin-bottom: 5px; font-size: 12px; }
</style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <img src="../Assets/Files/Community/<?php echo $community['community_logo']; ?>" alt="Community Logo">
            <div class="info">
                <h3><?php echo $community["community_name"]; ?> (<?php echo $modData["brand_name"]; ?>)</h3>
                <p><?php echo $community["community_description"]; ?></p>
            </div>
            <input type="hidden" id="communityId" value="<?php echo $communityId; ?>">
        </div>
        <div class="chat-body" id="chatBody"></div>
        <div class="chat-footer">
            <div id="replyPreview"></div>
            <label for="fileInput"><i class="fas fa-paperclip attach-btn"></i></label>
            <input type="file" id="fileInput" style="display: none;" onchange="previewFile()">
            <input type="text" class="message-input" id="messageInput" placeholder="Type a message..." autocomplete="off" />
            <button class="send-btn" id="sendBtn" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
            <div id="filePreview" class="file-preview"></div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const communityId = "<?php echo $communityId; ?>";
const moderatorId = "<?php echo $mid; ?>";
let replyTo = null;

function loadMessages() {
    $.ajax({
        url: "../Assets/AjaxPages/CommunityChatLoad.php",
        method: "GET",
        data: { cid: communityId },
        success: function(data) {
            $('#chatBody').html(data);
            $("#chatBody").scrollTop($("#chatBody")[0].scrollHeight);
        }
    });
}

function sendMessage() {
    const message = $("#messageInput").val().trim();
    const file = document.getElementById("fileInput").files[0];
    if(message === "" && !file) return;

    const formData = new FormData();
    formData.append("message", message);
    formData.append("cid", communityId);
    formData.append("mid", moderatorId);
    if(file) formData.append("file", file);
    if(replyTo) formData.append("reply_to", replyTo);

    $.ajax({
        url: "../Assets/AjaxPages/AjaxCommunityChat.php",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function() {
            $("#messageInput").val("");
            $("#fileInput").val("");
            $("#filePreview").html("");
            cancelReply();
            loadMessages();
        }
    });
}

function previewFile() {
    const file = document.getElementById("fileInput").files[0];
    const preview = document.getElementById("filePreview");
    preview.innerHTML = "";
    if(file) {
        if(file.type.startsWith('image/')) {
            const img = document.createElement("img");
            img.src = URL.createObjectURL(file);
            preview.appendChild(img);
        } else {
            preview.innerHTML = `<p>Selected: ${file.name}</p>`;
        }
    }
}

function deleteMessage(chatId) {
    if(confirm("Delete this message?")) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxCommunityChat.php",
            method: "GET",
            data: { action: "delete", chat_id: chatId },
            success: function(response) {
                alert(response);
                loadMessages();
            }
        });
    }
}

function setReply(chatId, content) {
    replyTo = chatId;
    $("#replyPreview").html(`<div class='replying'>Replying to: ${content} <span onclick='cancelReply()'>❌</span></div>`);
}

function cancelReply() {
    replyTo = null;
    $("#replyPreview").html("");
}

loadMessages();
setInterval(loadMessages, 1000);

$('#messageInput').on('keypress', function(e) {
    if(e.key === 'Enter') {
        sendMessage();
        e.preventDefault();
    }
});
</script>
</body>
</html>
