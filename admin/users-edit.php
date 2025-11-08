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
            Edit Users
            <a href="users.php" class="btn btn-danger float-end">Back</a>
          </h4>
        </div>
        <div class="card-body">
           <?= alertMessage(); ?>
          <form action="code.php" method="post">

          <?php
            $paramResult = checkParamId('id');
            if(!is_numeric($paramResult)){
              echo '<h5>'.$paramResult.'</h5>';
              return false;
            }

            $user = getById('users', checkParamId('id'));
            if($user['status'] == 200){

              ?>
              <input type="hidden" name="userId" value="<?= $user['data']['id']; ?>" required>
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>Name</label>
                      <input type="text" name="name" value="<?= $user['data']['name']; ?>" class="form-control" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>Username</label>
                      <input type="text" name="username"  value="<?= $user['data']['username']; ?>" class="form-control" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>Email</label>
                      <input type="email" name="email" value="<?= $user['data']['email']; ?>" class="form-control" required>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>Password</label>
                      <input type="password" name="password" value="<?= $user['data']['password']; ?>" class="form-control" required>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="mb-3">
                      <label>Fitness Goals</label>
                      <textarea name="fitness_goals" class="form-control" rows="3"><?= htmlspecialchars($user['data']['fitness_goals'] ?? ''); ?></textarea>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>Target Weight (kg)</label>
                      <input type="number" step="0.1" name="weight_goal" value="<?= htmlspecialchars($user['data']['weight_goal'] ?? ''); ?>" class="form-control">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>Target Date</label>
                      <input type="date" name="target_date" value="<?= htmlspecialchars($user['data']['target_date'] ?? ''); ?>" class="form-control">
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="mb-3">
                      <label>Select Role</label>
                      <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="admin" <?= $user['data']['role'] == 'admin' ? 'selected':''; ?>>Admin</option>
                        <option value="user" <?= $user['data']['role'] == 'user' ? 'selected':''; ?>>User</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="mb-3">
                      <label>Is Ban</label>
                      <br/>
                      <input type="checkbox" name="is_ban" <?= $user['data']['is_ban'] == true ? 'checked':''; ?> style="width:30px;height:30px;">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="mb-3 text-end">
                      <br>
                      <button type="submit" name="updateUser" class="btn btn-primary">Update</button>
                    </div>
                  </div>
                </div>
              <?php
              }else{
                echo '<h5>'.$user['message'].'</5>';
              }
            ?>  
          </form>
        </div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"?>