<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('/auth/login.php');
}

$user = getCurrentUser();

// Handle message status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $messageId = (int)$_POST['message_id'];
    $newStatus = sanitizeInput($_POST['status']);
    
    $stmt = executeQuery(
        "UPDATE contact_messages SET status = ? WHERE id = ?",
        [$newStatus, $messageId],
        'si'
    );
    
    if ($stmt) {
        showSuccess('Message status updated successfully!');
    } else {
        showError('Failed to update message status.');
    }
}

// Fetch all contact messages
$messages = fetchResults(
    "SELECT * FROM contact_messages ORDER BY created_at DESC",
    [],
    ''
);

$pageTitle = 'Contact Messages';
require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* 🏆 Award-Winning Design System - Admin Messages Page */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        --secondary-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 50%, #10b981 100%);
        --accent-gradient: linear-gradient(135deg, #f59e0b 0%, #ef4444 50%, #ec4899 100%);
        --premium-gradient: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4c1d95 100%);
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --surface: #ffffff;
        --surface-elevated: #f8fafc;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --border: #e2e8f0;
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        --shadow-glow: 0 0 20px rgba(59, 130, 246, 0.3);
        --radius-xl: 1rem;
        --radius-2xl: 1.5rem;
        --transition-normal: 300ms cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .admin-container {
        display: flex;
        min-height: calc(100vh - 120px);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .admin-sidebar {
        width: 280px;
        background: var(--premium-gradient);
        color: white;
        padding: 2rem 0;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }
    
    .sidebar-header {
        padding: 0 1.5rem;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .admin-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--accent-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin: 0 auto 1rem;
    }
    
    .sidebar-nav {
        list-style: none;
    }
    
    .sidebar-nav li {
        margin-bottom: 0.5rem;
    }
    
    .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.5rem;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav a:hover,
    .sidebar-nav a.active {
        background: rgba(59, 130, 246, 0.2);
        color: white;
    }
    
    .main-content {
        flex: 1;
        padding: 2rem;
        background: var(--card-bg);
    }
    
    .messages-grid {
        display: grid;
        gap: 1.5rem;
    }
    
    .message-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .message-card:hover {
        transform: translateY(-2px);
    }
    
    .message-card.unread {
        border-left: 4px solid var(--brand-1);
    }
    
    .message-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: start;
    }
    
    .sender-info h4 {
        margin-bottom: 0.25rem;
        color: var(--text-dark);
    }
    
    .sender-info p {
        color: var(--text-light);
        font-size: 14px;
        margin: 0;
    }
    
    .message-meta {
        text-align: right;
        font-size: 12px;
        color: var(--text-light);
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-top: 0.5rem;
        display: inline-block;
    }
    
    .status-new {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-read {
        background: #e0e7ff;
        color: #3730a3;
    }
    
    .status-replied {
        background: #d1fae5;
        color: #065f46;
    }
    
    .message-content {
        padding: 1.5rem;
    }
    
    .message-text {
        color: var(--text-dark);
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    
    .message-actions {
        display: flex;
        gap: 0.5rem;
        padding: 1rem 1.5rem;
        background: var(--card-bg);
        border-top: 1px solid #f1f5f9;
    }
    
    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
    }
    
    .stats-bar {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 2rem;
        text-align: center;
    }
    
    .stat-item h3 {
        font-size: 24px;
        color: var(--brand-1);
        margin-bottom: 0.5rem;
    }
    
    @media (max-width: 768px) {
        .admin-container {
            flex-direction: column;
        }
        
        .admin-sidebar {
            width: 100%;
            padding: 1rem 0;
        }
        
        .sidebar-nav {
            display: flex;
            overflow-x: auto;
            padding: 0 1rem;
        }
        
        .sidebar-nav li {
            margin-right: 1rem;
            margin-bottom: 0;
        }
        
        .main-content {
            padding: 1rem;
        }
        
        .message-header {
            flex-direction: column;
            gap: 1rem;
        }
        
        .message-meta {
            text-align: left;
        }
    }
</style>

<div class="admin-container">
    <!-- Admin Sidebar -->
    <!-- Universal Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>Contact Messages</h1>
            <p style="color: var(--text-light);">Manage customer inquiries and support requests</p>
        </div>
        
        <!-- Stats Bar -->
        <div class="stats-bar">
            <div class="stat-item">
                <h3><?php echo count($messages); ?></h3>
                <p style="color: var(--text-light); margin: 0;">Total Messages</p>
            </div>
            <div class="stat-item">
                <h3>
                    <?php 
                    $newCount = 0;
                    foreach ($messages as $msg) {
                        if ($msg['status'] === 'new') $newCount++;
                    }
                    echo $newCount;
                    ?>
                </h3>
                <p style="color: var(--text-light); margin: 0;">New Messages</p>
            </div>
            <div class="stat-item">
                <h3>
                    <?php 
                    $repliedCount = 0;
                    foreach ($messages as $msg) {
                        if ($msg['status'] === 'replied') $repliedCount++;
                    }
                    echo $repliedCount;
                    ?>
                </h3>
                <p style="color: var(--text-light); margin: 0;">Replied</p>
            </div>
        </div>
        
        <!-- Messages -->
        <?php if (empty($messages)): ?>
            <div style="text-align: center; padding: 4rem; color: var(--text-light);">
                <div style="font-size: 64px; margin-bottom: 1rem;">💬</div>
                <h2>No Messages Yet</h2>
                <p>Customer messages will appear here</p>
            </div>
        <?php else: ?>
            <div class="messages-grid">
                <?php foreach ($messages as $message): ?>
                    <div class="message-card <?php echo $message['status'] === 'new' ? 'unread' : ''; ?>">
                        <div class="message-header">
                            <div class="sender-info">
                                <h4><?php echo htmlspecialchars($message['name']); ?></h4>
                                <p><?php echo htmlspecialchars($message['email']); ?></p>
                                <?php if ($message['phone']): ?>
                                    <p><?php echo htmlspecialchars($message['phone']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="message-meta">
                                <div><?php echo date('M d, Y', strtotime($message['created_at'])); ?></div>
                                <div><?php echo date('g:i A', strtotime($message['created_at'])); ?></div>
                                <span class="status-badge status-<?php echo $message['status']; ?>">
                                    <?php echo ucfirst($message['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="message-content">
                            <div class="message-text">
                                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                            </div>
                        </div>
                        
                        <div class="message-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="btn-small">
                                    <option value="new" <?php echo $message['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                    <option value="read" <?php echo $message['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                                    <option value="replied" <?php echo $message['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                            
                            <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: Your inquiry&body=Hi <?php echo htmlspecialchars($message['name']); ?>,%0D%0A%0D%0AThank you for contacting UdyogWave." 
                               class="btn btn-primary btn-small">Reply</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
