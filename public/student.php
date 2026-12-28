<?php
require_once dirname(__DIR__) . '/app/Auth/session.php';

if (!isset($_SESSION['student_id']) || !is_numeric($_SESSION['student_id'])) {
	header('Location: /login.php');
	exit();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require dirname(__DIR__) . '/templates/layout/head.php';
require dirname(__DIR__) . '/templates/layout/navbar.php';

if (is_array($flash) && $flash['type'] === 'connect'): ?>
	<div id="flash-msg" class="m-auto mt-4 w-max border-l-4 border-emerald-700 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
		<?= htmlspecialchars((string) $flash['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
	</div>
<?php endif; 
require dirname(__DIR__) . '/templates/layout/footer.php';

?>




 