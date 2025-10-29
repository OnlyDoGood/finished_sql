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
            Users Lists
            <a href="users-create.php" class="btn btn-primary float-end">Add Users</a>
          </h4>
        </div>
        <div class="card-body">
        <?= alertMessage(); ?>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Username</th>
                <th>role</th>
                <th>Is Ban</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $users = getAll('users');
                if(mysqli_num_rows($users) > 0){
                  foreach ($users as $userItem) {
                    ?>
                    <tr>
                      <td><?= $userItem['id']; ?></td>
                      <td><?= $userItem['name']; ?></td>
                      <td><?= $userItem['email']; ?></td>
                      <td><?= $userItem['username']; ?></td>
                      <td><?= $userItem['role']; ?></td>
                      <td><?= $userItem['is_ban'] ? 'Banned' : 'Active' ; ?></td>
                      <td>
                        <a href="users-edit.php?id=<?= $userItem['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="users-delete.php?id=<?= $userItem['id']; ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure want to delete this data?')"
                        >Delete</a>
                      </td>
                    </tr>
                    <?php
                  }
                }else{
                  ?>
                    <tr>
                      <td colspan="7">No record found</td>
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