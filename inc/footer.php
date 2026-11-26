</main>

    <footer class="app-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="footer-brand">
                <span class="brand-mark small"><i class="fa-solid fa-paw"></i></span>
                <span>VetCare — Gestão Veterinária</span>
            </div>
            <p class="mb-0">
                &copy; 2026
                <?php
                    $dt = new DateTime("now", new DateTimeZone("America/Sao_Paulo"));
                    echo $dt->format("Y");
                ?>
                · Murilo Santos e Matheus Barros
            </p>
        </div>
    </footer>

    <script src="<?php echo BASEURL; ?>js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASEURL; ?>js/main.js"></script>
</body>
</html>
