<?php 
$title = "Final - Login page"; 
include("includes/header.php"); 
?>

<div class="container mt-5" style="max-width: 600px;">
    <form action="login.php" method="POST">
        <div class="mb-3 row">
            <label for="email" class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="password" class="col-sm-3 col-form-label">Password</label>
            <div class="col-sm-9">
                 <input type="password" class="form-control" id="password" name="password" required>
            </div>
        </div>
        <div class="mb-3 row">
            <div class="col-sm-3"></div>
            <div class="col-sm-9">
                <button type="submit" class="btn btn-primary" style="background-color: #6f42c1; border-color: #6f42c1;">Login</button>
            </div>
        </div>
    </form>
</div>

<?php include("includes/footer.php"); ?>