        </div>
    </main>
    <footer style="background-color: #f0f0f0; padding: 20px; text-align: center; border-top: 1px solid #000;">
        <p style="margin: 0;">Gestion Academique 2026</p>
    </footer>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/js/scripts.js"></script>
<script src="<?php echo $dossierpublic; ?>/js/scripts.js"></script>

<script>
$(document).ready(function() {
    $('.dataTable').DataTable({
        "language": {"url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"}
    });
});
</script>
</body>
</html>