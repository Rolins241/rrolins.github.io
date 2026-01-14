<?php
require_once 'Chatbot.php';
require_once 'KnowledgeBase.php';
require_once 'LearningModule.php';

session_start();

if (!isset($_SESSION['chatbot'])) {
    $_SESSION['chatbot'] = new Chatbot();
}

$bot = $_SESSION['chatbot'];
$response = "";
$userMessage = "";
$googleResults = [];
$emailStatus = "";

/* ===== CONFIG GOOGLE API ===== */
$GOOGLE_API_KEY = "AIzaSyA3ZFiNkAeerWrW-1UGd6bXnyvOxqf1Rwo";
$GOOGLE_CX = "41330e684150e47f5";

/* ===== TRAITEMENT FORMULAIRES ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* CHAT + GOOGLE */
    if (!empty($_POST['message'])) {
        $userMessage = trim($_POST['message']);
        $response = $bot->processInput($userMessage);

        $query = urlencode($userMessage);
        $url = "https://www.googleapis.com/customsearch/v1?key=$GOOGLE_API_KEY&cx=$GOOGLE_CX&q=$query";

        $json = @file_get_contents($url);
        if ($json) {
            $data = json_decode($json, true);
            $googleResults = $data['items'] ?? [];
        }
    }

    /* EMAIL */
    if (!empty($_POST['email_to'])) {
        $to = filter_var($_POST['email_to'], FILTER_VALIDATE_EMAIL);
        $subject = trim($_POST['email_subject']);
        $message = trim($_POST['email_message']);
        $headers = "From: MATURO AI <noreply@maturai.local>";

        if ($to && mail($to, $subject, $message, $headers)) {
            $emailStatus = "✅ Email envoyé avec succès";
        } else {
            $emailStatus = "❌ Échec de l'envoi de l'email";
        }
    }
}

$knowledgeCount = $bot->getKnowledgeCount();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>MATURO AI</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    font-family: Segoe UI, sans-serif;
    background: linear-gradient(135deg,#0f0c29,#302b63,#24243e);
    color:#fff;
    margin:0;
    padding:20px;
}
.ai-container {
    max-width:1200px;
    margin:auto;
    background:#12121e;
    border-radius:20px;
}
.ai-header {
    padding:20px;
    background:#1a1a2e;
}
.ai-chat-container {
    display:flex;
    min-height:600px;
}
.ai-sidebar {
    width:320px;
    background:#0f0f1f;
    padding:20px;
}
.ai-chat {
    flex:1;
    padding:20px;
    display:flex;
    flex-direction:column;
}
.section {
    display:none;
}
.section.active {
    display:block;
}
.menu button {
    width:100%;
    padding:12px;
    margin-bottom:10px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    background:#1f1f3a;
    color:#fff;
}
.menu button:hover {
    background:#00ffff;
    color:#000;
}
.message {
    margin-bottom:12px;
}
.message-content {
    background:#1f1f3a;
    padding:12px;
    border-radius:12px;
}
.ai-input-container {
    display:flex;
    gap:10px;
}
.ai-input {
    flex:1;
    padding:12px;
    border-radius:12px;
    border:none;
}
.ai-send-button {
    width:50px;
    border:none;
    border-radius:50%;
    background:#00ffff;
}
.google-result a {
    color:#00ffff;
    font-weight:bold;
}
input, textarea {
    width:100%;
    margin-bottom:10px;
    padding:10px;
    border-radius:10px;
    border:none;
}
</style>
</head>

<body>

<div class="ai-container">

<div class="ai-header">
    <h2>🧠 MATURO AI</h2>
    <p>Connaissances : <?php echo $knowledgeCount; ?></p>
</div>

<div class="ai-chat-container">

<!-- SIDEBAR -->
<div class="ai-sidebar">

    <div class="menu">
        <button onclick="showSection('chat')">💬 Discussion</button>
        <button onclick="showSection('search')">🔍 Recherche</button>
        <button onclick="showSection('email')">✉️ Email</button>
    </div>

    <!-- RECHERCHE -->
    <div id="search" class="section active">
        <h3>🔍 Recherche Google</h3>
        <?php foreach ($googleResults as $r): ?>
            <div class="google-result">
                <a href="<?= htmlspecialchars($r['link']) ?>" target="_blank">
                    <?= htmlspecialchars($r['title']) ?>
                </a>
                <p><?= htmlspecialchars($r['snippet']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- EMAIL -->
    <div id="email" class="section">
        <h3>✉️ Envoyer un email</h3>
        <form method="POST">
            <input type="email" name="email_to" placeholder="Destinataire" required>
            <input type="text" name="email_subject" placeholder="Sujet" required>
            <textarea name="email_message" rows="5" placeholder="Message" required></textarea>
            <button class="ai-send-button">📨</button>
        </form>
        <p><?= $emailStatus ?></p>
    </div>

</div>

<!-- CHAT -->
<div class="ai-chat" id="chat" class="section active">

    <div class="message">
        <?php if ($userMessage): ?>
            <div class="message-content"><b>Vous :</b> <?= htmlspecialchars($userMessage) ?></div>
            <div class="message-content"><b>IA :</b> <?= nl2br(htmlspecialchars($response)) ?></div>
        <?php else: ?>
            <div class="message-content">Bonjour 👋 Écris un message.</div>
        <?php endif; ?>
    </div>

    <form method="POST" class="ai-input-container">
        <input type="text" name="message" class="ai-input" placeholder="Écris ici...">
        <button class="ai-send-button"><i class="fas fa-paper-plane"></i></button>
    </form>

</div>

</div>
</div>

<script>
function showSection(id) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
}
</script>

</body>
</html>
