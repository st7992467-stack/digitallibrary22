<?php
$title = 'Manage Users';
require_once __DIR__ . '/../config/config.php';
require_role('admin');

/*
|--------------------------------------------------------------------------
| Handle POST Requests
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $action = $_POST['action'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | SAVE / UPDATE USER
    |--------------------------------------------------------------------------
    */
    if ($action === 'save') {

        $id = (int)($_POST['id'] ?? 0);

        $name       = trim($_POST['name'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $role       = $_POST['role'] ?? 'student';
        $student_id = trim($_POST['student_id'] ?? '');
        $phone      = trim($_POST['phone'] ?? '');
        $address    = trim($_POST['address'] ?? '');
        $status     = $_POST['status'] ?? 'active';

        /*
        |--------------------------------------------------------------------------
        | Basic validation
        |--------------------------------------------------------------------------
        */
        if ($name === '' || $email === '') {
            flash('error', 'Name and email are required.');
            redirect('admin/users.php' . ($id ? '?edit=' . $id : ''));
        }

        /*
        |--------------------------------------------------------------------------
        | Check duplicate email
        |--------------------------------------------------------------------------
        */
        if ($id) {
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1"
            );
            $check->execute([$email, $id]);
        } else {
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ? LIMIT 1"
            );
            $check->execute([$email]);
        }

        if ($check->fetch()) {
            flash('error', 'This email address is already registered.');
            redirect('admin/users.php' . ($id ? '?edit=' . $id : ''));
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE EXISTING USER
        |--------------------------------------------------------------------------
        */
        if ($id > 0) {

            if ($password !== '') {

                // Update user WITH new password
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $st = $pdo->prepare(
                    "UPDATE users
                     SET name = ?,
                         email = ?,
                         password = ?,
                         role = ?,
                         student_id = ?,
                         phone = ?,
                         address = ?,
                         status = ?
                     WHERE id = ?"
                );

                $st->execute([
                    $name,
                    $email,
                    $password_hash,
                    $role,
                    $student_id ?: null,
                    $phone,
                    $address,
                    $status,
                    $id
                ]);

            } else {

                // Update user WITHOUT changing password
                $st = $pdo->prepare(
                    "UPDATE users
                     SET name = ?,
                         email = ?,
                         role = ?,
                         student_id = ?,
                         phone = ?,
                         address = ?,
                         status = ?
                     WHERE id = ?"
                );

                $st->execute([
                    $name,
                    $email,
                    $role,
                    $student_id ?: null,
                    $phone,
                    $address,
                    $status,
                    $id
                ]);
            }

            flash('success', 'User updated successfully.');
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE NEW USER
        |--------------------------------------------------------------------------
        */
        else {

            $password_hash = password_hash(
                $password !== '' ? $password : 'welcome123',
                PASSWORD_DEFAULT
            );

            $st = $pdo->prepare(
                "INSERT INTO users
                (name, email, password, role, student_id, phone, address, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $st->execute([
                $name,
                $email,
                $password_hash,
                $role,
                $student_id ?: null,
                $phone,
                $address,
                $status
            ]);

            flash('success', 'User created successfully.');
        }

        redirect('admin/users.php');
    }


    /*
    |--------------------------------------------------------------------------
    | DEACTIVATE USER
    |--------------------------------------------------------------------------
    */
    if ($action === 'delete') {

        $id = (int)($_POST['id'] ?? 0);

        // Prevent admin from deactivating their own account
        if ($id !== (int)auth()['id']) {

            $st = $pdo->prepare(
                "UPDATE users SET status = 'inactive' WHERE id = ?"
            );

            $st->execute([$id]);

            flash('success', 'User deactivated successfully.');
        } else {

            flash('error', 'You cannot deactivate your own account.');
        }

        redirect('admin/users.php');
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVATE USER
    |--------------------------------------------------------------------------
    */
    if ($action === 'activate') {

        $id = (int)($_POST['id'] ?? 0);

        $st = $pdo->prepare(
            "UPDATE users SET status = 'active' WHERE id = ?"
        );

        $st->execute([$id]);

        flash('success', 'User activated successfully.');

        redirect('admin/users.php');
    }
}


/*
|--------------------------------------------------------------------------
| Get User for Editing
|--------------------------------------------------------------------------
*/
$edit = null;

if (isset($_GET['edit'])) {

    $edit_id = (int)$_GET['edit'];

    $st = $pdo->prepare(
        "SELECT * FROM users WHERE id = ? LIMIT 1"
    );

    $st->execute([$edit_id]);

    $edit = $st->fetch();

    if (!$edit) {
        flash('error', 'User not found.');
        redirect('admin/users.php');
    }
}


/*
|--------------------------------------------------------------------------
| Get All Users
|--------------------------------------------------------------------------
*/
$users = $pdo->query(
    "SELECT * FROM users ORDER BY id DESC"
)->fetchAll();


include __DIR__ . '/../includes/header.php';
?>


<!-- ============================================================
     PAGE HEADER
============================================================ -->

<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h2 class="mb-1">Manage Users</h2>
        <p class="text-muted mb-0">
            Add, edit, activate or deactivate users.
        </p>
    </div>

    <button
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#userModal"
        onclick="clearUserForm()"
    >
        <i class="bi bi-person-plus"></i>
        Add User
    </button>

</div>


<!-- ============================================================
     USERS TABLE
============================================================ -->

<div class="card shadow-sm">

    <div class="card-header">
        <strong>All Users</strong>
    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Student ID</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>

            </thead>

            <tbody>

            <?php if (!$users): ?>

                <tr>
                    <td colspan="8" class="text-center py-4">
                        No users found.
                    </td>
                </tr>

            <?php endif; ?>


            <?php foreach ($users as $u): ?>

                <tr>

                    <td>
                        <?= (int)$u['id'] ?>
                    </td>

                    <td>
                        <strong>
                            <?= e($u['name']) ?>
                        </strong>
                    </td>

                    <td>
                        <?= e($u['email']) ?>
                    </td>

                    <td>

                        <?php if ($u['role'] === 'admin'): ?>

                            <span class="badge bg-danger">
                                Admin
                            </span>

                        <?php elseif ($u['role'] === 'librarian'): ?>

                            <span class="badge bg-primary">
                                Librarian
                            </span>

                        <?php else: ?>

                            <span class="badge bg-success">
                                Student
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= e($u['student_id'] ?? '') ?>
                    </td>

                    <td>
                        <?= e($u['phone'] ?? '') ?>
                    </td>

                    <td>
                        <?= badge_status($u['status']) ?>
                    </td>

                    <td>

                        <!-- EDIT -->
                        <a
                            href="?edit=<?= (int)$u['id'] ?>"
                            class="btn btn-sm btn-outline-primary"
                        >
                            <i class="bi bi-pencil"></i>
                            Edit
                        </a>


                        <?php if ((int)$u['id'] !== (int)auth()['id']): ?>

                            <?php if ($u['status'] === 'active'): ?>

                                <!-- DEACTIVATE -->
                                <form
                                    method="post"
                                    class="d-inline"
                                    onsubmit="return confirm('Deactivate this user?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= e(csrf_token()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="delete"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$u['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        <i class="bi bi-person-x"></i>
                                    </button>

                                </form>

                            <?php else: ?>

                                <!-- ACTIVATE -->
                                <form
                                    method="post"
                                    class="d-inline"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= e(csrf_token()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="activate"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$u['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-success"
                                    >
                                        <i class="bi bi-person-check"></i>
                                    </button>

                                </form>

                            <?php endif; ?>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- ============================================================
     ADD / EDIT USER MODAL
============================================================ -->

<div
    class="modal fade"
    id="userModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form method="post">

                <!-- HEADER -->

                <div class="modal-header">

                    <h5 class="modal-title">

                        <?php if ($edit): ?>

                            <i class="bi bi-pencil-square"></i>
                            Edit User

                        <?php else: ?>

                            <i class="bi bi-person-plus"></i>
                            Add User

                        <?php endif; ?>

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>


                <!-- BODY -->

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="save"
                    >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)($edit['id'] ?? 0) ?>"
                    >


                    <div class="row">

                        <!-- NAME -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                required
                                value="<?= e($edit['name'] ?? '') ?>"
                            >

                        </div>


                        <!-- EMAIL -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                required
                                value="<?= e($edit['email'] ?? '') ?>"
                            >

                        </div>


                        <!-- PASSWORD -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Password

                                <?php if ($edit): ?>

                                    <small class="text-muted">
                                        Leave blank to keep current password
                                    </small>

                                <?php else: ?>

                                    <small class="text-muted">
                                        Default: welcome123
                                    </small>

                                <?php endif; ?>

                            </label>

                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                autocomplete="new-password"
                            >

                        </div>


                        <!-- ROLE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Role
                            </label>

                            <select
                                name="role"
                                class="form-select"
                                required
                            >

                                <?php foreach (
                                    ['admin', 'librarian', 'student']
                                    as $r
                                ): ?>

                                    <option
                                        value="<?= e($r) ?>"
                                        <?= $r === ($edit['role'] ?? 'student')
                                            ? 'selected'
                                            : '' ?>
                                    >
                                        <?= ucfirst($r) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>


                        <!-- STUDENT ID -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Student ID
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="student_id"
                                value="<?= e($edit['student_id'] ?? '') ?>"
                            >

                        </div>


                        <!-- PHONE -->

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Phone
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="phone"
                                value="<?= e($edit['phone'] ?? '') ?>"
                            >

                        </div>


                        <!-- ADDRESS -->

                        <div class="col-md-8 mb-3">

                            <label class="form-label">
                                Address
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="address"
                                value="<?= e($edit['address'] ?? '') ?>"
                            >

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option
                                    value="active"
                                    <?= ($edit['status'] ?? 'active') === 'active'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    <?= ($edit['status'] ?? '') === 'inactive'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- FOOTER -->

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-save"></i>

                        <?= $edit ? 'Update User' : 'Create User' ?>

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ============================================================
     AUTOMATICALLY OPEN EDIT MODAL
============================================================ -->

<?php if ($edit): ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const modalElement =
        document.getElementById('userModal');

    const modal =
        new bootstrap.Modal(modalElement);

    modal.show();

});

</script>

<?php endif; ?>


<?php
include __DIR__ . '/../includes/footer.php';
?>