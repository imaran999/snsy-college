<?php
// config.php should be a separate file
require_once 'config.php';
require_once 'db.php';
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php?msg=Please login first');
    exit();
}


// Handle status update
if (isset($_POST['update_status'])) {
    $id = $conn->real_escape_string($_POST['id']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $update_sql = "UPDATE contacts SET status = '$status' WHERE id = $id";
    $conn->query($update_sql);
}

// Handle search
$search = '';
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM contacts WHERE 
            name LIKE '%$search%' OR 
            email LIKE '%$search%' OR 
            phone LIKE '%$search%' OR 
            subject LIKE '%$search%' 
            ORDER BY submission_date DESC";
} else {
    $sql = "SELECT * FROM contacts ORDER BY submission_date DESC";
}

$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNSY COLLEGE - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/normalize.css">
    <!-- Chart.js for earnings graph -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style> 
    .search-bar {
            display: flex;
            gap: 10px;
        }
        
        .search-bar input {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 250px;
            margin-bottom:5px;
        }
        
        .search-bar button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom:5px;

        }
        
        .contact-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .contact-table th, 
        .contact-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .contact-table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
        }
        
        .contact-table tr:hover {
            background-color: var(--light-gray);
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-read {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-replied {
            background-color: #d4edda;
            color: #155724;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-view {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-reply {
            background-color: var(--success-color);
            color: white;
        }
        
        .btn-delete {
            background-color: var(--danger-color);
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 5px;
        }
        
        .pagination a, 
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: var(--primary-color);
            border-radius: 4px;
        }
        
        .pagination a:hover {
            background-color: #f1f1f1;
        }
        
        .pagination .active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--dark-gray);
        }
        
        .empty-state i {
            font-size: 50px;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            width: 80%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .modal-header h2 {
            margin: 0;
            color: var(--primary-color);
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }
        
        .message-details {
            margin-bottom: 20px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        
        .detail-label {
            font-weight: 600;
            width: 100px;
            color: var(--dark-gray);
        }
        
        .detail-value {
            flex: 1;
        }
        
        .message-content {
            background-color: var(--light-gray);
            padding: 15px;
            border-radius: 4px;
            margin-top: 15px;
        }
        
        .reply-form {
            margin-top: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            min-height: 100px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .search-bar {
                width: 100%;
            }
            
            .search-bar input {
                flex: 1;
            }
            
            .contact-table {
                display: block;
                overflow-x: auto;
            }
            
            .modal-content {
                width: 95%;
            }
        }</style>
</head>
<body>
    <!-- desktop header -->
    <?php include('./desktop-header.php') ?>
    <!-- mobile header -->
    <?php include('./mobile-sidebar.php') ?>
    
    <!-- Main Content Area -->
    <main class="main-content">
       <div class="admin-container">
        <div class="header">
           
            <form class="search-bar" method="GET" action="inquery.php">
                <input type="text" name="search" placeholder="Search messages..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
                <?php if (!empty($search)): ?>
                    <a href="inquery.php" class="btn" style="background-color: var(--dark-gray); color: white; text-decoration: none;"><i class="fas fa-times"></i> Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <?php if ($result->num_rows > 0): ?>
            <table class="contact-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo ucfirst(htmlspecialchars($row['subject'])); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($row['submission_date'])); ?></td>
                            <td>
                                <form method="POST" action="inquery.php" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" style="padding: 4px; border-radius: 4px; border: 1px solid #ddd;">
                                        <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="read" <?php echo $row['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                        <option value="replied" <?php echo $row['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-view" onclick="viewMessage(<?php echo $row['id']; ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-reply" onclick="replyMessage(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['email']); ?>')">
                                        <i class="fas fa-reply"></i> Reply
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-envelope-open-text"></i>
                <h3>No messages found</h3>
                <p>There are no contact messages to display.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- View Message Modal -->
    <div class="modal" id="viewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Message Details</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div id="messageDetails"></div>
        </div>
    </div>
    
    <!-- Reply Message Modal -->
    <div class="modal" id="replyModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Reply to Message</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <form id="replyForm" method="POST" action="send-reply.php">
                <input type="hidden" id="replyId" name="id">
                <input type="hidden" id="replyEmail" name="email">
                
                <div class="form-group">
                    <label for="replySubject">Subject</label>
                    <input type="text" id="replySubject" name="subject" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="replyMessage">Your Reply</label>
                    <textarea id="replyMessage" name="message" class="form-control" required></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn" onclick="closeModal()" style="background-color: var(--dark-gray);">Cancel</button>
                    <button type="submit" class="btn btn-reply"><i class="fas fa-paper-plane"></i> Send Reply</button>
                </div>
            </form>
        </div>
    </div>
    </main>
    
    <!-- mobie nav side bar header -->
        <?php include('./mobile-nav.php') ?>
    
    <script src="js/script.js"></script>
    <script>
        // View message details
        function viewMessage(id) {
            fetch('get-message.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    const details = document.getElementById('messageDetails');
                    details.innerHTML = `
                        <div class="message-details">
                            <div class="detail-row">
                                <div class="detail-label">Name:</div>
                                <div class="detail-value">${data.name}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Email:</div>
                                <div class="detail-value">${data.email}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Phone:</div>
                                <div class="detail-value">${data.phone}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Subject:</div>
                                <div class="detail-value">${data.subject}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Date:</div>
                                <div class="detail-value">${new Date(data.submission_date).toLocaleString()}</div>
                            </div>
                            <div class="message-content">
                                <strong>Message:</strong>
                                <p>${data.message}</p>
                            </div>
                        </div>
                    `;
                    document.getElementById('viewModal').style.display = 'flex';
                });
        }
        
        // Reply to message
        function replyMessage(id, email) {
            document.getElementById('replyId').value = id;
            document.getElementById('replyEmail').value = email;
            document.getElementById('replyModal').style.display = 'flex';
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('viewModal').style.display = 'none';
            document.getElementById('replyModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                closeModal();
            }
        }
    </script>
       
</body>
</html>


<?php $conn->close(); ?>