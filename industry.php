<?php
/*
 * Industry Category Management Page - FIXED & CLICKABLE
 */

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/protect.inc.php';
include 'includes/db_con.php';
include 'layout/header.php';
?>

<body>
    <?php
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

        <!-- Spinner – hidden -->
        <div id="spinner" class="bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center" style="display: none;">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <?php include 'layout/sidebar.php'; ?>

        <div class="content">
            <?php include 'layout/navbar.php'; ?>

            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Add Industry Category</h6>
                            <form method="POST" action="controllers/add_industry_controller.php">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Industry Category</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted">Eg: Technology, Finance, Healthcare</small>
                                </div>
                                <button type="submit" class="btn btn-primary" name="add_industry">Add Industry</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Industry Categories</h6>
                            <div class="table-responsive">
                                <!-- No id="myTable" - prevents DataTables crash -->
                                <table class="table text-start align-middle table-bordered table-hover mb-0">
                                    <thead>
                                        <tr class="text-dark">
                                            <th scope="col">Industry Category</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT * FROM industry_category ORDER BY id DESC";
                                        $result = mysqli_query($conn, $query) or die("Query failed: " . mysqli_error($conn));

                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-primary"
                                                                data-bs-toggle="modal" data-bs-target="#editIndustryModal"
                                                                onclick="editIndustry('<?php echo $row['id']; ?>', '<?php echo addslashes($row['category']); ?>')">
                                                            Edit
                                                        </button>
                                                        <a class="btn btn-sm btn-danger"
                                                           href="controllers/delete_industry_controller.php?id=<?php echo $row['id']; ?>"
                                                           onclick="return confirm('Are you sure?')">Delete</a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="2" class="text-center">No industry categories found.</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>

                                <?php include 'includes/industry_edit_modal.php'; ?>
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