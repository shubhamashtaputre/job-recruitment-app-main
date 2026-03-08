<?php
// Show errors during development (remove/comment in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Protect page - must be after session_start()
include 'includes/protect.inc.php';
?>

<?php
/**
 * Index Page - Admin Dashboard
 * @author https://github.com/d3uceY
 */
?>

<?php include 'layout/header.php'; ?>
<?php include 'includes/db_con.php'; ?>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">

        <!-- Spinner - hidden by default -->
        <div id="spinner" class="bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center" style="display:none; pointer-events:none;">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <!-- Sidebar -->
        <?php include 'layout/sidebar.php'; ?>

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar -->
            <?php include 'layout/navbar.php'; ?>

            <div class="container-fluid pt-4 px-4">
                <div class="row g-4 mb-4">
                    <div class="col-sm-6 col-xl-4">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-briefcase fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Open Positions</p>
                                <h6 class="mb-0">
                                    <?php
                                    $query = "SELECT COUNT(*) AS total FROM job_openings";
                                    $result = mysqli_query($conn, $query) or die("Open positions query failed: " . mysqli_error($conn));
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['total'];
                                    ?>
                                </h6>
                            </div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#openPositionsModal">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <?php include 'layout/open_positions_modal.php'; ?>

                    <div class="col-sm-6 col-xl-4">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-users fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">New Applications</p>
                                <h6 class="mb-0">
                                    <?php
                                    $query = "SELECT COUNT(*) AS total FROM job_applications WHERE status = 'NEW'";
                                    $result = mysqli_query($conn, $query) or die("New applications query failed: " . mysqli_error($conn));
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['total'];
                                    ?>
                                </h6>
                            </div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#openNewApplicationsModal">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <?php include 'layout/new_applications_modal.php'; ?>

                    <div class="col-sm-6 col-xl-4">
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-chart-area fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Total Applications</p>
                                <h6 class="mb-0">
                                    <?php
                                    $query = "SELECT COUNT(*) AS total FROM job_applications";
                                    $result = mysqli_query($conn, $query) or die("Total applications query failed: " . mysqli_error($conn));
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['total'];
                                    ?>
                                </h6>
                            </div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#openTotalApplicationsModal">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <?php include 'layout/applicant_status_modal.php'; ?>
                </div>

                <h2 class="mb-4 text-center">Application Referrals</h2>
                <?php include 'layout/application_referrals.php'; ?>

                <?php include 'layout/footer.php'; ?>
            </div>

            <!-- Back to Top -->
            <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
        </div>
    </div>

    <!-- Last-resort spinner killer -->
    <script>

        #spinner{
            z-index: -1 !important; 
        }

        function killSpinner() {
            const sp = document.getElementById('spinner');
            if (sp) {
                sp.style.display = 'none';
                sp.remove();
            }
        }
        killSpinner();
        window.addEventListener('load', killSpinner);
        setTimeout(killSpinner, 800);
        setTimeout(killSpinner, 2000);
        setTimeout(killSpinner, 5000);
    </script>

    <!-- Force Bootstrap components init (needs bootstrap JS loaded) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            console.log("Trying to initialize Bootstrap components");

            // Dropdowns
            document.querySelectorAll('.dropdown-toggle').forEach(el => {
                if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
                    new bootstrap.Dropdown(el);
                }
            });

            // Modals
            document.querySelectorAll('.modal').forEach(el => {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    new bootstrap.Modal(el);
                }
            });
        });
    </script>
</body>
</html>