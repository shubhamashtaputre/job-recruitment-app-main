<?php
/**
 * Add Jobs Page - FIXED VERSION
 * No login redirect, no endless spinner, safe form handling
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
                <div class="row g-4">
                    <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">Add Job Posting</h6>

                            <form id="jobForm" method="POST" action="controllers/add_job_controller.php">
                                <!-- Job Title -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="title" class="form-label">Job Title</label>
                                        <input type="text" class="form-control" id="title" name="title" required>
                                    </div>
                                </div>

                                <!-- Location & Duration -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="location" class="form-label">Location</label>
                                        <select class="form-select" id="location" name="location" required>
                                            <option value="">Select Location</option>
                                            <?php
                                            $query = "SELECT * FROM locations ORDER BY state ASC";
                                            $result = mysqli_query($conn, $query) or die("Location query failed: " . mysqli_error($conn));
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                echo "<option value='{$row['id']}'>" . htmlspecialchars($row['state'] . ', ' . $row['country']) . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="duration" class="form-label">Duration (End Date)</label>
                                        <input type="date" class="form-control" id="duration" name="duration" required>
                                    </div>
                                </div>

                                <!-- Hidden fields for Quill content -->
                                <input type="hidden" name="summary" id="summary_content">
                                <input type="hidden" name="responsibilities" id="responsibilities_content">
                                <input type="hidden" name="requirements" id="requirements_content">

                                <!-- Rich Text Editors -->
                                <div class="mb-3">
                                    <label class="form-label">Job Summary</label>
                                    <div id="summary_editor" style="height: 200px;"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Responsibilities</label>
                                    <div id="responsibilities_editor" style="height: 200px;"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Requirements</label>
                                    <div id="requirements_editor" style="height: 200px;"></div>
                                </div>

                                <button type="submit" class="btn btn-primary" name="submit">Add Job</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php include 'layout/footer.php'; ?>
        </div>
    </div>

    <!-- Quill JS (if not in header) -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <!-- Initialize Quill editors -->
    <script>
        var summaryEditor = new Quill('#summary_editor', {
            theme: 'snow',
            placeholder: 'Enter job summary...'
        });

        var responsibilitiesEditor = new Quill('#responsibilities_editor', {
            theme: 'snow',
            placeholder: 'Enter responsibilities...'
        });

        var requirementsEditor = new Quill('#requirements_editor', {
            theme: 'snow',
            placeholder: 'Enter requirements...'
        });

        // Capture Quill content before submit
        document.getElementById('jobForm').onsubmit = function() {
            document.getElementById('summary_content').value = summaryEditor.root.innerHTML;
            document.getElementById('responsibilities_content').value = responsibilitiesEditor.root.innerHTML;
            document.getElementById('requirements_content').value = requirementsEditor.root.innerHTML;
            return true;
        };
    </script>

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
        setTimeout(killSpinner, 800);
        setTimeout(killSpinner, 2000);
        setTimeout(killSpinner, 5000);
    </script>
</body>
</html>