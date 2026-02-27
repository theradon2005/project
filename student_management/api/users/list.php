<?php
include("../../auth/check_auth.php");
include("../../config/db.php");
include("../../includes/header.php");

// อนุญาตเฉพาะ admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../dashboard.php");
    exit();
}

// ดึงข้อมูลผู้ใช้
$stmt = $conn->prepare("SELECT id, username, role FROM users ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">จัดการผู้ใช้งาน</h3>
    <a href="add.php" class="btn btn-primary">+ เพิ่มผู้ใช้</a>
</div>

<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="10%">ID</th>
                        <th>ชื่อผู้ใช้</th>
                        <th width="15%">บทบาท</th>
                        <th width="20%">การจัดการ</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td>
                               <?php if ($row['role'] === 'admin'): ?>
                                <span class="badge bg-dark">Admin</span>

                                <?php elseif ($row['role'] === 'staff'): ?>
                                <span class="badge bg-info text-dark">Staff</span>

                                <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                                <?php endif; ?>
                                
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-warning">แก้ไข</a>

                                <form action="delete.php" method="POST" 
                                    style="display:inline;"
                                    onsubmit="return confirm('ยืนยันการลบผู้ใช้งานนี้?');">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                    ลบ
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">ไม่พบข้อมูลผู้ใช้งาน</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<a href="../../dashboard.php" class="btn btn-secondary mt-3">⬅ กลับแดชบอร์ด</a>

<?php include("../../includes/footer.php"); ?>