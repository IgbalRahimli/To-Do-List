<?php
session_start();
include 'todolist_connectdb.inc.php';
include 'classes/Priority.php';
include 'classes/Status.php';
include 'classes/Category.php';
include 'classes/Tag.php';
include 'classes/Task.php';
include 'classes/TaskDB.php';

$priority=$_GET['filterPriority'] ?? 'all';
$status=$_GET['filterStatus'] ?? 'all';
$category=$_GET['filterCategory'] ?? 'all';
$dateFrom=$_GET['dateFrom'] ?? '';
$dateTo=$_GET['dateTo'] ?? '';

$priorities=[];
$statuses=[];
$categories=[];
$statusData=[];
$priorityData=[];
$categoryData=[];
$totalTasks=0;
$completedTasks=0;
$rate=0;
$error='';

try {
    $db=new TaskDB($pdo);
    $priorities=$db->getPriorities();
    $statuses=$db->getStatuses();
    $categories=$db->getCategories();

    $statusData=$db->getChartData('status', $priority, $status, $category, $dateFrom, $dateTo);
    $priorityData=$db->getChartData('priority', $priority, $status, $category, $dateFrom, $dateTo);
    $categoryData=$db->getChartData('category', $priority, $status, $category, $dateFrom, $dateTo);

    $filteredTasks=$db->getTasks('all', '', $priority, $status, $category, $dateFrom, $dateTo, 'none');
    $totalTasks=count($filteredTasks);
    foreach ($filteredTasks as $t) {
        if ($t->idStatus == 3) {
            $completedTasks=$completedTasks + 1;
        }
    }
    if ($totalTasks > 0) {
        $rate=round(($completedTasks / $totalTasks) * 100, 1);
    }
} catch (Exception $e) {
    $error="Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Reports &amp; Analytics</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="topbar">
    <h1>Reports &amp; Analytics</h1>
    <nav class="nav-links" aria-label="Main navigation">
        <a class="btn" href="Form.php">New Task</a>
        <a class="btn-secondary" href="TaskTable.php">Dashboard</a>
    </nav>
</header>

<main class="page-wrap">

    <?php if ($error !== ''): ?>
    <div class="notice"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="GET" action="Reports.php" class="controls">
        <div>
            <label for="filterPriority">Priority</label>
            <select id="filterPriority" name="filterPriority">
                <option value="all">All priorities</option>
                <?php foreach ($priorities as $p): ?>
                <option value="<?php echo $p->idPriority; ?>" <?php if ((string)$priority === (string)$p->idPriority) { echo 'selected'; } ?>>
                    <?php echo htmlspecialchars($p->priority); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="filterStatus">Status</label>
            <select id="filterStatus" name="filterStatus">
                <option value="all">All statuses</option>
                <?php foreach ($statuses as $s): ?>
                <option value="<?php echo $s->idStatus; ?>" <?php if ((string)$status === (string)$s->idStatus) { echo 'selected'; } ?>>
                    <?php echo htmlspecialchars($s->status); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="filterCategory">Category</label>
            <select id="filterCategory" name="filterCategory">
                <option value="all">All categories</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c->idType; ?>" <?php if ((string)$category === (string)$c->idType) { echo 'selected'; } ?>>
                    <?php echo htmlspecialchars($c->type); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="dateFrom">Due From</label>
            <input type="date" id="dateFrom" name="dateFrom" value="<?php echo htmlspecialchars($dateFrom); ?>">
        </div>

        <div>
            <label for="dateTo">Due To</label>
            <input type="date" id="dateTo" name="dateTo" value="<?php echo htmlspecialchars($dateTo); ?>">
        </div>

        <div class="control-actions">
            <button type="submit" class="btn">Filter</button>
            <a href="Reports.php" class="btn-secondary">Clear</a>
        </div>
    </form>

    <section class="summary-grid" aria-label="Filtered statistics">
        <article class="stat-card">
            <div class="stat-label">Total Tasks</div>
            <div class="stat-value"><?php echo $totalTasks; ?></div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value"><?php echo $completedTasks; ?></div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Completion Rate</div>
            <div class="stat-value"><?php echo $rate; ?>%</div>
        </article>
    </section>

    <section class="charts-grid" aria-label="Distribution charts">
        <article class="chart-card">
            <h2>Status Distribution</h2>
            <canvas id="statusChart"></canvas>
        </article>
        <article class="chart-card">
            <h2>Priority Distribution</h2>
            <canvas id="priorityChart"></canvas>
        </article>
        <article class="chart-card">
            <h2>Category Distribution</h2>
            <canvas id="categoryChart"></canvas>
        </article>
    </section>

</main>

<script>
window.reportData = {
    status: <?php echo json_encode($statusData); ?>,
    priority: <?php echo json_encode($priorityData); ?>,
    category: <?php echo json_encode($categoryData); ?>
};
</script>
<script src="app.js"></script>
</body>
</html>