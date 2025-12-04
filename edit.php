<?php
session_start();
include 'functions/visitors.php';

$user = $_SESSION['user'];

if(!isset($_GET['id'])){
    header("location: index.php");
    exit;
}

$id = $_GET['id'];
$visitor = getVisitorById($id);

if(!$visitor) {
    header('location: index.php');
    exit;
}

if (isset($_POST['update'])) {
    $data = [
        "first_name" => $_POST['visitor_first_name'],
        "last_name" => $_POST['visitor_last_name'],
        "date_of_visit" => $_POST['date_of_visit'],
        "time_of_visit" => $_POST['time_of_visit'],
        "address" => $_POST['address'],
        "contact" => $_POST['contact_number'],
        "school_office" => $_POST['school_or_office'],
        "purpose" => $_POST['purpose']
    ];

    if (updateVisitor($id, $data)) {
        $_SESSION['msg'] = "Visitor updated successfully!";
        $_SESSION['action'] = "update";
        header("location:index.php");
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
  include 'components/navbar.php';
?>

<div class="row">
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">

        <!-- Page Header -->
        <div class="pt-4 pb-3 mb-4 border-bottom">
            <h1 class="h3 mb-0">Edit Visitor</h1>
        </div>

        <!-- Form Card -->
        <div class="card shadow-sm col-md-8 p-0">
            <div class="card-body">

                <form method="post">

                    <!-- Visitor Name -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Visitor First Name</label>
                            <input type="text" class="form-control" name="visitor_first_name" 
                                    value="<?= $visitor['first_name'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Visitor Last Name</label>
                            <input type="text" class="form-control" name="visitor_last_name" 
                                    value="<?= $visitor['last_name'] ?>">
                        </div>
                    </div>

                    <!-- Date & Time -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date of Visit</label>
                            <input type="date" class="form-control" 
                                   name="date_of_visit" 
                                   value="<?= $visitor['date_of_visit'] ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Time of Visit</label>
                            <input type="time" class="form-control" name="time_of_visit" step="1" 
                                   value="<?= $visitor['time_of_visit'] ?>">
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-3 mt-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address" 
                               value="<?= $visitor['address'] ?>">
                    </div>

                    <!-- Contact Number -->
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" class="form-control" name="contact_number" 
                               value="<?= $visitor['contact'] ?>">
                    </div>

                    <!-- School or Office -->
                    <div class="mb-3">
                        <label class="form-label">School or Office</label>
                        <input type="text" class="form-control" name="school_or_office" 
                               value="<?= $visitor['school_office'] ?>">
                    </div>

                    <!-- Purpose -->
                    <div class="mb-3">
                        <label class="form-label">Purpose</label>
                        <input type="text" class="form-control" name="purpose" 
                               value="<?= $visitor['purpose'] ?>">
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" name="update">Update Visitor</button>
                    </div>

                </form>

            </div>
        </div>
    </main>
</div>


</body>
</html>