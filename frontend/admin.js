
const API = "../backend/api/";

let students = [];
let specialities = [];
let criteria = [];
let evaluations = [];

const $ = (id) => document.getElementById(id);

// Display success or error messages
function showMessage(message, success = true) {
    const box = $("adminMessage");
    box.textContent = message;
    box.className = success ? "message-success" : "message-error";

    window.scrollTo({ top: 0, behavior: "smooth" });
}

// API request helper
async function apiRequest(endpoint, method = "GET", data = null) {
    const options = { method };

    if (data !== null) {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify(data);
    }

    const response = await fetch(API + endpoint, options);
    const text = await response.text();

    let result;

    try {
        result = JSON.parse(text);
    } catch {
        throw new Error("Invalid server response.");
    }

    if (!response.ok) {
        throw new Error(result.message || "Request failed.");
    }

    return result;
}

// Escape HTML values before displaying database content
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, (char) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

function actionButtons(id) {
    return `
        <div class="action-buttons">
            <button type="button" class="edit-btn" data-action="edit" data-id="${id}">Edit</button>
            <button type="button" class="delete-btn" data-action="delete" data-id="${id}">Delete</button>
        </div>
    `;
}

// ==============================
// LOAD ALL DATA
// ==============================

async function loadStudents() {
    students = await apiRequest("students.php");

    $("studentsTable").innerHTML = students.map(student => `
        <tr>
            <td>${student.id}</td>
            <td>${escapeHTML(student.student_number)}</td>
            <td>${escapeHTML(student.full_name)}</td>
            <td>${escapeHTML(student.email)}</td>
            <td>${actionButtons(student.id)}</td>
        </tr>
    `).join("");

    updateSelect("evaluationStudent", students, "full_name");
}

async function loadSpecialities() {
    specialities = await apiRequest("specialities.php");

    $("specialitiesTable").innerHTML = specialities.map(item => `
        <tr>
            <td>${item.id}</td>
            <td>${escapeHTML(item.name)}</td>
            <td>${escapeHTML(item.description)}</td>
            <td>${actionButtons(item.id)}</td>
        </tr>
    `).join("");

    updateSelect("evaluationSpeciality", specialities, "name");
}

async function loadCriteria() {
    criteria = await apiRequest("criteria.php");

    $("criteriaTable").innerHTML = criteria.map(item => `
        <tr>
            <td>${item.id}</td>
            <td>${escapeHTML(item.name)}</td>
            <td>${escapeHTML(item.criterion_type)}</td>
            <td>${Number(item.weight).toFixed(2)}</td>
            <td>${actionButtons(item.id)}</td>
        </tr>
    `).join("");

    updateSelect("evaluationCriterion", criteria, "name");
}

async function loadEvaluations() {
    evaluations = await apiRequest("evaluations.php");

    $("evaluationsTable").innerHTML = evaluations.map(item => `
        <tr>
            <td>${item.id}</td>
            <td>${escapeHTML(item.student_name)}</td>
            <td>${escapeHTML(item.speciality_name)}</td>
            <td>${escapeHTML(item.criterion_name)}</td>
            <td>${Number(item.value).toFixed(2)}</td>
            <td>${actionButtons(item.id)}</td>
        </tr>
    `).join("");
}

function updateSelect(id, data, labelField) {
    const select = $(id);
    const previousValue = select.value;

    select.innerHTML = `<option value="">Select ${id === "evaluationStudent" ? "Student" :
        id === "evaluationSpeciality" ? "Speciality" : "Criterion"}</option>`;

    data.forEach(item => {
        const option = document.createElement("option");
        option.value = item.id;
        option.textContent = item[labelField];
        select.appendChild(option);
    });

    if (data.some(item => String(item.id) === previousValue)) {
        select.value = previousValue;
    }
}

async function loadAllData() {
    try {
        await Promise.all([
            loadStudents(),
            loadSpecialities(),
            loadCriteria()
        ]);

        await loadEvaluations();

    } catch (error) {
        showMessage(error.message, false);
    }
}

// ==============================
// STUDENTS MANAGEMENT
// ==============================

$("studentForm").addEventListener("submit", async (event) => {
    event.preventDefault();

    const id = $("studentId").value;

    const data = {
        student_number: $("studentNumber").value.trim(),
        full_name: $("studentName").value.trim(),
        email: $("studentEmail").value.trim()
    };

    try {
        if (id) {
            data.id = Number(id);
            await apiRequest("students.php", "PUT", data);
            showMessage("Student updated successfully.");
        } else {
            await apiRequest("students.php", "POST", data);
            showMessage("Student added successfully.");
        }

        resetStudentForm();
        await loadStudents();

    } catch (error) {
        showMessage(error.message, false);
    }
});

function resetStudentForm() {
    $("studentForm").reset();
    $("studentId").value = "";
    $("studentSave").textContent = "Save Student";
}

$("studentCancel").addEventListener("click", resetStudentForm);

// ==============================
// SPECIALITIES MANAGEMENT
// ==============================

$("specialityForm").addEventListener("submit", async (event) => {
    event.preventDefault();

    const id = $("specialityId").value;

    const data = {
        name: $("specialityName").value.trim(),
        description: $("specialityDescription").value.trim()
    };

    try {
        if (id) {
            data.id = Number(id);
            await apiRequest("specialities.php", "PUT", data);
            showMessage("Speciality updated successfully.");
        } else {
            await apiRequest("specialities.php", "POST", data);
            showMessage("Speciality added successfully.");
        }

        resetSpecialityForm();
        await loadSpecialities();

    } catch (error) {
        showMessage(error.message, false);
    }
});

