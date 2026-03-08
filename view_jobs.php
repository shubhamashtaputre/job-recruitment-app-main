<?php
/**
 * View Jobs Page - FIXED & CLICKABLE
 * No login redirect, no endless spinner, safe queries, no frozen UI
 */

session_start();  // MUST be first line - prevents redirect to signin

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
                <div class="bg-light text-center rounded p-4">
                    <!-- Header with Add button -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Job Listings</h6>
                        <a href="add-jobs.php" class="btn btn-primary">Add New Job</a>
                    </div>

                    <div class="table-responsive">
                        <!-- No id="myTable" - prevents JS crash / frozen UI -->
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-dark">
                                    <th scope="col">Title</th>
                                    <th scope="col">Location</th>
                                    <th scope="col">Duration</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "
                                    SELECT j.*, 
                                           l.state, 
                                           l.country, 
                                           DATEDIFF(j.duration, CURDATE()) as days_remaining 
                                    FROM job_openings j 
                                    LEFT JOIN locations l ON j.job_location = l.id
                                    ORDER BY j.id DESC
                                ";

                                $result = mysqli_query($conn, $query) or die("Query failed: " . mysqli_error($conn));

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['job_title'] ?? 'N/A'); ?></td>
                                            <td>
                                                <?php 
                                                echo htmlspecialchars($row['state'] ? $row['state'] . ', ' . $row['country'] : 'Not specified');
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $days = $row['days_remaining'];
                                                if ($days <= 0) {
                                                    echo "<span class='text-danger'>Expired</span>";
                                                } else {
                                                    echo $days . " days remaining";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <a class="btn btn-sm btn-primary"
                                                   href="edit-job.php?id=<?php echo $row['id']; ?>">Edit</a>
                                                <a class="btn btn-sm btn-danger"
                                                   href="controllers/delete_job_controller.php?id=<?php echo $row['id']; ?>"
                                                   onclick="return confirm('Are you sure you want to delete this job posting?')">Delete</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="4" class="text-center">No jobs found.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php include 'layout/footer.php'; ?>
        </div>
    </div>

    <!-- Kill any possible spinner -->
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