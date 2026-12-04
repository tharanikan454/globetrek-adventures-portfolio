<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$message = '';

// Handle admin form actions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Admin can add staff, admin, or user accounts.
    if ($action === 'save_user') {
        $name = clean($_POST['full_name']);
        $email = clean($_POST['email']);
        $phone = clean($_POST['phone']);
        $role = clean($_POST['role']);
        $password = $_POST['password'] ?? '';

        if ($name && $email && $role && $password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password, role, status) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$name, $email, $phone, $hash, $role, 'active']);
            $message = 'User saved successfully.';
        }
    }

    // Admin can block or active users.
    if ($action === 'change_user_status') {
        $stmt = $pdo->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmt->execute([clean($_POST['status']), (int)$_POST['user_id']]);
        $message = 'User status updated.';
    }

    // Admin can remove staff/user accounts.
    if ($action === 'delete_user') {
        $user_id = (int)$_POST['user_id'];
        if ($user_id !== (int)$_SESSION['user']['id']) {
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$user_id]);
            $message = 'User deleted.';
        } else {
            $message = 'You cannot delete your own account.';
        }
    }

    // Admin can confirm or cancel bookings.
    if ($action === 'booking_status') {
        $stmt = $pdo->prepare('UPDATE bookings SET status = ? WHERE id = ?');
        $stmt->execute([clean($_POST['status']), (int)$_POST['booking_id']]);
        $message = 'Booking status updated.';
    }

    // Admin can reply to customer messages.
    if ($action === 'reply_query') {
        $stmt = $pdo->prepare('UPDATE customer_queries SET reply = ?, status = ? WHERE id = ?');
        $stmt->execute([clean($_POST['reply']), 'answered', (int)$_POST['query_id']]);
        $message = 'Customer message replied.';
    }

    // Admin can add packages, hotels, transport, and guides.
    if ($action === 'save_service') {
        $image = clean($_POST['image_url'] ?? '');
        $upload = upload_image('image_file');
        if ($upload) {
            $image = $upload;
        }

        $stmt = $pdo->prepare('INSERT INTO services (category, title, place, description, price, image) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            clean($_POST['category']),
            clean($_POST['title']),
            clean($_POST['place']),
            clean($_POST['description']),
            (float)$_POST['price'],
            $image
        ]);
        $message = 'Package / hotel / transport / guide saved.';
    }

    // Admin can update packages, hotels, transport, and guides.
    if ($action === 'update_service') {
        $image = clean($_POST['image_url'] ?? '');
        if ($image === '') {
            $image = clean($_POST['current_image'] ?? '');
        }
        $upload = upload_image('image_file');
        if ($upload) {
            $image = $upload;
        }

        $stmt = $pdo->prepare('UPDATE services SET category = ?, title = ?, place = ?, description = ?, price = ?, image = ? WHERE id = ?');
        $stmt->execute([
            clean($_POST['category']),
            clean($_POST['title']),
            clean($_POST['place']),
            clean($_POST['description']),
            (float)$_POST['price'],
            $image,
            (int)$_POST['service_id']
        ]);
        $message = 'Service updated.';
    }

    // Admin can remove packages, hotels, transport, and guides.
    if ($action === 'delete_service') {
        $stmt = $pdo->prepare('DELETE FROM services WHERE id = ?');
        $stmt->execute([(int)$_POST['service_id']]);
        $message = 'Service deleted.';
    }
}

