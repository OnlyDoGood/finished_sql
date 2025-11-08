<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

// Guard: ensure the goals columns exist before running any queries that reference them.
// If they don't exist (migration not run), show a friendly message instead of letting
// the page die with a hard MySQL exception.
$colCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'fitness_goals'");
if (!$colCheck || $colCheck->num_rows === 0) {
    // Render a simple informative page and stop further execution.
    include 'includes/bookingHeader.php';
    ?>
    <div class="goals-container">
        <div class="goals-header">
            <h2>Goals feature unavailable</h2>
        </div>
        <div class="message error">
            <p>The required database columns for the Goals feature are missing (column <code>fitness_goals</code>).</p>
            <p>To enable this feature, run the migrations from the project root. In PowerShell run:</p>
            <pre style="background:#f6f8fa;padding:10px;border-radius:6px">php migrations/run_all.php</pre>
            <p>After running the migration, reload this page. If you don't have CLI access, ask an administrator to run the command or contact support.</p>
        </div>
    </div>
    <?php
    include 'includes/footer-2.php';
    exit();
}

if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit();
}

$userId = (int)$_SESSION['userid'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    $goals = $conn->real_escape_string($_POST['fitness_goals'] ?? '');
    $weightGoal = !empty($_POST['weight_goal']) ? (float)$_POST['weight_goal'] : 'NULL';
    $targetDate = !empty($_POST['target_date']) ? "'" . $conn->real_escape_string($_POST['target_date']) . "'" : 'NULL';

    $sql = "UPDATE users SET 
            fitness_goals = '$goals',
            weight_goal = $weightGoal,
            target_date = $targetDate
            WHERE id = $userId";

    if ($conn->query($sql)) {
        $_SESSION['success_message'] = 'Your goals have been updated successfully!';
    } else {
        $_SESSION['error_message'] = 'Error updating goals. Please try again.';
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch current goals
$result = $conn->query("SELECT fitness_goals, weight_goal, target_date FROM users WHERE id = $userId");
$user = $result->fetch_assoc();

include 'includes/bookingHeader.php';
?>

<div class="goals-container">
    <div class="goals-header">
        <h2>Your Fitness Goals</h2>
        <p class="back-link">
            <a href="dashboard.php" class="btn btn-outline">
                <span class="material-icons arrow_back">arrow_back</span> Back to Dashboard
            </a>
        </p>
    </div>

    <?php if (!empty($_SESSION['success_message'])): ?>
        <div class="message success">
            <?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error_message'])): ?>
        <div class="message error">
            <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <form method="post" class="goals-form" id="goalsForm">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
        
        <div class="form-group">
            <label for="fitness_goals">What are your fitness goals?</label>
            <textarea name="fitness_goals" id="fitness_goals" rows="4" placeholder="e.g., Build muscle, lose weight, improve endurance..."><?php echo htmlspecialchars($user['fitness_goals'] ?? ''); ?></textarea>
            <small class="form-help">Share your goals with your coaches to help them plan your sessions better.</small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="weight_goal">Target Weight (kg)</label>
                <input type="number" step="0.1" name="weight_goal" id="weight_goal" value="<?php echo htmlspecialchars($user['weight_goal'] ?? ''); ?>" placeholder="e.g., 70.5">
            </div>

            <div class="form-group">
                <label for="target_date">Target Date</label>
                <input type="date" name="target_date" id="target_date" value="<?php echo htmlspecialchars($user['target_date'] ?? ''); ?>" min="<?php echo date('Y-m-d'); ?>">
                <small class="form-help">When do you want to achieve this goal?</small>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Goals</button>
            <button type="reset" class="btn btn-outline">Reset</button>
        </div>
    </form>

    <div class="goals-tips">
        <h3>Tips for Setting Goals</h3>
        <ul>
            <li>Be specific about what you want to achieve</li>
            <li>Set realistic and achievable targets</li>
            <li>Break down long-term goals into smaller milestones</li>
            <li>Update your goals regularly as you progress</li>
        </ul>
    </div>
</div>

<style>
.goals-container {
    max-width: 800px;
    margin: 28px auto;
    padding: 24px;
    background: var(--card, #fff);
    border-radius: var(--radius, 12px);
    box-shadow: var(--shadow, 0 6px 18px rgba(15,23,42,0.08));
}

.goals-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.goals-header h2 {
    margin: 0;
    font-size: 1.5rem;
    color: var(--text-strong, #0f1724);
}

.goals-form {
    margin: 20px 0;
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--text-strong, #0f1724);
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 8px;
    background: var(--bg, #f5f7fb);
    color: var(--text, #111827);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-help {
    display: block;
    margin-top: 4px;
    font-size: 0.875rem;
    color: var(--muted, #6b7280);
}

.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

.btn-primary {
    background: var(--accent, #2563eb);
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background: var(--accent-2, #1d4ed8);
    transform: translateY(-1px);
}

.goals-tips {
    margin-top: 32px;
    padding: 20px;
    background: rgba(99,102,241,0.04);
    border-radius: 8px;
}

.goals-tips h3 {
    margin: 0 0 12px;
    font-size: 1.1rem;
    color: var(--text-strong, #0f1724);
}

.goals-tips ul {
    margin: 0;
    padding-left: 20px;
    color: var(--text, #111827);
}

.goals-tips li {
    margin: 8px 0;
}

@media (max-width: 700px) {
    .goals-container {
        margin: 16px;
        padding: 16px;
    }

    .goals-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }

    .form-actions {
        flex-direction: column;
    }

    .form-actions button {
        width: 100%;
    }
}
</style>

<?php include 'includes/footer-2.php'; ?>