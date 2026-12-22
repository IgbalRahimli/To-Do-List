<?php
session_start();
include 'todolist_connectdb.inc.php';
include 'classes/Priority.php';
include 'classes/Status.php';
include 'classes/Category.php';
include 'classes/Tag.php';
include 'classes/Task.php';
include 'classes/TaskDB.php';

$view=$_GET['view'] ?? 'active';
$search=trim($_GET['search'] ?? '');
$priority=$_GET['filterPriority'] ?? 'all';
$status=$_GET['filterStatus'] ?? 'all';
$category=$_GET['filterCategory'] ?? 'all';
$dateFrom=$_GET['dateFrom'] ?? '';
$dateTo=$_GET['dateTo'] ?? '';
$sort=$_GET['sortOrder'] ?? 'none';

try {
    $db=new TaskDB($pdo);
    $tasks=$db->getTasks($view, $search, $priority, $status, $category, $dateFrom, $dateTo, $sort);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="tasks_export.csv"');

    $out=fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Name', 'Description', 'Due Date', 'Priority', 'Category', 'Tags', 'Status']);

    foreach ($tasks as $task) {
        fputcsv($out, [
            $task->idTask,
            $task->name,
            $task->description,
            $task->dueDate,
            $task->priorityName,
            $task->categoryName,
            $task->tags,
            $task->statusName
        ]);
    }
    fclose($out);
} catch (Exception $e) {
    echo "Export error: " . htmlspecialchars($e->getMessage());
}
?>