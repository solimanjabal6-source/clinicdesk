    </div><!-- /.container-fluid -->
  </div><!-- /.content -->
</div><!-- /.content-wrapper -->

<footer class="main-footer">
  <strong>&copy; <?= date('Y') ?> <?= APP_NAME ?></strong> - Clinic Management System
  <div class="float-right d-none d-sm-inline-block">v<?= APP_VERSION ?></div>
</footer>
</div><!-- ./wrapper -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
<?php if (!empty($extraJs)) echo $extraJs; ?>
</body>
</html>
