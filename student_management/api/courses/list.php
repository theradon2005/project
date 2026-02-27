<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

/* ---------- Search ---------- */
$search = $_GET['search'] ?? '';

$sql = "
    SELECT id, course_code, course_name, credit, status
    FROM courses
    WHERE course_code LIKE ?
       OR course_name LIKE ?
    ORDER BY id DESC
";

$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">จัดการรายวิชา</h3>

    <?php if ($_SESSION['role'] !== 'user'): ?>
        <a href="add.php" class="btn btn-primary">
            + เพิ่มรายวิชา
        </a>
    <?php endif; ?>
</div>

<a href="../../dashboard.php" class="btn btn-secondary mb-3">
    ⬅ กลับหน้าแดชบอร์ด
</a>

<!-- 🔍 Search -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="search"
               value="<?= htmlspecialchars($search) ?>"
               class="form-control"
               placeholder="ค้นหารหัสวิชา / ชื่อวิชา">
        <button class="btn btn-outline-primary">ค้นหา</button>
    </div>
</form>

<div class="card">
<div class="card-body">
<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-light">
<tr>
    <th>ID</th>
    <th>รหัสวิชา</th>
    <th>ชื่อวิชา</th>
    <th>หน่วยกิต</th>
    <th>สถานะ</th>

    <?php if ($_SESSION['role'] !== 'user'): ?>
        <th width="20%">จัดการ</th>
    <?php endif; ?>
</tr>
</thead>

<tbody>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['course_code']) ?></td>
            <td><?= htmlspecialchars($row['course_name']) ?></td>
            <td><?= htmlspecialchars($row['credit']) ?></td>

            <td>
                <?php if ($row['status'] === 'open'): ?>
                    <span class="badge bg-success">เปิด</span>
                <?php else: ?>
                    <span class="badge bg-danger">ปิด</span>
                <?php endif; ?>
            </td>

            <?php if ($_SESSION['role'] !== 'user'): ?>
            <td>
                <a href="edit.php?id=<?= htmlspecialchars($row['id']) ?>"
                   class="btn btn-sm btn-warning">
                   แก้ไข
                </a>

                <!-- ✅ DELETE แบบ POST -->
                <form action="delete.php"
                      method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('ต้องการลบรายวิชานี้หรือไม่?');">

                    <input type="hidden"
                           name="id"
                           value="<?= htmlspecialchars($row['id']) ?>">

                    <button type="submit"
                            class="btn btn-sm btn-danger">
                        ลบ
                    </button>
                </form>
            </td>
            <?php endif; ?>

        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="<?= ($_SESSION['role'] !== 'user') ? 6 : 5 ?>"
            class="text-center">
            ไม่พบข้อมูล
        </td>
    </tr>
<?php endif; ?>

</tbody>
</table>

</div>
</div>
</div>

<?php include("../../includes/footer.php"); ?>