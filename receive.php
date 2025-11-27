<?php
$title = "Final - Receive Data";
include("includes/header.php");
?>

<div class="container mt-5">
    <h1 class="text-primary">Form Data Receiver</h1>
    <p>This page displays the data sent from your form for testing purposes.</p>
    
    <div class="card">
        <div class="card-header">
            Received Data
        </div>
        <div class="card-body">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (!empty($_POST)) {
                    echo "<div class='alert alert-success'>POST request received</div>";
                    echo "<pre class='bg-light p-3 border rounded'>";
                    print_r($_POST);
                    echo "</pre>";
                } else {
                    echo "<div class='alert alert-warning'>POST request received, but no data found.</div>";
                }
            } elseif ($_SERVER["REQUEST_METHOD"] == "GET") {
                if (!empty($_GET)) {
                    echo "<div class='alert alert-info'>GET request received</div>";
                    echo "<pre class='bg-light p-3 border rounded'>";
                    print_r($_GET);
                    echo "</pre>";
                } else {
                    echo "<div class='alert alert-secondary'>No data received (GET request).</div>";
                }
            }
            ?>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>
</div>

<?php include("includes/footer.php"); ?>