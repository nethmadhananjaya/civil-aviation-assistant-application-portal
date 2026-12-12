<!-- success.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: var(--bs-primary-bg-subtle);
        }
        .card {
            max-width: 500px;
            margin: auto;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
        .logo {
            width: 80px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="card text-center bg-white">
        <img src="images/logo.png" alt="Logo" class="logo mx-auto">
        <div class="alert alert-success">
            <h2 class="mb-3">✅ Application Submitted Successfully!</h2>
            <p>Thank you for submitting your application.<br>We will review it shortly.</p>
        </div>
    </div>
</body>
</html>
