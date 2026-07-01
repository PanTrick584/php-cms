<?php
include "config/Database.php";
include "classes/Task.php";
session_start();

$database = new Database();
$db = $database->connect();

$task = new Task($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_task'])) {
        $task->task = $_POST['task'];
        $task->create();
        $_SESSION['message'] = "Task added succesfully";
    } elseif (isset($_POST['complete_task'])) {
        $task->complete($_POST['id']);
        $_SESSION['message'] = "Task marked completed";
    } elseif (isset($_POST['uncomplete_task'])) {
        $task->uncomplete($_POST['id']);
        $_SESSION['message'] = "Task marked uncompleted";
    } elseif (isset($_POST['delete_task'])) {
        $task->delete($_POST['id']);
        $_SESSION['message'] = "Task deleted";
    }

    header("Location: index.php");
    exit;
}

$getAllTasks = $task->getAll();

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Todo List</title>
    <link href="front/index.css" rel="stylesheet">
</head>

<body>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="">
            <?php echo $_SESSION['message'];
            unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>
    <main class="app">
        <header class="header">
            <h1>Todo App</h1>
            <p>Add tasks, mark them complete, remove them, or undo completed tasks.</p>
        </header>

        <form method="POST" class="todo-form" id="todoForm">
            <label class="sr-only" for="taskInput" style="position:absolute;left:-9999px;">Task name</label>
            <input
                name="task"
                id="taskInput"
                class="todo-input"
                type="text"
                placeholder="Enter a task..."
                autocomplete="off" />
            <button class="btn btn-add" type="submit" name="add_task">Add task</button>
        </form>


        <div class="empty-state" id="emptyState">
            <ul class="todo-list" id="todoList">
                <?php if (empty($getAllTasks)): ?>
                    No tasks yet. Add your first task.
                    <?php else:
                    foreach ($getAllTasks as $task) : ?>
                        <li>
                            <p><?php echo htmlspecialchars($task['task']); ?></p>
                            <?php if (!$task['is_completed']): ?>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $task['id'] ?>">
                                    <button type="submit" name="complete_task">Complete</button>
                                </form>
                            <?php else: ?>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $task['id'] ?>">
                                    <button type="submit" name="uncomplete_task">Undo</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $task['id'] ?>">
                                <button type="submit" name="delete_task">Delete</button>
                            </form>
                        </li>
                <?php endforeach;
                endif; ?>
            </ul>
        </div>
    </main>
</body>

</html>