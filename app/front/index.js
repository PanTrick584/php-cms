function init() {
    const todoForm = document.getElementById('todoForm');
    const taskInput = document.getElementById('taskInput');
    const todoList = document.getElementById('todoList');
    const emptyState = document.getElementById('emptyState');

    const tasks = [];

    function updateEmptyState() {
        emptyState.style.display = tasks.length ? 'none' : 'block';
    }

    function renderTasks() {
        todoList.innerHTML = '';

        tasks.forEach((task, index) => {
            const item = document.createElement('li');
            item.className = `todo-item ${task.completed ? 'completed' : ''}`;

            const text = document.createElement('span');
            text.className = 'todo-text';
            text.textContent = task.text;

            const actions = document.createElement('div');
            actions.className = 'actions';

            const completeButton = document.createElement('button');
            completeButton.type = 'button';
            completeButton.className = 'action-btn complete';
            completeButton.textContent = 'Complete';
            completeButton.disabled = task.completed;
            completeButton.style.opacity = task.completed ? '0.5' : '1';
            completeButton.addEventListener('click', () => {
                tasks[index].completed = true;
                renderTasks();
            });

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'action-btn delete';
            deleteButton.textContent = 'Delete';
            deleteButton.addEventListener('click', () => {
                tasks.splice(index, 1);
                renderTasks();
            });

            const undoButton = document.createElement('button');
            undoButton.type = 'button';
            undoButton.className = 'action-btn undo';
            undoButton.textContent = 'Undo';
            undoButton.disabled = !task.completed;
            undoButton.style.opacity = task.completed ? '1' : '0.5';
            undoButton.addEventListener('click', () => {
                tasks[index].completed = false;
                renderTasks();
            });

            actions.append(completeButton, deleteButton, undoButton);
            item.append(text, actions);
            todoList.appendChild(item);
        });

        updateEmptyState();
    }

    todoForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const value = taskInput.value.trim();

        if (!value) {
            taskInput.focus();
            return;
        }

        tasks.unshift({
            text: value,
            completed: false
        });
        taskInput.value = '';
        taskInput.focus();
        renderTasks();
    });

    renderTasks();
}

document.addEventListener('DOMContentLoaded', init)