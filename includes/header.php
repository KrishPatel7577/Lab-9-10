<?php
// Start session if not already started to avoid errors
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($title) ? $title : 'Algoma University'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" href="images/favicon-32x32-1.webp" type="image/webp">
  </head>
  <body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
      <div class="container-fluid">
        <!-- Brand Link -> Points to the iframe page (algomau.php) -->
        <a class="navbar-brand" href="algomau.php">Algoma University</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.php">Home</a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link text-info" href="labsolutions.php">Lab Solutions</a>
            </li>
          </ul>
          
          <div class="d-flex gap-2">
             <!-- All 3 buttons are visible here -->
             <a href="signupform.php" class="btn btn-info">Sign Up</a>
             <a href="loginform.php" class="btn btn-info">Login</a>
             <a href="logout.php" class="btn btn-info">Logout</a>
          </div>
        </div>
      </div>
    </nav>