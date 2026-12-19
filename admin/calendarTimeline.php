<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

$selectedType = $_GET['type'] ?? '';
$searchQuery = trim($_GET['q'] ?? '');
$startDate = trim($_GET['start_date'] ?? '');
$endDate = trim($_GET['end_date'] ?? '');
$validTypes = array('available', 'reservation');

if (!in_array($selectedType, $validTypes, true)) {
	$selectedType = '';
}

$timelineConfig = array(
	'initialType' => $selectedType,
	'initialQuery' => $searchQuery,
	'initialStartDate' => $startDate,
	'initialEndDate' => $endDate,
	'endpoint' => $base_url . '/website/admin/calendarTimelineData.php',
	'overviewUrl' => $base_url . '/website/admin/login.php?page=calendarTimeline',
	'adminHomeUrl' => $base_url . '/website/admin/login.php',
	'calendarUrl' => $base_url . '/website/admin/login.php?page=calendar'
);
?>
<div class="calendarTimelinePage reactMode">
	<div id="calendarTimelineReactRoot"></div>
</div>

<script>
	window.calendarTimelineConfig = <?= json_encode($timelineConfig) ?>;
</script>
<script src="<?= $base_url ?>/website/admin/js/calendarTimelineApp.js?v=<?= time() ?>"></script>
