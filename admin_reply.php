<?php
include('../config.php');



$email = $_SESSION['email'];
$user_id = $_SESSION['id'];

// 2. FETCH DYNAMIC USER DATA
$user_query = mysqli_query($link, "SELECT * FROM tblregister WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($user_query);

// 3. FETCH ADMIN REPLIES (Aa query missing hati jena lidhe error aavti hati)
// Note: Tamara table nu naam 'tblcontact' hoy to e mujab badaljo
$contact_query = mysqli_query($link, "SELECT * FROM tblcontact WHERE email = '$email' ORDER BY id DESC");

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Replies | Electro</title>
    <?php include('UserLink.php'); ?>
    <style>
        :root {
            --accent-orange: #ff7b00;
            --sidebar-bg: #ffffff;
            --nav-text: #6c757d;
            --active-bg: #f3f6f9;
        }

        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; margin: 0; }

        /* Professional Sidebar */
        .sidebar { width: 280px; height: 100vh; background: var(--sidebar-bg); position: fixed; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.02); z-index: 1000; }
        .logo-container { display: flex; align-items: center; margin-bottom: 40px; padding-left: 10px; }
        .logo-container h2 { color: var(--accent-orange); font-weight: 800; margin-bottom: 0; letter-spacing: 1px; }

        .nav-link { display: flex; align-items: center; color: var(--nav-text) !important; text-decoration: none; padding: 14px 18px; border-radius: 12px; margin-bottom: 5px; font-weight: 500; transition: 0.3s; }
        .nav-link i { font-size: 18px; margin-right: 15px; width: 25px; text-align: center; }
        
        .nav-link::after {
            content: '\f107'; font-family: 'Font Awesome 5 Free'; font-weight: 900;
            font-size: 14px; color: #adb5bd; margin-left: auto;
        }

        .nav-link:hover { background: var(--active-bg); color: var(--accent-orange) !important; }
        .nav-link.active { background: var(--active-bg) !important; color: #000 !important; }
        .nav-link.active i { color: var(--accent-orange); }
        .nav-link.active::after { display: none; }

        .main-content { margin-left: 280px; padding: 30px; }
        .top-bar { background: white; padding: 15px 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        
        /* Message Card Styling */
        .msg-card { background: white; border-radius: 20px; padding: 0; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 25px; border: none; }
        .user-msg { padding: 20px; background: #f8f9fa; border-bottom: 1px solid #eee; }
        .admin-reply { padding: 20px; background: #fffcf5; border-left: 5px solid var(--accent-orange); }
        
        .badge-user { background: #6c757d; color: white; font-size: 10px; padding: 4px 10px; border-radius: 50px; }
        .badge-admin { background: var(--accent-orange); color: white; font-size: 10px; padding: 4px 10px; border-radius: 50px; }

        .logout-btn { background: #fee2e2; color: #dc2626; padding: 8px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s; }
        .fa-shopping-bag{color: red;}
    </style>
</head>
<body>

  <div class="sidebar">
        <div class="logo-container">
            <i class="fas fa-shopping-bag fa-2x text-orange me-2"></i>
            <h2 class="text-orange">Electro</h2>
        </div>
         <a href="Home.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Home</a>
        <a href="user_dashboard.php" class="nav-link"><i class="fas fa-cube"></i> Dashboards</a>
        <a href="wishlist.php" class="nav-link"><i class="fas fa-heart"></i> Wishlist</a>
        <a href="my_order.php" class="nav-link"><i class="fas fa-chart-pie"></i> My Orders</a>
        <a href="user_return.php" class="nav-link"><i class="fas fa-external-link-alt"></i> Returns</a>
        <a href="admin_reply.php" class="nav-link active"><i class="far fa-envelope"></i> Contact</a>
        <a href="User_Profile.php" class="nav-link"><i class="fas fa-user-circle"></i> Profile</a>
        <hr>
        <a href="../logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=<?php echo $user['fname']; ?>&background=FF8C00&color=fff" class="rounded-circle me-3" width="45">
                <div>
                    <h4 class="fw-bold mb-0">Hello, <?php echo htmlspecialchars($user['fname']); ?>! 👋</h4>
                    <p class="text-muted small mb-0">Check your message status</p>
                </div>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <h2 class="fw-bold mb-4">💬 Admin Support Inbox</h2>

        <?php if($contact_query && mysqli_num_rows($contact_query) > 0) { 
            while($row = mysqli_fetch_assoc($contact_query)) { ?>
            
            <div class="msg-card">
                <div class="user-msg">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge-user">YOUR MESSAGE</span>
                        <small class="text-muted"><?php echo date('d M Y', strtotime($row['created_at'] ?? 'now')); ?></small>
                    </div>
                    <p class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($row['message']); ?></p>
                </div>

                <?php if(!empty($row['reply_message'])) { ?>
                    <div class="admin-reply">
                        <div class="mb-2"><span class="badge-admin">ADMIN RESPONSE</span></div>
                        <p class="mb-0 text-dark"><?php echo htmlspecialchars($row['reply_message']); ?></p>
                    </div>
                <?php } else { ?>
                    <div class="p-3 bg-white text-center">
                        <small class="text-muted italic"><i class="fas fa-clock me-1"></i> Under Review: Waiting for admin response...</small>
                    </div>
                <?php } ?>
            </div>

        <?php } } else { ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="far fa-comments fa-4x text-muted opacity-25 mb-3"></i>
                <h5 class="text-muted">No contact history found.</h5>
                <p class="small text-muted">Need help? Send us a message from the contact page.</p>
            </div>
        <?php } ?>
    </div>
</body>
</html>