// Get dashboard data from database.
$users = $pdo->query('SELECT id, full_name, email, phone, role, status, created_at FROM users ORDER BY id DESC')->fetchAll();
$bookings = $pdo->query('SELECT * FROM bookings ORDER BY id DESC')->fetchAll();
$queries = $pdo->query('SELECT * FROM customer_queries ORDER BY id DESC')->fetchAll();
$services = $pdo->query('SELECT * FROM services ORDER BY id DESC')->fetchAll();
$history = $pdo->query('SELECT * FROM login_history ORDER BY id DESC LIMIT 20')->fetchAll();
$report = $pdo->query("SELECT COUNT(*) AS total_bookings, COALESCE(SUM(total_price),0) AS sales FROM bookings WHERE status IN ('confirmed','completed')")->fetch();
$customerCount = $pdo->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->fetch();
$messageReport = $pdo->query("SELECT COUNT(*) AS total_messages, COALESCE(SUM(CASE WHEN status='new' THEN 1 ELSE 0 END),0) AS new_messages FROM customer_queries")->fetch();
$recentQueries = $pdo->query('SELECT * FROM customer_queries ORDER BY id DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | GlobeTrek Adventures</title>
  <link rel="stylesheet" href="../../assets/CSS/style.css">
  <style>
    .dashboard-nav a { margin: 4px; }
    .mini-form { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; align-items: end; }
    .action-form { display: flex; gap: 6px; }
    .action-form select, .action-form button { min-width: 110px; }
    .badge { padding: 4px 8px; background: #e8f3ea; border: 1px solid #b8d0bf; }
    .table-wrap { overflow-x: auto; }
    .money { color: #386641; font-weight: bold; white-space: nowrap; }
    .service-edit { display: grid; gap: 8px; }
    .button-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    @media (max-width: 850px) { .mini-form { grid-template-columns: 1fr; } .action-form { display: block; } }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a class="brand" href="../../index.html">GlobeTrek Adventures</a>
      <nav class="main-nav">
        <a href="#users">Users</a>
        <a href="#bookings">Bookings</a>
        <a href="#services">Packages</a>
        <a href="#reports">Reports</a>
        <a href="#messages">Messages</a>
        <a href="../auth/logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero">
      <div>
        <h1>Admin Dashboard</h1>
      </div>
      <img src="../../assets/files/Travel Manager.jpeg" alt="Travel manager">
    </section>
    <?php if ($message): ?><p class="message"><?php echo $message; ?></p><?php endif; ?>

    <!-- Reports section -->
    <section class="section" id="reports">
      <h2 class="section-title">Reports</h2>
      <div class="grid">
        <article class="card"><h3>Total Customers</h3><p class="price"><?php echo $customerCount['total']; ?></p></article>
        <article class="card"><h3>Confirmed Bookings</h3><p class="price"><?php echo $report['total_bookings']; ?></p></article>
        <article class="card"><h3>Sales Amount</h3><p class="price">Rs. <?php echo number_format($report['sales']); ?></p></article>
        <article class="card"><h3>Total Messages</h3><p class="price"><?php echo $messageReport['total_messages']; ?></p></article>
        <article class="card"><h3>New Messages</h3><p class="price"><?php echo $messageReport['new_messages']; ?></p></article>
      </div>
      <h3>Recent Customer Messages</h3>
      <div class="table-wrap">
        <table>
          <tr><th>Name</th><th>Email</th><th>Message</th><th>Status</th></tr>
          <?php if (count($recentQueries) === 0): ?>
          <tr><td colspan="4">No customer messages yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($recentQueries as $q): ?>
          <tr>
            <td><?php echo $q['name']; ?></td>
            <td><?php echo $q['email']; ?></td>
            <td><?php echo $q['message']; ?></td>
            <td><span class="badge"><?php echo $q['status']; ?></span></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </section>

    <!-- Staff and user management section -->
    <section class="section" id="users">
      <h2 class="section-title">Manage Staff and Users</h2>
      <form method="post" class="form-box mini-form">
        <input type="hidden" name="action" value="save_user">
        <div><label>Full Name</label><input name="full_name" required></div>
        <div><label>Email</label><input type="email" name="email" required></div>
        <div><label>Phone</label><input name="phone"></div>
        <div><label>Password</label><input type="password" name="password" required></div>
        <div>
          <label>Role</label>
          <select name="role"><option value="staff">Staff</option><option value="admin">Admin</option><option value="user">User</option></select>
        </div>
        <button type="submit">Add Account</button>
      </form>
      <div class="table-wrap">
        <table>
          <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Action</th></tr>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?php echo $u['full_name']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><?php echo $u['phone']; ?></td>
            <td><?php echo $u['role']; ?></td>
            <td><span class="badge"><?php echo $u['status']; ?></span></td>
            <td>
              <form method="post" class="action-form">
                <input type="hidden" name="action" value="change_user_status">
                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                <select name="status"><option <?php echo selected($u['status'], 'active'); ?>>active</option><option <?php echo selected($u['status'], 'blocked'); ?>>blocked</option></select>
                <button>Update</button>
              </form>
              <form method="post">
                <input type="hidden" name="action" value="delete_user">
                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                <button>Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </section>

    <!-- Booking management section -->
    <section class="section" id="bookings">
      <h2 class="section-title">Control Bookings</h2>
      <div class="table-wrap">
        <table>
          <tr><th>Type</th><th>Customer</th><th>Contact</th><th>Item</th><th>Date</th><th>Unit Price</th><th>Quantity</th><th>Total Price</th><th>Status</th><th>Action</th></tr>
          <?php if (count($bookings) === 0): ?>
          <tr><td colspan="10">No bookings yet. Customer booking pannina unit price, quantity and total price inga show aagum.</td></tr>
          <?php endif; ?>
          <?php foreach ($bookings as $b): ?>
          <tr>
            <td><?php echo $b['service_type']; ?></td>
            <td><?php echo $b['customer_name']; ?></td>
            <td><?php echo $b['phone']; ?><br><?php echo $b['email']; ?></td>
            <td><?php echo $b['item_name']; ?></td>
            <td><?php echo $b['travel_date']; ?></td>
            <td><span class="money">Rs. <?php echo number_format($b['unit_price']); ?></span></td>
            <td><?php echo $b['quantity']; ?></td>
            <td><span class="money">Rs. <?php echo number_format($b['total_price']); ?></span></td>
            <td><span class="badge"><?php echo $b['status']; ?></span></td>
            <td>
              <form method="post" class="action-form">
                <input type="hidden" name="action" value="booking_status">
                <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                <select name="status">
                  <option <?php echo selected($b['status'], 'pending'); ?>>pending</option>
                  <option <?php echo selected($b['status'], 'confirmed'); ?>>confirmed</option>
                  <option <?php echo selected($b['status'], 'completed'); ?>>completed</option>
                  <option <?php echo selected($b['status'], 'cancelled'); ?>>cancelled</option>
                </select>
                <button>Save</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </section>

    <!-- Package, hotel, transport and guide management section -->
    <section class="section" id="services">
      <h2 class="section-title">Manage Packages, Hotels, Transport and Guides</h2>
      <form method="post" enctype="multipart/form-data" class="form-box mini-form">
        <input type="hidden" name="action" value="save_service">
        <div><label>Type</label><select name="category"><option value="package">Package</option><option value="hotel">Hotel</option><option value="transport">Transport</option><option value="guide">Travel Guide</option></select></div>
        <div><label>Title</label><input name="title" required></div>
        <div><label>Place</label><input name="place" required></div>
        <div><label>Price</label><input type="number" name="price" required></div>
        <div><label>Google Image Link</label><input name="image_url" placeholder="https://..."></div>
        <div><label>Upload Image</label><input type="file" name="image_file"></div>
        <div><label>Description</label><input name="description" required></div>
        <button type="submit">Save Service</button>
      </form>
      <h3>Service Price List</h3>
      <div class="table-wrap">
        <table>
          <tr><th>Type</th><th>Title</th><th>Place</th><th>Price</th></tr>
          <?php foreach ($services as $s): ?>
          <tr>
            <td><?php echo $s['category']; ?></td>
            <td><?php echo $s['title']; ?></td>
            <td><?php echo $s['place']; ?></td>
            <td><span class="money">Rs. <?php echo number_format($s['price']); ?></span></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
      <div class="grid">
        <?php foreach ($services as $s): ?>
        <article class="card">
          <?php if ($s['image']): ?><img src="<?php echo image_src($s['image']); ?>" alt="<?php echo $s['title']; ?>"><?php endif; ?>
          <form method="post" enctype="multipart/form-data" class="service-edit">
            <input type="hidden" name="action" value="update_service">
            <input type="hidden" name="service_id" value="<?php echo $s['id']; ?>">
            <input type="hidden" name="current_image" value="<?php echo $s['image']; ?>">
            <label>Type</label>
            <select name="category">
              <option value="package" <?php echo selected($s['category'], 'package'); ?>>Package</option>
              <option value="hotel" <?php echo selected($s['category'], 'hotel'); ?>>Hotel</option>
              <option value="transport" <?php echo selected($s['category'], 'transport'); ?>>Transport</option>
              <option value="guide" <?php echo selected($s['category'], 'guide'); ?>>Travel Guide</option>
            </select>
            <label>Title</label>
            <input name="title" value="<?php echo $s['title']; ?>" required>
            <label>Place</label>
            <input name="place" value="<?php echo $s['place']; ?>" required>
            <label>Price</label>
            <input type="number" name="price" value="<?php echo $s['price']; ?>" required>
            <label>Image Link</label>
            <input name="image_url" value="<?php echo $s['image']; ?>">
            <label>Upload New Image</label>
            <input type="file" name="image_file">
            <label>Description</label>
            <textarea name="description" required><?php echo $s['description']; ?></textarea>
            <div class="button-row">
              <button type="submit">Update</button>
              <button type="submit" name="action" value="delete_service">Remove</button>
            </div>
          </form>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Customer query section -->
    <section class="section" id="messages">
      <h2 class="section-title">Customer Queries</h2>
      <div class="table-wrap">
        <table>
          <tr><th>Name</th><th>Email</th><th>Message</th><th>Status</th><th>Reply</th></tr>
          <?php if (count($queries) === 0): ?>
          <tr><td colspan="5">No customer messages yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($queries as $q): ?>
          <tr>
            <td><?php echo $q['name']; ?></td>
            <td><?php echo $q['email']; ?></td>
            <td><?php echo $q['message']; ?></td>
            <td><span class="badge"><?php echo $q['status']; ?></span></td>
            <td>
              <form method="post">
                <input type="hidden" name="action" value="reply_query">
                <input type="hidden" name="query_id" value="<?php echo $q['id']; ?>">
                <textarea name="reply"><?php echo $q['reply']; ?></textarea>
                <button>Save Reply</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </section>

    <!-- Login history section -->
    <section class="section">
      <h2 class="section-title">Login History</h2>
      <div class="table-wrap">
        <table>
          <tr><th>Email</th><th>Role</th><th>Status</th><th>IP</th><th>Date</th></tr>
          <?php foreach ($history as $h): ?>
          <tr><td><?php echo $h['email']; ?></td><td><?php echo $h['role']; ?></td><td><?php echo $h['status']; ?></td><td><?php echo $h['ip_address']; ?></td><td><?php echo $h['created_at']; ?></td></tr>
          <?php endforeach; ?>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
