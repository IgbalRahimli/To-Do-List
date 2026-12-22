<?php
session_start();
include 'todolist_connectdb.inc.php';
include 'classes/Priority.php';
include 'classes/Status.php';
include 'classes/Category.php';
include 'classes/Tag.php';
include 'classes/Task.php';
include 'classes/TaskDB.php';

$message='';
if (isset($_SESSION['flash'])) {
    $message=$_SESSION['flash'];
    unset($_SESSION['flash']);
}

$priorities=[];
$tags=[];
$categories=[];
$statuses=[];

try {
    $db=new TaskDB($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name=$_POST['taskName'] ?? '';
        $desc=$_POST['taskDesc'] ?? '';
        $dueDate=$_POST['taskDate'] ?? '';
        $idPriority=(int)($_POST['idPriority'] ?? 0);
        $idType=(int)($_POST['idType'] ?? 0);
        $idStatus=(int)($_POST['idStatus'] ?? 0);
        $tagIds=$_POST['taskTags'] ?? [];

        $db->addTask($name, $desc, $dueDate, $idPriority, $idType, $idStatus, $tagIds);
        $_SESSION['flash']='Task saved successfully.';
        header("Location: Form.php");
        exit();
    }

    $priorities=$db->getPriorities();
    $tags=$db->getTags();
    $categories=$db->getCategories();
    $statuses=$db->getStatuses();
} catch (Exception $e) {
    $message="Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Igbal RAHIMLI">
    <title>To-Do Task Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <h1>To-Do List</h1>
    <nav class="nav-links" aria-label="Main navigation">
        <a class="btn-secondary" href="TaskTable.php">Dashboard</a>
        <a class="btn-secondary" href="Reports.php">Reports</a>
    </nav>
</header>

<main>
    <form class="form-shell" id="taskForm" method="POST" action="Form.php">
        <div class="form-header">
            <h1>New Task</h1>
        </div>

        <?php if ($message !== ''): ?>
        <div class="form-section">
            <div class="notice"><?php echo htmlspecialchars($message); ?></div>
        </div>
        <?php endif; ?>

        <section class="form-section">
            <label for="taskName">Name</label>
            <input id="taskName" name="taskName" type="text" required maxlength="255">
        </section>

        <section class="form-section">
            <label for="taskDesc">Description (optional)</label>
            <textarea id="taskDesc" name="taskDesc" rows="3"></textarea>
        </section>

        <section class="form-section">
            <label for="taskDate">Due Date</label>
            <input id="taskDate" name="taskDate" type="date" required>
        </section>

        <section class="form-section">
            <label for="idPriority">Priority</label>
            <select id="idPriority" name="idPriority" required>
                <option value="">-- Choose --</option>
                <?php foreach ($priorities as $p): ?>
                <option value="<?php echo $p->idPriority; ?>"><?php echo htmlspecialchars($p->priority); ?></option>
                <?php endforeach; ?>
            </select>
        </section>

        <section class="form-section">
            <label>Tags</label>
            <div class="tag-grid">
                <?php foreach ($tags as $tg): ?>
                <label class="tag-item">
                    <input type="checkbox" name="taskTags[]" value="<?php echo $tg->idTag; ?>">
                    <span><?php echo htmlspecialchars($tg->tag); ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="form-section">
            <label for="idType">Category</label>
            <select id="idType" name="idType" required>
                <option value="">-- Choose --</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c->idType; ?>"><?php echo htmlspecialchars($c->type); ?></option>
                <?php endforeach; ?>
            </select>
        </section>

        <section class="form-section">
            <label for="idStatus">Status</label>
            <select id="idStatus" name="idStatus" required>
                <option value="">-- Choose --</option>
                <?php foreach ($statuses as $s): ?>
                <option value="<?php echo $s->idStatus; ?>"><?php echo htmlspecialchars($s->status); ?></option>
                <?php endforeach; ?>
            </select>
        </section>

        <section class="form-section">
            <button type="submit" class="btn" style="width:100%;">Save Task</button>
        </section>

        <footer class="site-footer">Created by Igbal RAHIMLI</footer>
    </form>
</main>

</body>
</html>