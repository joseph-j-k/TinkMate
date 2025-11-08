<?php
include("../Assets/Connection/Connection.php");
session_start();

if(!isset($_SESSION['uid'])) {
    header("location:../Login/Login.php");
    exit;
}

$uid = $_SESSION['uid'];
$communityId = isset($_GET['cid']) ? $_GET['cid'] : 0;

// Fetch community info
$selCommunity = "SELECT c.*, b.brand_name 
                FROM tbl_community c 
                INNER JOIN tbl_brand b ON c.brand_id = b.brand_id 
                WHERE c.community_id = '".$communityId."'";
$resCom = $Con->query($selCommunity);

if($resCom->num_rows == 0) {
    echo "Community not found.";
    exit;
}

$community = $resCom->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Community Chat: <?php echo $community["community_name"]; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<style>
/* ===============================
   Base Layout
================================ */
body {
  margin: 0;
  padding: 0;
  background: linear-gradient(135deg, #74ABE2, #5563DE, #0f2027);
  background-size: 400% 400%;
  animation: gradientFlow 10s ease infinite;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  font-family: "Poppins", sans-serif;
  color: #333;
}
@keyframes gradientFlow {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

.chat-container {
  width: 100%;
  max-width: 950px;
  height: 90vh;
  display: flex;
  flex-direction: column;
  backdrop-filter: blur(20px);
  background: rgba(255,255,255,0.15);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(0,0,0,0.3);
  border: 1px solid rgba(255,255,255,0.2);
  position: relative;
}

/* ===============================
   Header
================================ */
.chat-header {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 18px 25px;
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255,255,255,0.2);
  color: #fff;
}

.chat-header img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  border: 2px solid rgba(255,255,255,0.6);
  object-fit: cover;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.chat-header h3 {
  font-size: 18px;
  margin: 0;
  font-weight: 600;
}
.chat-header p {
  font-size: 13px;
  margin: 3px 0 0;
  opacity: 0.9;
}

/* ===============================
   Chat Body
================================ */
.chat-body {
  flex: 1;
  overflow-y: auto;
  padding: 25px 30px;
  display: flex;
  flex-direction: column;
  gap: 14px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  scroll-behavior: smooth;
}

.chat-body::-webkit-scrollbar {
  width: 6px;
}
.chat-body::-webkit-scrollbar-thumb {
  background: rgba(255,255,255,0.3);
  border-radius: 5px;
}

/* ===============================
   Message Bubbles
================================ */
.message {
  max-width: 70%;
  padding: 12px 16px;
  border-radius: 14px;
  display: inline-block;
  position: relative;
  word-wrap: break-word;
  line-height: 1.5;
  animation: fadeIn 0.3s ease;
  font-size: 15px;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.message.sent {
  background: linear-gradient(145deg, #9ef0a6, #76d672);
  align-self: flex-end;
  border-bottom-right-radius: 2px;
  color: #06421a;
  box-shadow: 0 4px 12px rgba(0,128,0,0.2);
}

.message.received {
  background: rgba(255,255,255,0.85);
  align-self: flex-start;
  border-bottom-left-radius: 2px;
  color: #222;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* ===============================
   Delete Button
================================ */
.delete-btn {
  display: none;
  position: absolute;
  top: 6px;
  right: 6px;
  font-size: 14px;
  cursor: pointer;
  color: #ff3b3b;
  transition: 0.2s;
}
.message.sent:hover .delete-btn {
  display: block;
}

/* ===============================
   File Preview
================================ */
.file-preview img {
  max-width: 180px;
  border-radius: 10px;
  margin-top: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

/* ===============================
   Footer / Input Area
================================ */
.chat-footer {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 20px;
  background: rgba(255,255,255,0.15);
  border-top: 1px solid rgba(255,255,255,0.2);
  position: relative;
}

.message-input {
  flex: 1;
  padding: 14px 20px;
  border-radius: 30px;
  border: none;
  outline: none;
  font-size: 15px;
  background: rgba(255,255,255,0.85);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: 0.3s;
}
.message-input:focus {
  box-shadow: 0 4px 18px rgba(0,0,0,0.25);
  background: #fff;
}

.attach-btn, .send-btn {
  background: none;
  border: none;
  font-size: 22px;
  color: #fff;
  cursor: pointer;
  transition: 0.3s;
}
.attach-btn:hover { color: #ffeb3b; transform: scale(1.2); }
.send-btn:hover { color: #00ffb7; transform: scale(1.2); }

/* ===============================
   Reply Preview
================================ */
#replyPreview {
  position: absolute;
  top: -55px;
  left: 15px;
  right: 15px;
  background: rgba(255,255,255,0.25);
  border-radius: 10px;
  padding: 8px 12px;
  font-size: 14px;
  color: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
#replyPreview span {
  cursor: pointer;
  color: #ff5252;
  font-weight: bold;
}

/* ===============================
   Animations
================================ */
@keyframes popIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}

/* ===============================
   Responsive
================================ */
@media (max-width: 600px) {
  .chat-container {
    height: 100vh;
    border-radius: 0;
  }
  .chat-header h3 { font-size: 16px; }
  .message { font-size: 14px; }
}
</style>
</head>
<body>
  <div class="chat-container">
    <div class="chat-header">
      <img src="../Assets/Files/Community/<?php echo $community['community_logo']; ?>" alt="Community Logo">
      <div>
        <h3><?php echo $community["community_name"]; ?> (<?php echo $community["brand_name"]; ?>)</h3>
        <p><?php echo $community["community_description"]; ?></p>
      </div>
      <input type="hidden" id="communityId" value="<?php echo $communityId; ?>">
    </div>

    <div class="chat-body" id="chatBody"></div>

    <div class="chat-footer">
      <div id="replyPreview"></div>
      <label for="fileInput"><i class="fas fa-paperclip attach-btn"></i></label>
      <input type="file" id="fileInput" style="display:none" onchange="previewFile()">
      <input type="text" class="message-input" id="messageInput" placeholder="Type a message..." autocomplete="off">
      <button class="send-btn" id="sendBtn" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
      <div id="filePreview" class="file-preview"></div>
    </div>
  </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const communityId = "<?php echo $communityId; ?>";
const userId = "<?php echo $uid; ?>";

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
  const fileInput = document.getElementById("fileInput");
  const file = fileInput.files[0];
  if (message === "" && !file) return;

  const formData = new FormData();
  formData.append("message", message);
  formData.append("cid", communityId);
  formData.append("uid", userId);
  if (file) formData.append("file", file);
  if (replyTo) formData.append("reply_to", replyTo);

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
  if (file) {
    if (file.type.startsWith('image/')) {
      const img = document.createElement("img");
      img.src = URL.createObjectURL(file);
      preview.appendChild(img);
    } else {
      preview.innerHTML = `<p>Selected: ${file.name}</p>`;
    }
  }
}

function deleteMessage(chatId) {
  if (confirm("Delete this message?")) {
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

// Auto refresh chat
loadMessages();
setInterval(loadMessages, 1000);

// Send on Enter
$('#messageInput').on('keypress', function(e) {
  if (e.key === 'Enter') {
    sendMessage();
    e.preventDefault();
  }
});

// Reply feature
let replyTo = null;
function setReply(chatId, content) {
  replyTo = chatId;
  $("#replyPreview").html(`<div>Replying to: ${content} <span onclick='cancelReply()'>❌</span></div>`);
}
function cancelReply() {
  replyTo = null;
  $("#replyPreview").html("");
}
</script>
</body>
</html>
