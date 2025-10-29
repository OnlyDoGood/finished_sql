<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/function.php'; // DB connection

// Only allow admins
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Pagination settings
$limit = 10; // messages per page
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get total messages count
$totalMessages = 0;
$stmtCount = $conn->prepare("SELECT COUNT(*) as c FROM contact_messages");
if ($stmtCount) {
    $stmtCount->execute();
    $resCount = $stmtCount->get_result();
    $totalMessages = (int)($resCount->fetch_assoc()['c'] ?? 0);
    $stmtCount->close();
}

// Calculate total pages
$totalPages = ceil($totalMessages / $limit);

// Fetch messages for current page
$contactMessages = [];
$stmt = $conn->prepare("SELECT cm.id, cm.user_id, cm.username, cm.email, cm.message, cm.created_at 
                        FROM contact_messages cm 
                        ORDER BY cm.created_at DESC 
                        LIMIT ? OFFSET ?");
if ($stmt) {
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $contactMessages[] = $row;
    }
    $stmt->close();
}

function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<?php include "includes/header.php"; ?>

<style>
.feedback-container {
    display: grid;
    gap: 1rem;
    margin-top: 1.5rem;
}

.feedback-card {
    background: #f9f9ff; /* soft background */
    border-radius: 12px;
    padding: 1rem 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease-in-out;
    border-left: 5px solid #007bff; /* colored accent */
}

.feedback-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.feedback-header {
    display: flex;
    flex-direction: column;
    margin-bottom: 0.5rem;
}

.feedback-header h3 {
    margin: 0;
    color: #007bff; /* primary color */
    font-weight: 700;
}

.feedback-header small {
    color: #555;
    font-size: 0.9rem;
}

.feedback-message {
    color: #333;
    margin: 0.8rem 0;
    line-height: 1.6;
    font-style: italic;
}

.feedback-footer {
    display: flex;
    justify-content: space-between;
    color: #666;
    font-size: 0.85rem;
    border-top: 1px solid #eee;
    padding-top: 0.5rem;
}

/* Pagination styling */
.pagination {
    margin-top: 2rem;
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.pagination a {
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
    border: 1px solid #007bff;
    transition: all 0.3s ease;
}

.pagination a.active {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
    border-color: #6a11cb;
    pointer-events: none;
}

.pagination a:hover:not(.active) {
    background: #007bff;
    color: #fff;
    border-color: #007bff;
}
</style>

<div class="admin-wrap">
    <h1>User Feedback</h1>
    <p class="muted">Below are all messages sent by users via the contact form.</p>

    <?php if(empty($contactMessages)): ?>
        <div class="card">
            <p class="muted">No messages yet.</p>
        </div>
    <?php else: ?>
        <div class="feedback-container">
            <?php foreach($contactMessages as $msg): ?>
                <div class="feedback-card">
                    <div class="feedback-header">
                        <h3><?php echo esc($msg['username']); ?></h3>
                        <small><?php echo esc($msg['email']); ?></small>
                    </div>
                    <p class="feedback-message"><?php echo nl2br(esc($msg['message'])); ?></p>
                    <div class="feedback-footer">
                        <span>User ID: <?php echo esc($msg['user_id']); ?></span>
                        <span class="date"><?php echo esc($msg['created_at']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination links -->
        <div class="pagination">
            <?php if($page > 1): ?>
                <a href="?page=<?php echo $page-1; ?>">&laquo; Prev</a>
            <?php endif; ?>

            <?php for($p=1; $p<=$totalPages; $p++): ?>
                <a href="?page=<?php echo $p; ?>" <?php if($p==$page) echo 'class="active"'; ?>><?php echo $p; ?></a>
            <?php endfor; ?>

            <?php if($page < $totalPages): ?>
                <a href="?page=<?php echo $page+1; ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.feedback-container {
    display: grid;
    gap: 1rem;
    margin-top: 1.5rem;
}

.feedback-card {
    background: #fff;
    border-radius: 10px;
    padding: 1rem 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.2s ease-in-out;
}

.feedback-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
}

.feedback-header {
    display: flex;
    flex-direction: column;
    margin-bottom: 0.5rem;
}

.feedback-header h3 {
    margin: 0;
    color: #333;
}

.feedback-header small {
    color: #777;
    font-size: 0.9rem;
}

.feedback-message {
    color: #444;
    margin: 0.8rem 0;
    line-height: 1.5;
}

.feedback-footer {
    display: flex;
    justify-content: space-between;
    color: #666;
    font-size: 0.85rem;
    border-top: 1px solid #eee;
    padding-top: 0.5rem;
}

.pagination {
    margin-top: 1.5rem;
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.pagination a {
    padding: 6px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
}

.pagination a.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.pagination a:hover {
    background-color: #007bff;
    color: white;
}
</style>

<?php include "includes/footer.php"; ?>
