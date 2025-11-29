<?php
session_start();
$title = 'Customers';
include 'functions/customers.php';

if (isset($_POST['insert'])) {
  $ccode     = $_POST['cus_code'];
  $name      = $_POST['cus_name'];
  $areacode  = $_POST['cus_areacode'];
  $phone     = $_POST['cus_phone'];
  $balance   = $_POST['cus_balance'];

  if (addCustomer($ccode, $name, '', '', $areacode, $phone, $balance)) {
    $_SESSION['action'] = 'Add';
    $_SESSION['msg'] = 'Customer added successfully!';
    header('location: customers.php');
    exit();
  }
}

?>
<!doctype html>
<html lang="en">
  <?php include 'components/head.php'; ?>
  <body>
    <?php include 'components/nav-bar.php'; ?>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <?php include 'components/side-bar.php'; ?>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap 
                  align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">New Customer</h1>
      </div>

      <div class="col-md-6">
        <form method="post">

          <!-- Customer Code -->
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Customer Code</label>
              <input type="text" class="form-control" name="cus_code" required>
            </div>
          </div>

          <!-- Name -->
          <div class="form-group">
            <label>Customer Name</label>
            <input type="text" class="form-control" name="cus_name" required>
          </div>

          <!-- Areacode + Phone -->
          <div class="form-row">
            <div class="form-group col-md-3">
              <label>Area Code</label>
              <input type="text" class="form-control" name="cus_areacode" required>
            </div>

            <div class="form-group col-md-4">
              <label>Phone Number</label>
              <input type="text" class="form-control" name="cus_phone" required>
            </div>
          </div>

          <!-- Balance -->
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Balance</label>
              <input type="text" class="form-control" name="cus_balance" required>
            </div>
          </div>

          <!-- Buttons -->
          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" name="insert" class="btn btn-primary">Save</button>

        </form>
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
