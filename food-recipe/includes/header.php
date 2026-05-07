<?php require_once __DIR__ . '/../config/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delicious - Modern Recipe System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <script>
        // Function to handle image loading errors
        function imgError(image) {
            // Set a default fallback image using an external service
            image.onerror = "";
            image.src = "https://via.placeholder.com/300x200/f0f0f0/666666?text=Image+Not+Available";
            return true;
        }
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-utensils me-2"></i>
                <span>Delicious</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="areas.php">Cuisines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ingredients.php">Ingredients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="random.php">Random Recipe</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="share_recipe.php"><i class="fas fa-plus-circle me-1"></i>Upload Recipe</a>
                    </li>
                </ul>
                <form class="d-flex me-3 mb-2 mb-lg-0" action="search.php" method="GET">
                    <input class="form-control me-2" type="search" name="keyword" placeholder="Search for recipes..." required>
                    <button class="btn btn-light" type="submit">Search</button>
                </form>
                <div class="d-flex align-items-center">
                    <?php if (isLoggedIn()): ?>
                        <span class="text-light me-3 mb-0">Welcome, <strong><?php echo htmlspecialchars(getCurrentUsername()); ?></strong>!</span>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                        <a href="register.php" class="btn btn-light btn-sm">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="main-content">
        <!-- Content will be inserted here -->
    </main>
</body>
</html> 