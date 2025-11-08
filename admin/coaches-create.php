<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once "../config/function.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = validate($_POST['name'] ?? '');
  if (empty($name)) {
    redirect('coaches-create.php', 'Name is required');
  }
  $stmt = mysqli_prepare($conn, "INSERT INTO coaches (name) VALUES (?)");
  if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $name);
    if (mysqli_stmt_execute($stmt)) {
      redirect('coaches.php', 'Coach added successfully');
    }
  }
  redirect('coaches-create.php', 'Failed to add coach');
}
?>
<?php include "includes/header.php"?>

  <div class="row">
    <div class="col-md-8 offset-md-2">
      <div class="card">
        <div class="card-header">
          <h4>Add Coach</h4>
        </div>
        <div class="card-body">
          <?= alertMessage(); ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="coaches.php" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"?>
