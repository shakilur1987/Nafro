            <!-- Admin Footer -->
            <footer style="padding: 16px 24px; border-top: 1px solid var(--border-color); color: var(--text-dim); font-size: 12px; display: flex; justify-content: space-between; align-items: center; background: var(--bg-surface);">
                <div>
                    <?= e(config('app_name', 'Shuddho Bazar')) ?> &bull; Hostinger Shared Hosting Architecture
                </div>
                <div>
                    Phase 2 Active &bull; PHP <?= PHP_VERSION ?>
                </div>
            </footer>
        </div> <!-- End .admin-main -->
    </div> <!-- End .admin-wrapper -->

    <script src="<?= asset('js/admin.js', true) ?>"></script>
</body>
</html>
