<?php
include 'connect.php';

$query = "SELECT * FROM tbl_user";
$result = mysqli_query($con, $query);

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

include 'admin_header.php';
?>

<style>
    /* Table header and general styles */
    .table thead th {
        text-align: center;
        background-color: #166534; /* Dark green */
        color: #fff;
        border-radius: 8px 8px 0 0;
    }

    .table tbody td {
        vertical-align: middle;
    }

    .table-hover tbody tr {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .table-hover tbody tr:hover {
        background-color: #dcfce7; /* Light green on hover */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Profile image styling */
    .profile-img {
        border-radius: 50%;
        border: 1px solid #bbf7d0;
        object-fit: cover;
        width: 70px;
        height: 70px;
    }

    /* Buttons */
    .btn-sm {
        padding: 6px 12px;
        font-weight: 500;
    }

    .btn-danger {
        background-color: #ef4444; /* Red */
        border: none;
        color: #fff;
    }

    .btn-danger:hover {
        background-color: #b91c1c;
    }

    .btn:focus,
    .btn:active,
    .btn:focus:active {
        box-shadow: none !important;
        outline: none !important;
    }

    .btn-danger:focus,
    .btn-danger:active {
        background-color: #ef4444 !important;
    }

    /* Page header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .page-header h3 {
        font-weight: 700;
        font-size: 1.9rem;
        color: #166534;
    }

    /* Table container shadow */
    .table-responsive {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
    }
</style>

<div class="container mt-4" style="max-width: 1200px;">
    <div class="page-header">
        <h3 class="fw-bold">Manage Users</h3>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="70">#</th>
                    <th width="120">Profile</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Password</th>
                    <th width="130">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) > 0) {
                    $i = 1;
                    foreach ($users as $u) { ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td class="text-center">
                                <img src="<?= htmlspecialchars($u['profile']) ?>" alt="Profile" class="profile-img">
                            </td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['email_id']) ?></td>
                            <td><?= htmlspecialchars($u['mobile_no']) ?></td>
                            <td><?= htmlspecialchars($u['password']) ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="delete_User.php?id=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this user?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No users found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
