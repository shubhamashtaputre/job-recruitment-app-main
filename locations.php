<?php
/*
 * Locations Management Page - FIXED & CLICKABLE
 * No spinner, no redirect, no frozen UI, safe code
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
                    <!-- Add Form -->
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Add Location</h6>
                            <form method="POST" action="controllers/add_location_controller.php">
                                <div class="mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" class="form-control" id="state" name="state" required>
                                </div>
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    <input type="text" class="form-control" id="country" name="country" required>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted">Eg: "Lagos, Nigeria" or "Maharashtra, India"</small>
                                </div>
                                <button type="submit" class="btn btn-primary" name="add_location">Add Location</button>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Locations</h6>
                            <div class="table-responsive">
                                <!-- No id="myTable" - prevents JS crash / frozen UI -->
                                <table class="table text-start align-middle table-bordered table-hover mb-0">
                                    <thead>
                                        <tr class="text-dark">
                                            <th scope="col">State</th>
                                            <th scope="col">Country</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM locations ORDER BY id DESC";
                                        $result = mysqli_query($conn, $query) or die("Query failed: " . mysqli_error($conn));

                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['state']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['country']); ?></td>
                                                    <td>
                                                        <a class="btn btn-sm btn-danger"
                                                           href="controllers/delete_locations_controller.php?id=<?php echo $row['id']; ?>"
                                                           onclick="return confirm('Are you sure you want to delete this location?')">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="3" class="text-center">No locations found.</td></tr>';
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