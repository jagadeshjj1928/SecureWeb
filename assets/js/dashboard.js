
const taskForm = document.getElementById("task-form");
const taskList = document.getElementById("task-list");
const taskMessage = document.getElementById("task-message");

const csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
).content;

// Display tasks
async function loadTasks() {

    try {
        const response = await fetch("api/tasks.php", {
            method: "GET"
        });

        const result = await response.json();

        if (!response.ok) {
            taskList.textContent = result.message || "Unable to load tasks.";
            return;
        }

        taskList.replaceChildren();

        if (result.tasks.length === 0) {
            taskList.textContent = "No tasks added yet.";
            return;
        }

        result.tasks.forEach(task => {

            const card = document.createElement("div");

            const title = document.createElement("h4");
            title.textContent = task.title;

            const description = document.createElement("p");
            description.textContent = task.description || "No description";

            const dueDate = document.createElement("p");
            dueDate.textContent = "Due date: " + (task.due_date || "Not set");

            const status = document.createElement("p");
            status.textContent = "Status: " + task.status;

            card.append(title, description, dueDate, status);
            taskList.appendChild(card);

        });

    } catch (error) {
        taskList.textContent = "Unable to connect to the server.";
        console.error(error);
    }
}

// Add a new task
taskForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const title = document.getElementById("task-title").value.trim();
    const description = document.getElementById("task-description").value.trim();
    const dueDate = document.getElementById("task-due-date").value;

    try {

        const response = await fetch("api/tasks.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },

            body: JSON.stringify({
                title: title,
                description: description,
                due_date: dueDate
            })
        });

        const result = await response.json();

        if (!response.ok) {
            taskMessage.style.color = "red";
            taskMessage.textContent = result.message;
            return;
        }

        taskMessage.style.color = "green";
        taskMessage.textContent = result.message;

        taskForm.reset();

        loadTasks();

    } catch (error) {

        taskMessage.style.color = "red";
        taskMessage.textContent = "Unable to connect to the server.";

        console.error(error);
    }
});

// Load tasks when dashboard opens
loadTasks();
