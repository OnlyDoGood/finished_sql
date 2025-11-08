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
            Bookings
            <a href="bookings.php" class="btn btn-primary float-end">Refresh</a>
          </h4>
        </div>
        <div class="card-body">
        <?= alertMessage(); ?>

          <?php
            // Filters and pagination params
            $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
            $per_page = isset($_GET['per_page']) ? max(5, min(100, (int) $_GET['per_page'])) : 20;
            $offset = ($page - 1) * $per_page;

            $filters = [];
            $where = [];

            // load coaches for filter dropdown
            $coaches_list = [];
            $rc = mysqli_query($conn, "SELECT id, name FROM coaches ORDER BY name ASC");
            if ($rc) {
              while ($c = mysqli_fetch_assoc($rc)) { $coaches_list[] = $c; }
              mysqli_free_result($rc);
            }

            if (!empty($_GET['coach_id'])) {
              $coach_id = validate($_GET['coach_id']);
              $where[] = "b.coach_id='" . $coach_id . "'";
              $filters['coach_id'] = $coach_id;
            }
            if (!empty($_GET['date'])) {
              $date = validate($_GET['date']);
              $where[] = "b.date='" . $date . "'";
              $filters['date'] = $date;
            }
            if (!empty($_GET['q'])) {
              $q = validate($_GET['q']);
              // search in user name or email
              $where[] = "(u.name LIKE '%" . $q . "%' OR u.email LIKE '%" . $q . "%')";
              $filters['q'] = $q;
            }

            $where_sql = '';
            if (!empty($where)) $where_sql = 'WHERE ' . implode(' AND ', $where);

            // count total
            $countSql = "SELECT COUNT(*) AS cnt FROM bookings b LEFT JOIN users u ON u.id = b.user_id LEFT JOIN coaches c ON c.id = b.coach_id " . $where_sql;
            $cntRes = mysqli_query($conn, $countSql);
            $total = 0;
            if ($cntRes) {
              $r = mysqli_fetch_assoc($cntRes);
              $total = (int) ($r['cnt'] ?? 0);
              mysqli_free_result($cntRes);
            }

            // Sorting: map allowed sort fields to columns to avoid injection
            $allowed_sorts = [
              'date' => 'b.date',
              'time' => 'b.time',
              'user' => 'u.name',
              'coach' => 'c.name',
              'created' => 'b.created_at'
            ];
            $sort = isset($_GET['sort']) ? validate($_GET['sort']) : '';
            $dir = isset($_GET['dir']) && strtolower($_GET['dir']) === 'asc' ? 'ASC' : 'DESC';
            $order_by = "b.date DESC, b.time DESC"; // default
            if (!empty($sort) && isset($allowed_sorts[$sort])) {
              $order_by = $allowed_sorts[$sort] . ' ' . $dir;
            }

            // main query with limit
            $query = "SELECT b.id, b.user_id, b.coach_id, b.coach_name, b.date, b.time, b.created_at, u.name AS user_name, u.email AS user_email, c.name AS coach_db_name FROM bookings b LEFT JOIN users u ON u.id = b.user_id LEFT JOIN coaches c ON c.id = b.coach_id " . $where_sql . " ORDER BY " . $order_by . " LIMIT " . (int)$offset . "," . (int)$per_page;
            $res = mysqli_query($conn, $query);
          ?>

          <form method="get" class="row g-2 mb-3" style="align-items:end">
            <div class="col-auto">
              <label class="small">Coach</label>
              <select name="coach_id" class="form-control">
                <option value="">All coaches</option>
                <?php foreach ($coaches_list as $c): ?>
                  <option value="<?= htmlspecialchars($c['id']); ?>" <?= (isset($filters['coach_id']) && $filters['coach_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-auto">
              <label class="small">Date</label>
              <input type="date" name="date" value="<?= htmlspecialchars($filters['date'] ?? '') ?>" class="form-control">
            </div>
            <div class="col-auto">
              <label class="small">User (name or email)</label>
              <input type="text" name="q" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" class="form-control" placeholder="Search user">
            </div>
            <div class="col-auto">
              <label class="small">Per page</label>
              <select name="per_page" class="form-control">
                <?php foreach ([10,20,50,100] as $pp): ?>
                  <option value="<?= $pp ?>" <?= $per_page == $pp ? 'selected' : '' ?>><?= $pp ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-auto">
              <button class="btn btn-primary">Filter</button>
              <a href="bookings.php" class="btn btn-secondary">Reset</a>
            </div>
            <div class="col-auto">
              <label class="small">&nbsp;</label>
              <div>
                <a class="btn btn-outline-secondary" href="export_bookings.php?<?= htmlspecialchars(http_build_query($_GET)); ?>">Export CSV</a>
              </div>
            </div>
          </form>

          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Id</th>
                <?php
                  // Helper to build sort links while preserving other filters
                  $base_q = $_GET;
                  unset($base_q['page']);
                  $base_q_str = http_build_query($base_q);
                  function sort_link($label, $field, $base_q, $current_sort, $current_dir) {
                    $new_dir = 'asc';
                    if ($current_sort === $field && strtolower($current_dir) === 'asc') $new_dir = 'desc';
                    $q = $base_q;
                    $q['sort'] = $field;
                    $q['dir'] = $new_dir;
                    $q['page'] = 1; // reset to first page when sorting
                    $qs = http_build_query($q);
                    $arrow = '';
                    if ($current_sort === $field) {
                      $arrow = strtolower($current_dir) === 'asc' ? ' ▲' : ' ▼';
                    }
                    return '<a href="?' . $qs . '">' . htmlspecialchars($label) . $arrow . '</a>';
                  }
                ?>
                <th><?= sort_link('User', 'user', $base_q, $sort, $dir); ?></th>
                <th><?= sort_link('Coach', 'coach', $base_q, $sort, $dir); ?></th>
                <th><?= sort_link('Date', 'date', $base_q, $sort, $dir); ?></th>
                <th><?= sort_link('Time', 'time', $base_q, $sort, $dir); ?></th>
                <th><?= sort_link('Created', 'created', $base_q, $sort, $dir); ?></th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                if ($res && mysqli_num_rows($res) > 0) {
                  while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <tr>
                      <td><?= htmlspecialchars($row['id']); ?></td>
                      <td><?= htmlspecialchars(($row['user_name'] ?: $row['user_email'] ?: 'User #' . $row['user_id'])); ?></td>
                      <td><?= htmlspecialchars(($row['coach_db_name'] ?: $row['coach_name'])); ?></td>
                      <td><?= htmlspecialchars($row['date']); ?></td>
                      <td><?= htmlspecialchars($row['time']); ?></td>
                      <td><?= htmlspecialchars($row['created_at']); ?></td>
                      <td>
                        <a href="bookings-delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
                      </td>
                    </tr>
                    <?php
                  }
                } else {
                  ?>
                    <tr>
                      <td colspan="7">No bookings found</td>
                    </tr>
                  <?php
                }
              ?>

            </tbody>
          </table>

          <?php
            // Pagination UI
            $total_pages = (int) ceil($total / $per_page);
            $base_q = $_GET;
            unset($base_q['page']);
            $base_q_str = http_build_query($base_q);
          ?>
          <nav aria-label="Bookings pagination">
            <ul class="pagination">
              <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?<?= $base_q_str ?>&page=<?= $page-1 ?>">&laquo; Prev</a></li>
              <?php else: ?>
                <li class="page-item disabled"><span class="page-link">&laquo; Prev</span></li>
              <?php endif; ?>

              <li class="page-item disabled"><span class="page-link">Page <?= $page ?> of <?= $total_pages ?: 1 ?></span></li>

              <?php if ($page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="?<?= $base_q_str ?>&page=<?= $page+1 ?>">Next &raquo;</a></li>
              <?php else: ?>
                <li class="page-item disabled"><span class="page-link">Next &raquo;</span></li>
              <?php endif; ?>
            </ul>
          </nav>

        </div>
      </div>
    </div>
  </div>

<?php include "includes/footer.php"?>
