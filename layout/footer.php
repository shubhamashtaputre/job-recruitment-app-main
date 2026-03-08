<!-- Footer Start -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light rounded-top p-4">
        <div class="row">
            <div class="col-12 col-sm-6 text-center text-sm-start">
                &copy; <a href="#">Bank It</a>, All Right Reserved.
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

<!-- jQuery - single modern copy -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Kill spinner on every page -->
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

<!-- Your custom main.js - keep only if it has useful code -->
<script src="js/main.js"></script>

</body>
</html>