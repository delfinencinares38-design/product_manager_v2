<?php
session_start();
$title = 'Customer';
include 'functions/customers.php';

if(isset($_POST['delete'])){
  $cuscode = $_POST['cuscode'];
  if(deleteCustomer($cuscode)){
    $_SESSION['action'] = 'delete';
    $_SESSION['msg'] = 'Customer deleted successfully!';
    header('location: customers.php');
    exit;
  }
}

// Search handler
if(isset($_POST['search'])){
  $search = $_POST['txtsearch'];
  $customers = findCustomer($search);
} else {
  $customers = getAllCustomer();
}
?>
<!doctype html>
<html lang="en">
  <?php include 'components/head.php'; ?>
  <body>
  <?php include 'components/nav-bar.php'; ?>

<div class="container-fluid">
  <div class="row">
    <?php include 'components/side-bar.php'; ?>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manage Customer</h1>
      </div>

      <form method="post">
        <div class="row">
          <div class="col-6">
            <label>Search</label>
            <input type="text" class="form-control" name="txtsearch">
            <input type="submit" name="search" value="Search" class="btn btn-primary mt-2">
          </div>
        </div>
      </form>

      <a href="customer-form.php" class="btn btn-success text-white mb-3 float-right">
        <i class="fas fa-plus-square"></i> New Customer
      </a>

      <?php if(isset($_SESSION['action'])){ ?>
      <div class="alert alert-success mt-3 col-6">
        <?= $_SESSION['msg'] ?>
      </div>
      <?php unset($_SESSION['action']); } ?>

      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>#</th>
              <th>Customer Code</th>
              <th>Last Name</th>
              <th>First Name</th>
              <th>Initial</th>
              <th>Area Code</th>
              <th>Phone</th>
              <th>Balance</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $i = 0;
          foreach($customers as $c){
            $i++;
          ?>
            <tr>
              <td><?= $i ?></td>
              <td><?= $c['cus_code'] ?></td>
              <td><?= $c['cus_lname'] ?></td>
              <td><?= $c['cus_fname'] ?></td>
              <td><?= $c['cus_initial'] ?></td>
              <td><?= $c['cus_areacode'] ?></td>
              <td><?= $c['cus_phone'] ?></td>
              <td><?= $c['cus_balance'] ?></td>
              <td>
                <div class="btn-group">
                  <a href="#" class="btn btn-primary btn-sm text-white">
                    <i class="fas fa-pen"></i>
                  </a>

                  <form method="post" onsubmit="return confirm('Delete this customer?');">
                    <input type="hidden" name="cuscode" value="<?= $c['cus_code'] ?>">
                    <button class="btn btn-danger btn-sm" name="delete">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>

    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
<script src="js/dashboard.js"></script>
  </body>
</html>
