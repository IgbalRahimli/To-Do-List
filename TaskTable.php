<?php
session_start();
include 'todolist_connectdb.inc.php';
include 'classes/Priority.php';
include 'classes/Status.php';
include 'classes/Category.php';
include 'classes/Tag.php';
include 'classes/Task.php';
include 'classes/TaskDB.php';

$view=$_GET['view'] ?? ($_SESSION['last_view'] ?? 'active');
$search=trim($_GET['search'] ?? '');
$priority=$_GET['filterPriority'] ?? 'all';
$status=$_GET['filterStatus'] ?? 'all';
$category=$_GET['filterCategory'] ?? 'all';
$dateFrom=$_GET['dateFrom'] ?? '';
$dateTo=$_GET['dateTo'] ?? '';
$sort=$_GET['sortOrder'] ?? 'none';

if ((string)$status === '3') {
    $view='finished';
} elseif ($status !== 'all' && $status !== '' && (string)$status !== '3') {
    $view='active';
}

if ($view !== 'active' && $view !== 'finished') {
    $view='active';
}
$_SESSION['last_view']=$view;

$notice='';
if (isset($_SESSION['flash'])) {
    $notice=$_SESSION['flash'];
    unset($_SESSION['flash']);
}

$priorities=[];
$statuses=[];
$categories=[];
$tasks=[];
$counts=['overdue' => 0, 'upcoming' => 0, 'completed' => 0];

try {
    $db=new TaskDB($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateTaskId'], $_POST['newStatus'])) {
        $redirect='TaskTable.php';
        if (!empty($_SERVER['QUERY_STRING'])) {
            $redirect='TaskTable.php?' . $_SERVER['QUERY_STRING'];
        }
        $db->updateStatus($_POST['updateTaskId'], $_POST['newStatus']);
        $_SESSION['flash']='Status updated.';
        header("Location: $redirect");
        exit();
    }

    $priorities=$db->getPriorities();
    $statuses=$db->getStatuses();
    $categories=$db->getCategories();
    $tasks=$db->getTasks($view, $search, $priority, $status, $category, $dateFrom, $dateTo, $sort);
    $counts=$db->getCounts();
} catch (Exception $e) {
    $notice="Error: " . $e->getMessage();
}

$currentUrl='TaskTable.php';
if (!empty($_SERVER['QUERY_STRING'])) {
    $currentUrl='TaskTable.php?' . $_SERVER['QUERY_STRING'];
}
$exportUrl='export_csv.php?view=' . urlencode($view)
    . '&search=' . urlencode($search)
    . '&filterPriority=' . urlencode($priority)
    . '&filterStatus=' . urlencode($status)
    . '&filterCategory=' . urlencode($category)
    . '&dateFrom=' . urlencode($dateFrom)
    . '&dateTo=' . urlencode($dateTo)
    . '&sortOrder=' . urlencode($sort);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <h1>Task Dashboard</h1>
    <nav class="nav-links" aria-label="Main navigation">
        <a class="btn" href="Form.php">New Task</a>
        <a class="btn-secondary" href="Reports.php">Reports</a>
        <a class="btn-secondary" href="<?php echo htmlspecialchars($exportUrl); ?>">Export CSV</a>
    </nav>
</header>

<main class="page-wrap">

    <?php if ($notice !== ''): ?>
    <div class="notice"><?php echo htmlspecialchars($notice); ?></div>
    <?php endif; ?>

    <section class="summary-grid" aria-label="Task highlights">
        <article class="stat-card">
            <div class="stat-label">Overdue Tasks</div>
            <div class="stat-value"><?php echo $counts['overdue']; ?></div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Upcoming (7 days)</div>
            <div class="stat-value"><?php echo $counts['upcoming']; ?></div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value"><?php echo $counts['completed']; ?></div>
        </article>
    </section>

    <nav class="view-tabs" aria-label="Task views">
        <a class="<?php if ($view === 'active') { echo 'btn btn-sm'; } else { echo 'btn-secondary btn-sm'; } ?>" href="TaskTable.php?view=active">Active</a>
        <a class="<?php if ($view === 'finished') { echo 'btn btn-sm'; } else { echo 'btn-secondary btn-sm'; } ?>" href="TaskTable.php?view=finished">Finished</a>
    </nav>

    <form method="GET" action="TaskTable.php" class="controls">
        <input type="hidden" name="view" value="<?php echo htmlspecialchars($view); ?>">

        <div>
            <label for="search">Search</label>
            <input type="text" id="search" name="search" placeholder="Name or description" value="<?php echo htmlspecialchars($search); ?>">
        </div>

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

        <div>
            <label for="sortOrder">Sort By</label>
            <select id="sortOrder" name="sortOrder">
                <option value="none" <?php if ($sort === 'none') { echo 'selected'; } ?>>Default (ID)</option>
                <option value="asc" <?php if ($sort === 'asc') { echo 'selected'; } ?>>Due Date ↑</option>
                <option value="desc" <?php if ($sort === 'desc') { echo 'selected'; } ?>>Due Date ↓</option>
            </select>
        </div>

        <div class="control-actions">
            <button type="submit" class="btn">Apply</button>
            <a href="TaskTable.php?view=<?php echo htmlspecialchars($view); ?>" class="btn-secondary">Clear</a>
        </div>
    </form>

    <section class="table-wrap" aria-label="Task list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Category</th>
                    <th>Tags</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tasks)): ?>
                <tr>
                    <td colspan="9" style="text-align:center; padding:20px; color:#5c5c5c;">No tasks match the selected filters.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                <tr>
                    <td class="col-nowrap"><?php echo $task->idTask; ?></td>
                    <td class="col-nowrap">
                        <strong><?php echo htmlspecialchars($task->name); ?></strong>
                        <?php if ($task->isOverdue()): ?>
                            <span class="pill pill-overdue">Overdue</span>
                        <?php elseif ($task->isUpcoming()): ?>
                            <span class="pill">Upcoming</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-desc" title="Click to expand/collapse"><span class="desc-text"><?php echo htmlspecialchars($task->description); ?></span></td>
                    <td class="col-nowrap"><?php echo htmlspecialchars($task->dueDate); ?></td>
                    <td class="col-nowrap"><span class="pill"><?php echo htmlspecialchars($task->priorityName); ?></span></td>
                    <td class="col-nowrap"><?php echo htmlspecialchars($task->categoryName); ?></td>
                    <td class="col-nowrap"><?php echo htmlspecialchars($task->tags); ?></td>
                    <td class="col-nowrap"><span class="pill"><?php echo htmlspecialchars($task->statusName); ?></span></td>
                    <td class="col-nowrap">
                        <form method="POST" action="<?php echo htmlspecialchars($currentUrl); ?>">
                            <input type="hidden" name="updateTaskId" value="<?php echo $task->idTask; ?>">
                            <select name="newStatus" class="status-select js-auto-submit" aria-label="Update status for task <?php echo $task->idTask; ?>">
                                <?php foreach ($statuses as $st): ?>
                                <option value="<?php echo $st->idStatus; ?>" <?php if ((int)$task->idStatus === (int)$st->idStatus) { echo 'selected'; } ?>>
                                    <?php echo htmlspecialchars($st->status); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>

<script src="app.js"></script>
</body>
</html>