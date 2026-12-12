<?php
include('connection.php');
$search = $_GET['search'] ?? '';
$search = trim($search);

if ($search !== '') {
    $stmt = $con->prepare("SELECT id, full_name, email, nic, submitted_at FROM applications 
                           WHERE full_name LIKE ? OR email LIKE ? OR nic LIKE ? OR submitted_at LIKE ? 
                           ORDER BY submitted_at DESC");
    $param = "%$search%";
    $stmt->bind_param("ssss", $param, $param, $param, $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $con->query("SELECT id, full_name, email, nic, submitted_at FROM applications ORDER BY submitted_at DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: var(--bs-primary-bg-subtle);
        }
        .logo {
            max-height: 80px;
            display: block;
            margin: 20px auto;
        }
    </style>
</head>

<body class="p-4">
        <div class="card">
            <div class="card-body">
                <img src="images/logo.png" alt="Logo" class="logo">
                <h2 class="mb-4 text-center">Submitted Applications</h2>

                <form method="GET" class="row mb-3 g-2 align-items-center justify-content-center">
                    <div class="col-md-4">
                        <input type="search" name="search" class="form-control" placeholder="Search by Name, NIC, E-mail or Submitted Date" value="<?= htmlspecialchars($search ?? '') ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                    <div class="col-auto">
                        <a href="export.php" class="btn btn-success">Download Excel</a>
                    </div>
                </form>

                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>NIC</th>
                            <th>Submitted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['nic']) ?></td>
                                    <td><?= $row['submitted_at'] ?></td>
                                    <td><a href="view_application.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">View</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">No applications found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('input[name="search"]');
        const form = searchInput.closest('form');

        searchInput.addEventListener('input', () => {
            if (searchInput.value.trim() === '') {
                form.submit();
            }
        });
    </script>
    
</body>
</html>
