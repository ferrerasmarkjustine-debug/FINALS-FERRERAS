<?php
session_start();
include 'functions/visitors.php';

$user = $_SESSION['user'];

if(isset($_POST['insert'])){
    $visitorFirstName = $_POST['visitor_first_name'];
    $visitorLastName = $_POST['visitor_last_name'];
    $visitDate = $_POST['visit_date'];
    $visitTime = $_POST['visit_time'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $institution = $_POST['institution'];
    $purpose = $_POST['purpose'];

  // Basic validation
    if (empty($visitorFirstName) ||  empty($visitorLastName) || empty($visitDate) || empty($visitTime)) {
        $_SESSION['action'] = 'Error';
        $_SESSION['msg'] = 'Please fill in all required fields.';
        header("location: index.php");
        exit;
    }

    // Insert visitor
    if (addVisitor($visitorFirstName, $visitorLastName, $visitDate, $visitTime, $address, $contact, $institution, $purpose)) {
        $_SESSION['action'] = 'Add';
        $_SESSION['msg'] = 'Visitor added successfully!';
        header('location: index.php');
        exit;
    } else {
        $_SESSION['action'] = 'Error';
        $_SESSION['msg'] = 'Failed to add visitor!';
        header('location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php
    include 'components/head.php';
  ?>
<body>
<?php
  include 'components/navbar.php'
?>
<div class="row">
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
        <div class="pt-4 pb-3 mb-4 border-bottom">
            <h1 class="h3 mb-0">New Visitor</h1>
        </div>
        <div class="card shadow-sm col-md-8 p-0">
            <div class="card-body">
                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Visitor's First Name</label>
                            <input type="text" class="form-control" name="visitor_first_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Visitor's Last Name</label>
                            <input type="text" class="form-control" name="visitor_last_name" required>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date of Visit</label>
                            <input type="date" class="form-control" name="visit_date" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Time of Visit</label>
                            <input type="time" class="form-control" name="visit_time" step="1" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" class="form-control" name="contact">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">School or Office</label>
                        <input type="text" class="form-control" name="institution">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Purpose</label>
                        <input type="text" class="form-control" name="purpose">
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="reset" class="btn btn-light border">Reset</button>
                        <button type="submit" class="btn btn-primary" name="insert">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

</body>
</html>