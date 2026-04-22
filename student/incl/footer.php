    <div class="app-footer">&copy; 2025 Ruebe Library &mdash; All rights reserved.</div>
</div><!-- /.main-area -->
</div><!-- /.layout -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        if ($('#tables').length) {
            $('#tables').DataTable({
                pageLength: 25,
                order: [],
                dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rt<"d-flex justify-content-between align-items-center mt-3"ip>'
            });
        }
    });
</script>
</body>
</html>