function resetSpecialityForm() {
    $("specialityForm").reset();
    $("specialityId").value = "";
}

$("specialityCancel").addEventListener("click", resetSpecialityForm);

// ==============================
// CRITERIA MANAGEMENT
// ==============================

$("criteriaForm").addEventListener("submit", async (event) => {
    event.preventDefault();

    const id = $("criterionId").value;
    const weight = Number($("criterionWeight").value);

    if (weight <= 0 || weight > 1) {
        showMessage("Weight must be greater than 0 and at most 1.", false);
        return;
    }

    const data = {
        name: $("criterionName").value.trim(),
        criterion_type: $("criterionType").value,
        weight: weight
    };

    try {
        if (id) {
            data.id = Number(id);
            await apiRequest("criteria.php", "PUT", data);
            showMessage("Criterion updated successfully.");
        } else {
            await apiRequest("criteria.php", "POST", data);
            showMessage("Criterion added successfully.");
        }

        resetCriteriaForm();
        await loadCriteria();
        await loadEvaluations();

    } catch (error) {
        showMessage(error.message, false);
    }
});

function resetCriteriaForm() {
    $("criteriaForm").reset();
    $("criterionId").value = "";
}

$("criteriaCancel").addEventListener("click", resetCriteriaForm);

// ==============================
// EVALUATIONS MANAGEMENT
// ==============================

$("evaluationForm").addEventListener("submit", async (event) => {
    event.preventDefault();

    const id = $("evaluationId").value;
    const value = Number($("evaluationValue").value);

    if (value < 1 || value > 10) {
        showMessage("Evaluation must be between 1 and 10.", false);
        return;
    }

    const data = {
        student_id: Number($("evaluationStudent").value),
        speciality_id: Number($("evaluationSpeciality").value),
        criterion_id: Number($("evaluationCriterion").value),
        value: value
    };

    try {
        if (id) {
            data.id = Number(id);
            await apiRequest("evaluations.php", "PUT", data);
            showMessage("Evaluation updated successfully.");
        } else {
            await apiRequest("evaluations.php", "POST", data);
            showMessage("Evaluation added successfully.");
        }

        resetEvaluationForm();
        await loadEvaluations();

    } catch (error) {
        showMessage(error.message, false);
    }
});

function resetEvaluationForm() {
    $("evaluationForm").reset();
    $("evaluationId").value = "";
}

$("evaluationCancel").addEventListener("click", resetEvaluationForm);

// ==============================
// EDIT AND DELETE ACTIONS
// ==============================

$("studentsTable").addEventListener("click", (event) => {
    handleTableAction(event, students, "students.php", "student");
});

$("specialitiesTable").addEventListener("click", (event) => {
    handleTableAction(event, specialities, "specialities.php", "speciality");
});

$("criteriaTable").addEventListener("click", (event) => {
    handleTableAction(event, criteria, "criteria.php", "criterion");
});

$("evaluationsTable").addEventListener("click", (event) => {
    handleTableAction(event, evaluations, "evaluations.php", "evaluation");
});

async function handleTableAction(event, data, endpoint, type) {
    const button = event.target.closest("button[data-action]");

    if (!button) return;

    const id = Number(button.dataset.id);
    const action = button.dataset.action;
    const item = data.find(element => Number(element.id) === id);

    if (!item) return;

    if (action === "edit") {
        if (type === "student") {
            $("studentId").value = item.id;
            $("studentNumber").value = item.student_number;
            $("studentName").value = item.full_name;
            $("studentEmail").value = item.email || "";
            $("studentSave").textContent = "Update Student";
            $("studentForm").scrollIntoView({ behavior: "smooth" });
        }

        if (type === "speciality") {
            $("specialityId").value = item.id;
            $("specialityName").value = item.name;
            $("specialityDescription").value = item.description || "";
            $("specialityForm").scrollIntoView({ behavior: "smooth" });
        }

        if (type === "criterion") {
            $("criterionId").value = item.id;
            $("criterionName").value = item.name;
            $("criterionType").value = item.criterion_type;
            $("criterionWeight").value = Number(item.weight);
            $("criteriaForm").scrollIntoView({ behavior: "smooth" });
        }

        if (type === "evaluation") {
            $("evaluationId").value = item.id;
            $("evaluationStudent").value = item.student_id;
            $("evaluationSpeciality").value = item.speciality_id;
            $("evaluationCriterion").value = item.criterion_id;
            $("evaluationValue").value = item.value;
            $("evaluationForm").scrollIntoView({ behavior: "smooth" });
        }
    }

    if (action === "delete") {
        const confirmed = confirm(
            `Are you sure you want to delete this ${type}?`
        );

        if (!confirmed) return;

        try {
            await apiRequest(endpoint, "DELETE", { id });
            showMessage(`${type} deleted successfully.`);

            await loadAllData();

        } catch (error) {
            showMessage(error.message, false);
        }
    }
}

// ==============================
// START APPLICATION
// ==============================

document.addEventListener("DOMContentLoaded", loadAllData);

loadAllData();
