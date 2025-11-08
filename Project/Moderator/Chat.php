<?php
include("../Assets/Connection/Connection.php");
session_start();

// Check if moderator is logged in
if (!isset($_SESSION['mid'])) {
    header("location:../Login/Login.php");
    exit;
}

// Fetch user details
$uid = $_GET["uid"];
$sel = "SELECT * FROM tbl_user WHERE user_id = '" . $uid . "'";
$res = $Con->query($sel);
$row = $res->fetch_assoc();

$moderator_id = $_SESSION['mid'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with <?php echo $row["user_name"] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- ✅ MODERN STYLING -->
    <style>
        /* 🌙 Modern Flat Chat Design */
        body { 
            background: linear-gradient(135deg, #f9fafc, #eef2f6); 
            margin: 0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            font-family: 'Poppins', sans-serif;
        }

        .chat-container { 
            width: 100%; 
            max-width: 900px; 
            background: #fff; 
            border-radius: 16px; 
            box-shadow: 0 4px 25px rgba(0,0,0,0.08); 
            display: flex; 
            flex-direction: column; 
            height: 90vh; 
            overflow: hidden;
        }

        /* 🔹 Header */
        .chat-header { 
            background: linear-gradient(135deg, #0078ff, #00c6ff);
            color: #fff; 
            padding: 15px 20px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .chat-header-left { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
        }
        .chat-header img { 
            width: 46px; 
            height: 46px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid rgba(255,255,255,0.8);
        }
        .chat-header .user-info h3 { 
            margin: 0; 
            font-size: 18px; 
            font-weight: 600; 
            letter-spacing: 0.4px;
        }

        /* 🔹 Chat Body */
        .chat-body { 
            flex: 1; 
            overflow-y: auto; 
            padding: 20px 25px; 
            display: flex; 
            flex-direction: column; 
            gap: 14px; 
            background: #f7f9fb;
            scroll-behavior: smooth;
        }
        .chat-body::-webkit-scrollbar {
            width: 6px;
        }
        .chat-body::-webkit-scrollbar-thumb {
            background: rgba(0,0,0,0.15);
            border-radius: 4px;
        }

        /* 🔹 Message Bubbles */
        .message { 
            max-width: 70%; 
            padding: 10px 15px; 
            border-radius: 16px; 
            position: relative; 
            display: flex; 
            flex-direction: column; 
            gap: 5px; 
            font-size: 14px;
            animation: fadeIn 0.25s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .message.sent { 
            background: linear-gradient(135deg, #d4fbd4, #b8f5c5); 
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }
        .message.received { 
            background: #ffffff; 
            align-self: flex-start; 
            border-bottom-left-radius: 4px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
        }
        .message:hover .action-icons { 
            opacity: 1; 
        }

        /* 🔹 Reply Box inside message */
        .reply-box { 
            background: #eef7ff; 
            padding: 5px 8px; 
            font-size: 13px; 
            color: #555; 
            border-left: 3px solid #007bff; 
            margin-bottom: 4px; 
            border-radius: 6px; 
        }

        /* 🔹 Message Meta */
        .message-content { 
            word-break: break-word; 
            line-height: 1.4; 
            color: #333;
        }
        .message-time { 
            font-size: 11px; 
            color: #777; 
            align-self: flex-end; 
        }

        /* 🔹 Footer */
        .chat-footer { 
            padding: 12px 20px; 
            background: #fff; 
            display: flex; 
            flex-direction: column; 
            gap: 8px; 
            border-top: 1px solid #eee; 
        }
        .footer-row { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            background: #f5f6f8; 
            border-radius: 30px; 
            padding: 6px 12px; 
        }
        .message-input { 
            flex: 1; 
            padding: 10px 14px; 
            border: none; 
            border-radius: 30px; 
            background: transparent; 
            font-size: 14px; 
            outline: none; 
            color: #333;
        }
        .message-input::placeholder {
            color: #aaa;
        }
        .send-btn, .attach-btn { 
            background: none; 
            border: none; 
            cursor: pointer; 
            font-size: 20px; 
            color: #007bff; 
            transition: 0.2s;
        }
        .send-btn:hover, .attach-btn:hover {
            color: #0056d1;
        }
        .send-btn:disabled { 
            opacity: 0.5; 
            cursor: not-allowed; 
        }

        /* 🔹 Reply Preview */
        .reply-preview { 
            background: #eaf2ff; 
            padding: 6px 10px; 
            border-left: 3px solid #007bff; 
            font-size: 13px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-radius: 5px; 
            color: #333;
        }
        .reply-preview span { 
            cursor: pointer; 
            color: #ff3b30; 
            font-weight: bold;
        }

        /* 🔹 File Preview */
        .file-preview img { 
            max-width: 150px; 
            border-radius: 10px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.15); 
        }

        /* 🔹 Date Divider */
        .date-divider { 
            text-align: center; 
            font-size: 12px; 
            color: #888; 
            margin: 10px 0;
        }

        /* 🔹 Message Action Icons */
        .action-icons { 
            position: absolute; 
            top: -20px; 
            right: 8px; 
            opacity: 0; 
            transition: opacity 0.2s; 
        }
        .action-icons i { 
            cursor: pointer; 
            margin-left: 8px; 
            color: #666; 
            font-size: 14px; 
            transition: color 0.2s;
        }
        .action-icons i:hover {
            color: #000;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .chat-container {
                height: 100vh;
                border-radius: 0;
            }
            .chat-body {
                padding: 15px;
            }
            .chat-header {
                padding: 12px 15px;
            }
        }
    </style>
</head>

<body>
<div class="chat-container">
    <div class="chat-header">
        <div class="chat-header-left">
            <img src="../Assets/Files/UserPhotos/<?php echo $row["user_photo"] ?>" alt="Profile">
            <div class="user-info">
                <h3><?php echo $row["user_name"] ?></h3>
                <input type="hidden" id="moderatorId" value="<?php echo $moderator_id ?>">
                <input type="hidden" id="userId" value="<?php echo $uid ?>">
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

$("#chatBody").on("scroll", function() {
    const chatBody = $(this)[0];
    isScrolledUp = chatBody.scrollTop + chatBody.clientHeight < chatBody.scrollHeight - 50;
});

function loadMessages() {
    const userId = $("#userId").val();
    const moderatorId = $("#moderatorId").val();
    $.get(`../Assets/AjaxPages/AjaxChatLoadM.php?user_id=${userId}&moderator_id=${moderatorId}`, data => {
        $("#chatBody").html(data);
        if (!isScrolledUp) {
            $("#chatBody").scrollTop($("#chatBody")[0].scrollHeight);
        }
    });
}

function sendMessage() {
    if (isSending) return;
    isSending = true;
    $("#sendBtn").prop("disabled", true);

    const message = $("#messageInput").val().trim();
    const file = $("#fileInput")[0].files[0];
    const userId = $("#userId").val();
    const moderatorId = $("#moderatorId").val();
    if (!message && !file) {
        isSending = false;
        $("#sendBtn").prop("disabled", false);
        return;
    }

    const formData = new FormData();
    formData.append("message", message);
    formData.append("user_id", userId);
    formData.append("moderator_id", moderatorId);
    if (file) formData.append("file", file);
    if (replyToId) formData.append("reply_to", replyToId);

    $.ajax({
        url: "../Assets/AjaxPages/AjaxChatM.php",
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
            $("#sendBtn").prop("disabled", false);
        },
        error: function() {
            alert("Failed to send message");
            isSending = false;
            $("#sendBtn").prop("disabled", false);
        }
    });
}

function replyMessage(chatId, content) {
    replyToId = chatId;
    $("#replyPreview").html(`<div class="reply-preview">Replying to: ${content} <span onclick="cancelReply()">❌</span></div>`);
}
function cancelReply() {
    replyToId = null;
    $("#replyPreview").html("");
}

function deleteMessage(chatId) {
    if (confirm("Are you sure you want to delete this message?")) {
        $.get(`../Assets/AjaxPages/AjaxChatM.php?action=delete&chat_id=${chatId}`, () => loadMessages());
    }
}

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

loadMessages();
setInterval(loadMessages, 5000);
</script>
</body>
</html>
