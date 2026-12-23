</main>
<footer class="site-footer">
    <div class="px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small-note">© <?= date('Y') ?> Конференции.РФ — бронирование помещений</span>
        <span class="d-flex gap-2">
            <a class="social" href="https://vk.com" target="_blank" rel="noopener"><img src="assets/img/vk.png" alt="ВКонтакте" width="32" height="32"></a>
            <a class="social" href="https://ok.ru" target="_blank" rel="noopener"><img src="assets/img/ok.png" alt="Одноклассники" width="32" height="32"></a>
        </span>
    </div>
</footer>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast" role="status" data-bs-delay="4000">
            <div class="toast-body"><?= e($_SESSION['flash']) ?></div>
        </div>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif ?>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js?v=2"></script>
</body>
</html>
