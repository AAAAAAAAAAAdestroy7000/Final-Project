<?php
// index.php - initial homepage
?>

<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- TOP BAR -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12 text-end p-3">
            <a href="login.php" class="btn btn-primary">Login</a>
            <a href="register.php" class="btn btn-secondary">Sign Up</a>
        </div>
    </div>
</div>

<!-- SEARCH BAR -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-6">
            <form method="GET">
                <input type="text" class="form-control" placeholder="Search...">
            </form>
        </div>
    </div>
</div>

</body>
</html>
