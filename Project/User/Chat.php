<?php
include("../Assets/Connection/Connection.php");
session_start();

// Check if user is logged in
if (!isset($_SESSION['uid'])) {
    header("location:../Guest/Login.php");
    exit;
}

$mid = $_GET["mid"];
$sel = "SELECT * FROM tbl_moderator WHERE moderator_id = '" . $mid . "'";
$res = $Con->query($sel);
$row = $res->fetch_assoc();

$user_id = $_SESSION['uid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chat with <?php echo $row["moderator_name"] ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- 🌈 MODERN CHAT DESIGN WITH BACKGROUND -->
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* 🌤️ Background */
body {
  background: linear-gradient(135deg, #a2c2e0, #f0f4f8, #d1e8e4);
  background-attachment: fixed;
  background-size: cover;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

/* 💬 Chat Container */
.chat-container {
  width: 100%;
  max-width: 920px;
  height: 90vh;
  display: flex;
  flex-direction: column;
  background: rgba(255, 255, 255, 0.96);
  border-radius: 20px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.15);
  overflow: hidden;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.4);
}

/* 💎 Header */
.chat-header {
  background: linear-gradient(90deg, #0078ff, #00b8ff);
  color: white;
  padding: 18px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.chat-header-left {
  display: flex;
  align-items: center;
  gap: 14px;
}

.chat-header img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid white;
  box-shadow: 0 2px 5px rgba(0,0,0,0.15);
}

.chat-header .user-info h3 {
  font-size: 18px;
  font-weight: 600;
  letter-spacing: 0.3px;
}

/* 💬 Chat Body */
.chat-body {
  flex: 1;
  background: #f6f8fa;
  padding: 22px 25px;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 14px;
  scroll-behavior: smooth;
}

.date-divider {
  text-align: center;
  color: #888;
  font-size: 12px;
  margin: 10px 0;
}

/* 🗨️ Message Bubbles */
.message {
  max-width: 70%;
  padding: 12px 16px;
  border-radius: 16px;
  line-height: 1.5;
  position: relative;
  word-wrap: break-word;
  font-size: 14px;
  animation: fadeIn 0.3s ease;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.message.sent {
  align-self: flex-end;
  background: #dcf8c6;
  color: #333;
  border-bottom-right-radius: 6px;
}

.message.received {
  align-self: flex-start;
  background: #ffffff;
  color: #222;
  border-bottom-left-radius: 6px;
}

.message-content {
  word-break: break-word;
}

.message-time {
  font-size: 11px;
  color: #777;
  text-align: right;
  margin-top: 3px;
}

/* 🔁 Reply Boxes */
.reply-box {
  background: #eaf4ff;
  padding: 6px 10px;
  border-left: 3px solid #0084ff;
  border-radius: 6px;
  margin-bottom: 4px;
  font-size: 13px;
  color: #444;
}

.reply-preview {
  background: #e0e0e0;
  padding: 6px 10px;
  border-left: 4px solid #0078ff;
  border-radius: 4px;
  font-size: 13px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.reply-preview span {
  color: red;
  cursor: pointer;
  font-size: 12px;
}

/* 🧠 Action Icons */
.action-icons {
  position: absolute;
  top: -18px;
  right: 8px;
  opacity: 0;
  transition: opacity 0.2s;
}

.message:hover .action-icons {
  opacity: 1;
}

.action-icons i {
  font-size: 13px;
  color: #666;
  margin-left: 6px;
  cursor: pointer;
  transition: color 0.2s;
}

.action-icons i:hover {
  color: #0078ff;
}

/* 📎 File Preview */
.file-preview img {
  max-width: 140px;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

/* ✏️ Footer Input */
.chat-footer {
  background: #f9fafb;
  border-top: 1px solid #e0e0e0;
  padding: 14px 22px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.footer-row {
  display: flex;
  align-items: center;
  gap: 10px;
}

.message-input {
  flex: 1;
  padding: 12px 16px;
  border: 1px solid #ddd;
  border-radius: 25px;
  background: white;
  font-size: 14px;
  outline: none;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.message-input:focus {
  border-color: #0078ff;
  box-shadow: 0 0 4px rgba(0,120,255,0.2);
}

.attach-btn, .send-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 20px;
  color: #0078ff;
  transition: transform 0.2s ease;
}

.attach-btn:hover, .send-btn:hover {
  transform: scale(1.15);
}

/* 📱 Responsive */
@media (max-width: 768px) {
  .chat-container {
    height: 100vh;
    border-radius: 0;
  }
  .chat-header {
    padding: 12px 16px;
  }
  .chat-body {
    padding: 15px;
  }
}

/* ✨ Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(5px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>
<div class="chat-container">
  <div class="chat-header">
    <div class="chat-header-left">
      <img src="../Assets/Files/Moderator/Photo/<?php echo $row["moderator_photo"] ?>" alt="Profile">
      <div class="user-info">
        <h3><?php echo $row["moderator_name"] ?></h3>
        <input type="hidden" id="moderatorId" value="<?php echo $mid ?>">
        <input type="hidden" id="userId" value="<?php echo $user_id ?>">
      </div>
    </div>
  </div>

  <div class="chat-body" id="chatBody"></div>

  <div class="chat-footer">
    <div id="replyPreview"></div>
    <div class="footer-row">
      <label for="fileInput"><i class="fas fa-paperclip attach-btn"></i></label>
      <input type="file" id="fileInput" style="display:none;" onchange="previewFile()">
      <input type="text" class="message-input" id="messageInput" placeholder="Type a message..." autocomplete="off">
      <button class="send-btn" id="sendBtn" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
    </div>
    <div id="filePreview" class="file-preview"></div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let isSending = false;
let replyToId = null;
let isScrolledUp = false;

// Track scroll position
$("#chatBody").on("scroll", function() {
    const chatBody = $(this)[0];
    isScrolledUp = chatBody.scrollTop + chatBody.clientHeight < chatBody.scrollHeight - 50;
});

// Load messages
function loadMessages() {
    const userId = $("#userId").val();
    const moderatorId = $("#moderatorId").val();
    $.get(`../Assets/AjaxPages/AjaxChatLoadU.php?user_id=${userId}&moderator_id=${moderatorId}`, data => {
        $("#chatBody").html(data);
        if (!isScrolledUp) {
            $("#chatBody").scrollTop($("#chatBody")[0].scrollHeight);
        }
    });
}

// Send message
function sendMessage() {
    if (isSending) return;
    const message = $("#messageInput").val().trim();
    const file = $("#fileInput")[0].files[0];
    const userId = $("#userId").val();
    const moderatorId = $("#moderatorId").val();
    if (!message && !file) return;

    isSending = true;
    const formData = new FormData();
    formData.append("message", message);
    formData.append("user_id", userId);
    formData.append("moderator_id", moderatorId);
    if (file) formData.append("file", file);
    if (replyToId) formData.append("reply_to", replyToId);

    $.ajax({
        url: "../Assets/AjaxPages/AjaxChatU.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function() {
            $("#messageInput").val("");
            $("#fileInput").val("");
            $("#filePreview").html("");
            cancelReply();
            loadMessages();
            isSending = false;
        }
    });
}

// Reply
function replyMessage(chatId, content) {
    replyToId = chatId;
    $("#replyPreview").html(`<div class="reply-preview">Replying to: ${content} <span onclick="cancelReply()">❌</span></div>`);
}
function cancelReply() {
    replyToId = null;
    $("#replyPreview").html("");
}

// Delete message
function deleteMessage(chatId) {
    if (confirm("Delete this message?")) {
        $.get(`../Assets/AjaxPages/AjaxChatU.php?action=delete&chat_id=${chatId}`, () => loadMessages());
    }
}

// Preview file
function previewFile() {
    const file = $("#fileInput")[0].files[0];
    const preview = $("#filePreview");
    preview.html("");
    if (file) {
        if (file.type.startsWith("image/")) {
            preview.html(`<img src="${URL.createObjectURL(file)}">`);
        } else {
            preview.html(`<p>Selected: ${file.name}</p>`);
        }
    }
}

// Auto-refresh
loadMessages();
setInterval(loadMessages, 5000);
</script>
</body>
</html>
