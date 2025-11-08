<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once "../config/function.php";

$id = isset($_GET['id']) ? validate($_GET['id']) : null;
if (!$id) redirect('coaches.php', 'No id provided');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = validate($_POST['name'] ?? '');
  if (empty($name)) {
    redirect('coaches-edit.php?id=' . $id, 'Name is required');
  }
  $stmt = mysqli_prepare($conn, "UPDATE coaches SET name = ? WHERE id = ? LIMIT 1");
  if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'si', $name, $id);
    if (mysqli_stmt_execute($stmt)) {
      redirect('coaches.php', 'Coach updated successfully');
    }
  }
  redirect('coaches-edit.php?id=' . $id, 'Failed to update coach');
}

$res = mysqli_query($conn, "SELECT id, name FROM coaches WHERE id='" . $id . "' LIMIT 1");
if (!$res || mysqli_num_rows($res) !== 1) redirect('coaches.php', 'Coach not found');
$coach = mysqli_fetch_assoc($res);
?>
<?php include "includes/header.php"?>

  <div class="row">
    <div class="col-md-8 offset-md-2">
      <div class="card">
        <div class="card-header">
          <h4>Edit Coach</h4>
        </div>
        <div class="card-body">
          <?= alertMessage(); ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($coach['name']); ?>">
            </div>
            <button class="btn btn-primary">Save</button>
            <a href="coaches.php" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"?>
