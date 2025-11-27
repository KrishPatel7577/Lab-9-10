<?php 
$title = "Final - Sign Up Form"; 
include("includes/header.php"); 
?>

<div class="container mt-4 mb-5" style="max-width: 800px;">
    <form action="signup.php" method="POST">
        <!-- First Name & Last Name -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" name="firstname" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" name="lastname" required>
            </div>
        </div>

        <!-- User Name & Email -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">User Name</label>
                <input type="text" class="form-control" name="username" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>
        </div>

        <!-- Password & Confirm Password -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                <div id="passwordMessage" class="form-text"></div>
            </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" class="form-control" name="address" required>
        </div>

        <!-- City, Province, Postal Code -->
        <div class="row mb-4">
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" class="form-control" name="city" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Province</label>
                <select class="form-select" name="province">
                    <option selected>Choose...</option>
                    <option value="ON">Ontario</option>
                    <option value="BC">British Columbia</option>
                    <option value="QC">Quebec</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Postal Code</label>
                <input type="text" class="form-control" name="postalcode" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="background-color: #6f42c1; border-color: #6f42c1;">Submit</button>
    </form>
</div>

<?php include("includes/footer.php"); ?>