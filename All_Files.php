hp<?php
// setup.php - Create database tables

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE,
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255),
        type ENUM('freelancer', 'client'),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS freelancer_profiles (
        user_id INT PRIMARY KEY,
        skills TEXT,
        experience TEXT,
        portfolio TEXT,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS client_profiles (
        user_id INT PRIMARY KEY,
        business_name VARCHAR(100),
        description TEXT,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS gigs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        freelancer_id INT,
        title VARCHAR(255),
        description TEXT,
        price DECIMAL(10,2),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (freelancer_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS jobs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        client_id INT,
        title VARCHAR(255),
        description TEXT,
        budget DECIMAL(10,2),
        deadline DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('open', 'closed') DEFAULT 'open',
        FOREIGN KEY (client_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS proposals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        job_id INT,
        freelancer_id INT,
        bid_amount DECIMAL(10,2),
        proposal_text TEXT,
        status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (job_id) REFERENCES jobs(id),
        FOREIGN KEY (freelancer_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        from_id INT,
        to_id INT,
        message TEXT,
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (from_id) REFERENCES users(id),
        FOREIGN KEY (to_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        proposal_id INT,
        amount DECIMAL(10,2),
        method ENUM('cod', 'online'),
        status ENUM('pending', 'completed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (proposal_id) REFERENCES proposals(id)
    )"
];

foreach ($tables as $sql) {
    $pdo->exec($sql);
}

echo "Database tables created successfully.";
?>
php<?php
// index.php - Homepage

session_start();
$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch featured freelancers (example: top 5)
$stmt = $pdo->prepare("SELECT u.username, fp.skills FROM users u JOIN freelancer_profiles fp ON u.id = fp.user_id LIMIT 5");
$stmt->execute();
$freelancers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Job categories (hardcoded for simplicity)
$categories = ['Web Development', 'Graphic Design', 'Writing', 'Marketing', 'Data Entry'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeoplePerHour Clone</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        .section { margin-bottom: 40px; }
        .featured { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin: 10px; width: 200px; text-align: center; transition: transform 0.3s; }
        .card:hover { transform: scale(1.05); box-shadow: 0 0 15px rgba(0,0,0,0.2); }
        nav { background: #333; color: white; padding: 10px; }
        nav a { color: white; margin: 0 15px; text-decoration: none; }
        @media (max-width: 768px) { .card { width: 100%; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Freelance Marketplace</h1>
        <nav>
            <a href="register.php">Signup</a>
            <a href="login.php">Login</a>
            <a href="browse_jobs.php">Browse Jobs</a>
            <a href="browse_gigs.php">Browse Gigs</a>
        </nav>
    </header>
    <div class="container">
        <div class="section">
            <h2>Featured Freelancers</h2>
            <div class="featured">
                <?php foreach ($freelancers as $fl): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($fl['username']); ?></h3>
                        <p><?php echo htmlspecialchars($fl['skills']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="section">
            <h2>Job Categories</h2>
            <div class="featured">
                <?php foreach ($categories as $cat): ?>
                    <div class="card">
                        <h3><?php echo $cat; ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <script>
        // Example JS for interactivity if needed
        console.log('Homepage loaded');
    </script>
</body>
</html>
php<?php
// register.php - Signup

session_start();
$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $type = $_POST['type'];

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, type) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user, $email, $pass, $type]);

    $user_id = $pdo->lastInsertId();

    if ($type == 'freelancer') {
        $stmt = $pdo->prepare("INSERT INTO freelancer_profiles (user_id) VALUES (?)");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO client_profiles (user_id) VALUES (?)");
        $stmt->execute([$user_id]);
    }

    echo "<script>window.location.href = 'login.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 400px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Signup</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="type" required>
                <option value="freelancer">Freelancer</option>
                <option value="client">Client</option>
            </select>
            <button type="submit">Signup</button>
        </form>
    </div>
</body>
</html>
php<?php
// login.php - Login

session_start();
$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['type'] = $user['type'];
        echo "<script>window.location.href = 'dashboard.php';</script>";
    } else {
        echo "Invalid credentials.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 400px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
php<?php
// logout.php - Logout

session_start();
session_destroy();
echo "<script>window.location.href = 'index.php';</script>";
?>
php<?php
// dashboard.php - User Dashboard

session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$type = $_SESSION['type'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        a { color: #007bff; text-decoration: none; display: block; margin: 10px 0; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Dashboard</h2>
        <a href="logout.php">Logout</a>
        <?php if ($type == 'freelancer'): ?>
            <a href="edit_freelancer_profile.php">Edit Profile</a>
            <a href="create_gig.php">Create Gig</a>
            <a href="browse_jobs.php">Browse Jobs</a>
            <a href="messages.php">Messages</a>
        <?php else: ?>
            <a href="edit_client_profile.php">Edit Profile</a>
            <a href="post_job.php">Post Job</a>
            <a href="browse_gigs.php">Browse Gigs</a>
            <a href="messages.php">Messages</a>
        <?php endif; ?>
    </div>
</body>
</html>
php<?php
// edit_freelancer_profile.php - Edit Freelancer Profile

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'freelancer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $portfolio = $_POST['portfolio'];

    $stmt = $pdo->prepare("UPDATE freelancer_profiles SET skills = ?, experience = ?, portfolio = ? WHERE user_id = ?");
    $stmt->execute([$skills, $experience, $portfolio, $user_id]);

    echo "<script>window.location.href = 'dashboard.php';</script>";
}

$stmt = $pdo->prepare("SELECT * FROM freelancer_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Freelancer Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; height: 100px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Profile</h2>
        <form method="POST">
            <textarea name="skills" placeholder="Skills"><?php echo htmlspecialchars($profile['skills'] ?? ''); ?></textarea>
            <textarea name="experience" placeholder="Experience"><?php echo htmlspecialchars($profile['experience'] ?? ''); ?></textarea>
            <textarea name="portfolio" placeholder="Portfolio"><?php echo htmlspecialchars($profile['portfolio'] ?? ''); ?></textarea>
            <button type="submit">Save</button>
        </form>
    </div>
</body>
</html>
php<?php
// edit_client_profile.php - Edit Client Profile

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'client') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $business_name = $_POST['business_name'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("UPDATE client_profiles SET business_name = ?, description = ? WHERE user_id = ?");
    $stmt->execute([$business_name, $description, $user_id]);

    echo "<script>window.location.href = 'dashboard.php';</script>";
}

$stmt = $pdo->prepare("SELECT * FROM client_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Client Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 100px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Profile</h2>
        <form method="POST">
            <input type="text" name="business_name" placeholder="Business Name" value="<?php echo htmlspecialchars($profile['business_name'] ?? ''); ?>">
            <textarea name="description" placeholder="Description"><?php echo htmlspecialchars($profile['description'] ?? ''); ?></textarea>
            <button type="submit">Save</button>
        </form>
    </div>
</body>
</html>
php<?php
// create_gig.php - Create Gig for Freelancer

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'freelancer') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $freelancer_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO gigs (freelancer_id, title, description, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$freelancer_id, $title, $description, $price]);

    echo "<script>window.location.href = 'dashboard.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Gig</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 150px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Create Gig</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="number" name="price" placeholder="Price" step="0.01" required>
            <button type="submit">Create</button>
        </form>
    </div>
</body>
</html>
php<?php
// browse_gigs.php - Browse Gigs

session_start();
$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$stmt = $pdo->prepare("SELECT g.*, u.username FROM gigs g JOIN users u ON g.freelancer_id = u.id");
$stmt->execute();
$gigs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Gigs</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        .gig { border-bottom: 1px solid #ddd; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Browse Gigs</h2>
        <?php foreach ($gigs as $gig): ?>
            <div class="gig">
                <h3><?php echo htmlspecialchars($gig['title']); ?></h3>
                <p>By: <?php echo htmlspecialchars($gig['username']); ?></p>
                <p><?php echo htmlspecialchars($gig['description']); ?></p>
                <p>Price: $<?php echo $gig['price']; ?></p>
                <!-- For simplicity, no order system implemented, but can add link to order -->
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
php<?php
// post_job.php - Post Job for Client

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'client') {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];
    $client_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO jobs (client_id, title, description, budget, deadline) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$client_id, $title, $description, $budget, $deadline]);

    echo "<script>window.location.href = 'dashboard.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 150px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Post Job</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="number" name="budget" placeholder="Budget" step="0.01" required>
            <input type="date" name="deadline" required>
            <button type="submit">Post</button>
        </form>
    </div>
</body>
</html>
php<?php
// browse_jobs.php - Browse Jobs

session_start();
$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$stmt = $pdo->prepare("SELECT j.*, u.username FROM jobs j JOIN users u ON j.client_id = u.id WHERE status = 'open'");
$stmt->execute();
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Jobs</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        .job { border-bottom: 1px solid #ddd; padding: 10px; margin-bottom: 10px; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Browse Jobs</h2>
        <?php foreach ($jobs as $job): ?>
            <div class="job">
                <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                <p>By: <?php echo htmlspecialchars($job['username']); ?></p>
                <p><?php echo htmlspecialchars($job['description']); ?></p>
                <p>Budget: $<?php echo $job['budget']; ?> | Deadline: <?php echo $job['deadline']; ?></p>
                <?php if (isset($_SESSION['type']) && $_SESSION['type'] == 'freelancer'): ?>
                    <a href="submit_proposal.php?job_id=<?php echo $job['id']; ?>">Submit Proposal</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['type']) && $_SESSION['type'] == 'client' && $job['client_id'] == $_SESSION['user_id']): ?>
                    <a href="view_proposals.php?job_id=<?php echo $job['id']; ?>">View Proposals</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
php<?php
// submit_proposal.php - Submit Proposal for Job

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'freelancer' || !isset($_GET['job_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$job_id = $_GET['job_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bid_amount = $_POST['bid_amount'];
    $proposal_text = $_POST['proposal_text'];
    $freelancer_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO proposals (job_id, freelancer_id, bid_amount, proposal_text) VALUES (?, ?, ?, ?)");
    $stmt->execute([$job_id, $freelancer_id, $bid_amount, $proposal_text]);

    echo "<script>window.location.href = 'browse_jobs.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Proposal</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 150px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Submit Proposal</h2>
        <form method="POST">
            <input type="number" name="bid_amount" placeholder="Bid Amount" step="0.01" required>
            <textarea name="proposal_text" placeholder="Proposal Text" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
php<?php
// view_proposals.php - View Proposals for Job

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'client' || !isset($_GET['job_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$job_id = $_GET['job_id'];

// Check if job belongs to client
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND client_id = ?");
$stmt->execute([$job_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    die("Unauthorized");
}

$stmt = $pdo->prepare("SELECT p.*, u.username FROM proposals p JOIN users u ON p.freelancer_id = u.id WHERE job_id = ?");
$stmt->execute([$job_id]);
$proposals = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Proposals</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        .proposal { border-bottom: 1px solid #ddd; padding: 10px; margin-bottom: 10px; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Proposals</h2>
        <?php foreach ($proposals as $prop): ?>
            <div class="proposal">
                <h3>From: <?php echo htmlspecialchars($prop['username']); ?></h3>
                <p>Bid: $<?php echo $prop['bid_amount']; ?></p>
                <p><?php echo htmlspecialchars($prop['proposal_text']); ?></p>
                <?php if ($prop['status'] == 'pending'): ?>
                    <a href="accept_proposal.php?proposal_id=<?php echo $prop['id']; ?>">Accept</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
php<?php
// accept_proposal.php - Accept Proposal

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'client' || !isset($_GET['proposal_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$proposal_id = $_GET['proposal_id'];

// Update proposal status
$stmt = $pdo->prepare("UPDATE proposals SET status = 'accepted' WHERE id = ?");
$stmt->execute([$proposal_id]);

// Close job
$stmt = $pdo->prepare("UPDATE jobs SET status = 'closed' WHERE id = (SELECT job_id FROM proposals WHERE id = ?)");
$stmt->execute([$proposal_id]);

echo "<script>window.location.href = 'payment.php?proposal_id=$proposal_id';</script>";
?>
php<?php
// messages.php - List Messages/Conversations

session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];

// Get unique conversations
$stmt = $pdo->prepare("SELECT DISTINCT CASE WHEN from_id = ? THEN to_id ELSE from_id END AS other_user, u.username 
                       FROM messages m JOIN users u ON (CASE WHEN from_id = ? THEN to_id ELSE from_id END) = u.id 
                       WHERE from_id = ? OR to_id = ?");
$stmt->execute([$user_id, $user_id, $user_id, $user_id]);
$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        a { color: #007bff; text-decoration: none; display: block; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Conversations</h2>
        <?php foreach ($conversations as $conv): ?>
            <a href="chat.php?other_user=<?php echo $conv['other_user']; ?>"><?php echo htmlspecialchars($conv['username']); ?></a>
        <?php endforeach; ?>
    </div>
</body>
</html>
php<?php
// chat.php - Chat with User

session_start();
if (!isset($_SESSION['user_id']) || !isset($_GET['other_user'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];
$other_user = $_GET['other_user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO messages (from_id, to_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $other_user, $message]);

    echo "<script>window.location.href = 'chat.php?other_user=$other_user';</script>";
}

$stmt = $pdo->prepare("SELECT m.*, u.username AS from_username FROM messages m JOIN users u ON m.from_id = u.id 
                       WHERE (from_id = ? AND to_id = ?) OR (from_id = ? AND to_id = ?) ORDER BY timestamp");
$stmt->execute([$user_id, $other_user, $other_user, $user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .chat-container { max-width: 600px; margin: 20px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        .message { padding: 10px; margin-bottom: 10px; border-radius: 4px; }
        .sent { background: #007bff; color: white; text-align: right; }
        .received { background: #ddd; text-align: left; }
        form { margin-top: 20px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="chat-container">
        <h2>Chat</h2>
        <?php foreach ($messages as $msg): ?>
            <div class="message <?php echo $msg['from_id'] == $user_id ? 'sent' : 'received'; ?>">
                <strong><?php echo htmlspecialchars($msg['from_username']); ?>:</strong> <?php echo htmlspecialchars($msg['message']); ?>
                <small><?php echo $msg['timestamp']; ?></small>
            </div>
        <?php endforeach; ?>
        <form method="POST">
            <textarea name="message" placeholder="Type message" required></textarea>
            <button type="submit">Send</button>
        </form>
    </div>
    <script>
        // Scroll to bottom
        window.scrollTo(0, document.body.scrollHeight);
    </script>
</body>
</html>
php<?php
// payment.php - Payment System

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'client' || !isset($_GET['proposal_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$host = 'localhost';
$dbname = 'dbodgylwclb0hk';
$username = 'uaosgoziu56jm';
$password = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$proposal_id = $_GET['proposal_id'];

// Get proposal details
$stmt = $pdo->prepare("SELECT * FROM proposals WHERE id = ?");
$stmt->execute([$proposal_id]);
$proposal = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $method = $_POST['method'];
    $amount = $proposal['bid_amount']; // Full payment for simplicity

    $stmt = $pdo->prepare("INSERT INTO payments (proposal_id, amount, method) VALUES (?, ?, ?)");
    $stmt->execute([$proposal_id, $amount, $method]);

    // For dummy online, mark as completed
    if ($method == 'online') {
        $payment_id = $pdo->lastInsertId();
        $stmt = $pdo->prepare("UPDATE payments SET status = 'completed' WHERE id = ?");
        $stmt->execute([$payment_id]);
    }

    echo "<script>window.location.href = 'dashboard.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        .form-container { max-width: 400px; margin: 50px auto; padding: 20px; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Make Payment</h2>
        <p>Amount: $<?php echo $proposal['bid_amount']; ?></p>
        <form method="POST">
            <select name="method" required>
                <option value="cod">Cash on Delivery</option>
                <option value="online">Dummy Online Payment</option>
            </select>
            <button type="submit">Pay</button>
        </form>
    </div>
</body>
</html>
