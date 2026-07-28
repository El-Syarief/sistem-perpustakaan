<footer class="main-footer">

    <strong>Sistem Perpustakaan © 2026</strong>

</footer>

</div>

<script src="<?php echo BASE_URL; ?>assets/plugins/jquery/jquery.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/dist/js/adminlte.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/plugins/sweetalert2/sweetalert2.min.js"></script>

<script>
    $(document).ready(function () {

        if ($('#tabelAnggota').length) {
            $('#tabelAnggota').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

        if ($('#tabelKategori').length) {
            $('#tabelKategori').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

        if ($('#tabelBuku').length) {
            $('#tabelBuku').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

        if ($('#tabelPeminjaman').length) {
            $('#tabelPeminjaman').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

        if ($('#tabelPengembalian').length) {
            $('#tabelPengembalian').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

        if ($('#tabelDokumen').length) {
            $('#tabelDokumen').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

        if ($('#tabelUser').length) {
            $('#tabelUser').DataTable({
                responsive: true,
                autoWidth: false
            });
        }

    });
</script>

</body>

</html>