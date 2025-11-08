<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once "../config/function.php";
?>
<?php include "includes/header.php"?>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h4>
            Coaches
            <a href="coaches-create.php" class="btn btn-primary float-end">Add Coach</a>
          </h4>
        </div>
        <div class="card-body">
          <?= alertMessage(); ?>
          <div class="mb-3">
            <a class="btn btn-outline-secondary" href="export_coaches.php">Export CSV</a>
          </div>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Created At</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                // Check if `created_at` column exists to avoid fatal errors on older schemas
                $hasCreatedAt = false;
                $colCheck = mysqli_query($conn, "SHOW COLUMNS FROM coaches LIKE 'created_at'");
                if ($colCheck && mysqli_num_rows($colCheck) > 0) {
                  $hasCreatedAt = true;
                }
                if ($hasCreatedAt) {
                  $res = mysqli_query($conn, "SELECT id, name, created_at FROM coaches ORDER BY name ASC");
                } else {
                  // older table without created_at
                  $res = mysqli_query($conn, "SELECT id, name FROM coaches ORDER BY name ASC");
                }
                if ($res && mysqli_num_rows($res) > 0) {
                  while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <tr>
                      <td><?= htmlspecialchars($row['id']); ?></td>
                      <td><?= htmlspecialchars($row['name']); ?></td>
                      <td><?= htmlspecialchars($row['created_at'] ?? ''); ?></td>
                      <td>
                        <a href="coaches-edit.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="coaches-delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure want to delete this coach?')">Delete</a>
                      </td>
                    </tr>
                    <?php
                  }
                } else {
                  ?>
                    <tr>
                      <td colspan="4">No coaches found</td>
                    </tr>
                  <?php
                }
              ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"?>
