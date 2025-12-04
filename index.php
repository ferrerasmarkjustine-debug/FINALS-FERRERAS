<?php
session_start();
include 'functions/visitors.php';

$time = date('Y-m-d');
if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
}else{
    header('location:login.php');
}

if(isset($_POST['delete'])){
  $v_id = $_POST['v_id'];
  if(deleteVisitor($v_id)){
    $_SESSION['action']='delete';
    $_SESSION['msg']='Visitor deleted successfully!';
    header('location:index.php'); //refresh to preven re-submit
    exit;
  }
}

if(isset($_POST['search'])){
  $from = $_POST['from'] ?: null;
  $to = $_POST['to'] ?: null;
  $search = $_POST['txtsearch'] ?: null;

  $visitors = findVisitor($search, $to, $from);
}else{
  $visitors = getAllVisitors();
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

    <div class="container my-5">
      <div class="row g-4 justify-content-center">
        
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Total</h5>
                    <h1 class="display-5"><?= countAllVisitors() ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Exam</h5>
                    <h1 class="display-5"><?= countExamVisitors() ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Others</h5>
                    <h1 class="display-5"><?= countOtherVisitors() ?></h1>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Filter Form -->
<div class="container my-4">
    <form class="row g-3 align-items-end" method="post">

        <div class="col-md-3">
            <label class="form-label">From:</label>
            <input type="date" class="form-control" name="from">
        </div>

        <div class="col-md-3">
            <label class="form-label">To:</label>
            <input type="date" class="form-control" name="to">
        </div>

        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="search" class="form-control" name="txtsearch" placeholder="Search...">
        </div>

        <div class="col-md-2 d-grid">
            <button class="btn btn-primary" type="submit" name="search">
                Filter
            </button>
        </div>

    </form>
</div>

<!-- Alerts -->
<div class="container mt-3">
    <?php if (isset($_SESSION['action'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['msg'] ?>
        </div>
    <?php unset($_SESSION['action']); endif; ?>
</div>

<!-- Add Button -->
<div class="container mb-3 text-end">
    <a href="add.php" class="btn btn-success">
        <i class="fas fa-plus-square"></i> New Visitor
    </a>
</div>

<!-- Table -->
  <div class="container">
      <div class="table-responsive shadow-sm">
          <table class="table table-striped table-hover align-middle">

              <thead class="table-dark">
                  <tr>
                      <th>#</th>
                      <th>Date of Visit</th>
                      <th>Name</th>
                      <th>Time of Visit</th>
                      <th>Address</th>
                      <th>Contact Number</th>
                      <th>School/Office</th>
                      <th>Purpose</th>
                      <th class="text-center">Actions</th>
                  </tr>
              </thead>

              <tbody>
                  <?php foreach ($visitors as $visitor): ?>
                  <tr>
                      <td><?= $visitor['id'] ?></td>
                      <td><?= (new DateTime($visitor['date_of_visit']))->format("d M Y") ?></td>
                      <td><?= $visitor['first_name'] ?> <?= $visitor['last_name'] ?></td>
                      <td><?= $visitor['time_of_visit'] ?></td>
                      <td><?= $visitor['address'] ?></td>
                      <td><?= $visitor['contact'] ?></td>
                      <td><?= $visitor['school_office'] ?></td>
                      <td><?= $visitor['purpose'] ?></td>

                      <td class="text-center">
                          <div class="btn-group">

                              <a href="edit.php?id=<?= $visitor['id'] ?>" 
                                class="btn btn-sm btn-outline-primary">
                                Edit
                              </a>

                              <form method="post" 
                                    onsubmit="return confirm('Are you sure you want to delete this visitor?');">
                                  <input type="hidden" name="v_id" value="<?= $visitor['id'] ?>">
                                  <button class="btn btn-sm btn-outline-danger">
                                      Delete
                                  </button>
                              </form>

                          </div>
                      </td>

                  </tr>
                  <?php endforeach; ?>
              </tbody>

          </table>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>