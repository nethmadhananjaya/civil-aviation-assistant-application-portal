<?php
include('connection.php');

$name = $email = $nic = $password = $confirm_password = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nic = trim($_POST['nic'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $nic === '' || $password === '' || $confirm_password === '') {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
    } elseif (!preg_match('/^(?=.*[a-zA-Z])(?=.*[!@#$%&]).{8,}$/', $password)) {
    $errors[] = "Password must be at least 8 characters long, contain at least one uppercase or lowercase letter and one special character (!@#$%&).";
    }
 else {
        $stmt = $con->prepare("SELECT id FROM users WHERE email = ? OR nic = ?");
        $stmt->bind_param("ss", $email, $nic);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email or NIC already registered.";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $insert = $con->prepare("INSERT INTO users (name, email, nic, password_hash) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $name, $email, $nic, $password_hash);

            if ($insert->execute()) {
                echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
                exit;
            } else {
                $errors[] = "Database error. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: var(--bs-primary-bg-subtle);
        }
        .logo {
            max-height: 60px;
        }
    </style>
</head>
<body class="p-4">
<div class="container" style="max-width: 500px;">
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-center mb-3">
                <img src="images/logo.png" alt="Logo" class="logo me-2">
                <h2 class="mb-0">Register</h2>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">NIC</label>
                    <input type="text" name="nic" class="form-control" value="<?= htmlspecialchars($nic) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="showPassword" onclick="togglePasswords()">
                    <label class="form-check-label" for="showPassword">Show Passwords</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
                <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePasswords() {
        const pw = document.getElementById('password');
        const cpw = document.getElementById('confirm_password');
        const type = pw.type === "password" ? "text" : "password";
        pw.type = type;
        cpw.type = type;
    }
</script>
</body>
</html>
