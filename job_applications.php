<?php
/*
 * Job Applications Page - FIXED & CLICKABLE
 * No frozen UI, no undefined keys, no spinner issues
 */

session_start();  // Must be first line

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/protect.inc.php';
include 'includes/db_con.php';
include 'layout/header.php';
?>

<body>
    <?php
    // Success / error alerts
    if (isset($_GET['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x" style="z-index: 1050;" role="alert">
            ' . htmlspecialchars($_GET['success']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }

    if (isset($_GET['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x" style="z-index: 1050;" role="alert">
            ' . htmlspecialchars($_GET['error']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    ?>

    <div class="container-xxl position-relative bg-white d-flex p-0">

        <!-- Spinner – hidden by default -->
        <div id="spinner" class="bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center" style="display: none;">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <!-- Sidebar -->
        <?php include 'layout/sidebar.php'; ?>

        <!-- Content -->
        <div class="content">
            <?php include 'layout/navbar.php'; ?>

            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Job Applications</h6>
                            <div class="table-responsive">
                                <!-- No id="myTable" - prevents JS crash / frozen UI -->
                                <table class="table text-start align-middle table-bordered table-hover mb-0">
                                    <thead>
                                        <style>
                                            th { white-space: nowrap; }
                                        </style>
                                        <tr class="text-dark">
                                            <th scope="col">First Name</th>
                                            <th scope="col">Last Name</th>
                                            <th scope="col">Job Title</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone No</th>
                                            <th scope="col">Industry</th>
                                            <th scope="col">Qualification</th>
                                            <th scope="col">Experience (Years)</th>
                                            <th scope="col">Preferred Location</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "
                                            SELECT 
                                                ja.*,
                                                jo.title AS job_title
                                            FROM job_applications ja
                                            LEFT JOIN job_openings jo 
                                                ON ja.job_id = jo.id
                                            ORDER BY ja.id DESC
                                        ";

                                        $result = mysqli_query($conn, $sql) or die("Query failed: " . mysqli_error($conn));

                                        function statusLabel($status) {
                                            $labels = [
                                                'NEW'         => 'bg-info',
                                                'PENDING'     => 'bg-warning',
                                                'HIRED'       => 'bg-success',
                                                'REJECTED'    => 'bg-danger',
                                                'OPENED'      => 'bg-primary',
                                                'SHORTLISTED' => 'bg-success',
                                            ];
                                            $class = $labels[$status] ?? 'bg-secondary';
                                            return '<span class="badge ' . $class . '">' . htmlspecialchars($status ?: 'N/A') . '</span>';
                                        }

                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['first_name'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['last_name'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['job_title'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['industry'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['education'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['experience'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['preferred_location'] ?? 'N/A'); ?></td>
                                                    <td class="text-center"><?php echo statusLabel($row['status'] ?? 'UNKNOWN'); ?></td>
                                                    <td class="d-flex flex-column gap-1">
                                                        <a href="manage_job_applications.php?id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-sm btn-primary">Manage</a>
                                                        <?php if (!empty($row['resume_path'])): ?>
                                                            <a href="uploads/resumes/<?php echo htmlspecialchars($row['resume_path']); ?>" 
                                                               target="_blank" class="btn btn-sm btn-info text-white">View CV</a>
                                                        <?php endif; ?>
                                                        <?php if (!empty($row['cover_letter_path']) && $row['cover_letter_path'] !== '0'): ?>
                                                            <a href="uploads/cover-letter/<?php echo htmlspecialchars($row['cover_letter_path']); ?>" 
                                                               target="_blank" class="btn btn-sm btn-secondary text-white">View Cover Letter</a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="11" class="text-center py-4">No job applications found.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include 'layout/footer.php'; ?>
        </div>
    </div>

    <!-- Kill spinner -->
    <script>
        function killSpinner() {
            const sp = document.getElementById('spinner');
            if (sp) {
                sp.style.display = 'none';
                sp.classList.remove('show');
                sp.remove();
            }
        }
        killSpinner();
        window.addEventListener('load', killSpinner);
        setTimeout(killSpinner, 1000);
    </script>
</body>
</html>