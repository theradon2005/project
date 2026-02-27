<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

$search = $_GET['search'] ?? '';
$search_param = "%" . $search . "%";

// Prepared Statement
$stmt = $conn->prepare("
    SELECT id, student_code, first_name, last_name, faculty, year_level
    FROM students
    WHERE first_name LIKE ? OR last_name LIKE ?
    ORDER BY id DESC
");
$stmt->bind_param("ss", $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">จัดการนักศึกษา</h3>
    <?php if ($_SESSION['role'] !== 'user'): ?>
        <a href="add.php" class="btn btn-primary">+ เพิ่มนักศึกษา</a>
    <?php endif; ?>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search"
               class="form-control"
               placeholder="ค้นหาชื่อ"
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-outline-secondary">ค้นหา</button>
    </div>
</form>

<a href="../../dashboard.php" class="btn btn-secondary mb-3">
    ⬅ กลับหน้าแดชบอร์ด
</a>

<div class="card">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>ID</th>
    <th>รหัสนักศึกษา</th>
    <th>ชื่อ-นามสกุล</th>
    <th>คณะ</th>
    <th>ชั้นปี</th>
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
            <td><?= htmlspecialchars($row['student_code']) ?></td>
            <td><?= htmlspecialchars($row['first_name'] . " " . $row['last_name']) ?></td>
            <td><?= htmlspecialchars($row['faculty']) ?></td>
            <td><?= htmlspecialchars($row['year_level']) ?></td>

            <?php if ($_SESSION['role'] !== 'user'): ?>
            <td>
                <a href="edit.php?id=<?= htmlspecialchars($row['id']) ?>"
                   class="btn btn-sm btn-warning">แก้ไข</a>

                <form action="delete.php" method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('ต้องการลบข้อมูลหรือไม่?');">
                    <input type="hidden" name="id"
                           value="<?= htmlspecialchars($row['id']) ?>">
                    <button type="submit" class="btn btn-sm btn-danger">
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