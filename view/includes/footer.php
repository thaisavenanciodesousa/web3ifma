<?php
require_once __DIR__ . '/../../config/Session.php';
if (!defined('APP_BOOTSTRAPPED')) {
    header('Location: ' . urlBase() . '/index.php');
    exit;
}
?>
</main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>