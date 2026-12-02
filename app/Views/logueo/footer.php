    <!-- Bootstrap JS (local) -->
    <script src='<?php echo base_url();?>vendor/archivos_locales/bootstrap-5.3.9-dist/js/bootstrap.bundle.min.js'></script>
    <!-- jQuery (local) -->
    <script src='<?php echo base_url();?>vendor/js/jquery.min.js'></script>
    <script>
        const BASE = "<?php echo base_url();?>"
    </script>
    <!-- Archivo JS propio -->
    <script src="<?php echo base_url();?>vendor/js/proyecto.js/logins.js"></script>
    <script src="<?php echo base_url();?>vendor/js/proyecto.js/contrasenia.js?v=<?php echo filemtime(FCPATH . 'vendor/js/proyecto.js/contrasenia.js'); ?>"></script>
</body>
</html>