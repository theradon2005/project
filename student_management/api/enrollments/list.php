<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

/* ------------------ ค้นหา ------------------ */
$search = $_GET['search'] ?? '';

$sql = "
    SELECT 
        enrollments.id,
        students.student_code,
        students.first_name,
        students.last_name,
        courses.course_name,
        enrollments.grade,
        enrollments.enroll_date,
        enrollments.status
    FROM enrollments
    JOIN students ON enrollments.student_id = students.id
    JOIN courses ON enrollments.course_id = courses.id
    WHERE students.first_name LIKE ?
       OR students.last_name LIKE ?
       OR courses.course_name LIKE ?
    ORDER BY enrollments.id DESC
";

$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">จัดการการลงทะเบียนเรียน</h3>

    <?php if ($_SESSION['role'] !== 'user'): ?>
        <a href="add.php" class="btn btn-primary">
            + เพิ่มการลงทะเบียน
        </a>
    <?php endif; ?>
</div>

<a href="../../dashboard.php" class="btn btn-secondary mb-3">
    ⬅ กลับหน้าแดชบอร์ด
</a>

<!-- 🔍 Search -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search"
               value="<?= htmlspecialchars($search) ?>"
               class="form-control"
               placeholder="ค้นหาชื่อนักศึกษา / รายวิชา">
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
    <th>รหัสนักศึกษา</th>
    <th>ชื่อ-นามสกุล</th>
    <th>รายวิชา</th>
    <th>เกรด</th>
    <th>วันที่ลงทะเบียน</th>
    <th>สถานะ</th>
    <?php if ($_SESSION['role'] !== 'user'): ?>
        <th width="18%">จัดการ</th>
    <?php endif; ?>
</tr>
</thead>

<tbody>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['student_code']) ?></td>
            <td>
                <?= htmlspecialchars(
                    $row['first_name'] . " " . $row['last_name']
                ) ?>
            </td>
            <td><?= htmlspecialchars($row['course_name']) ?></td>
            <td><?= htmlspecialchars($row['grade']) ?></td>
            <td><?= htmlspecialchars($row['enroll_date']) ?></td>
            <td>
                <?php
                $status = $row['status'];
                if ($status == 'enrolled') {
                    echo "<span class='badge bg-primary'>ลงทะเบียนแล้ว</span>";
                } elseif ($status == 'completed') {
                    echo "<span class='badge bg-success'>เสร็จสิ้น</span>";
                } else {
                    echo "<span class='badge bg-danger'>ถอนรายวิชา</span>";
                }
                ?>
            </td>

            <?php if ($_SESSION['role'] !== 'user'): ?>
            <td>
                <a href="edit.php?id=<?= htmlspecialchars($row['id']) ?>"
                   class="btn btn-sm btn-warning">
                   แก้ไข
                </a>

                <form action="delete.php" method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('ต้องการลบข้อมูลหรือไม่?');">
                    <input type="hidden" name="id"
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
        <td colspan="<?= ($_SESSION['role'] !== 'user') ? 8 : 7 ?>"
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