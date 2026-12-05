const API_BASE = "../backend/api";
const USE_MOCK_DATA = false;

const MOCK_STUDENTS = [
  { id: 1, student_number: "20261001", full_name: "Amina Benali" },
  { id: 2, student_number: "20261002", full_name: "Yacine Mansouri" },
  { id: 3, student_number: "20261003", full_name: "Sara Boudiaf" },
  { id: 4, student_number: "20261004", full_name: "Riadh Khelifi" },
  { id: 5, student_number: "20261005", full_name: "Meriem Zidane" }
];

const MOCK_RESULTS_BY_STUDENT = {
  1: {
    success: true,
    student: { id: 1, student_number: "20261001", full_name: "Amina Benali" },
    recommendation: { speciality: "Artificial Intelligence", score: 0.842 },
    ranking: [
      { speciality: "Artificial Intelligence", score: 0.842 },
      { speciality: "Data Science", score: 0.715 },
      { speciality: "Information Systems and Software Engineering", score: 0.560 },
      { speciality: "Cybersecurity", score: 0.410 }
    ]
  },
  2: {
    success: true,
    student: { id: 2, student_number: "20261002", full_name: "Yacine Mansouri" },
    recommendation: { speciality: "Cybersecurity", score: 0.865 },
    ranking: [
      { speciality: "Cybersecurity", score: 0.865 },
      { speciality: "Information Systems and Software Engineering", score: 0.590 },
      { speciality: "Artificial Intelligence", score: 0.445 },
      { speciality: "Data Science", score: 0.390 }
    ]
  },
  3: {
    success: true,
    student: { id: 3, student_number: "20261003", full_name: "Sara Boudiaf" },
    recommendation: { speciality: "Data Science", score: 0.878 },
    ranking: [
      { speciality: "Data Science", score: 0.878 },
      { speciality: "Artificial Intelligence", score: 0.650 },
      { speciality: "Information Systems and Software Engineering", score: 0.510 },
      { speciality: "Cybersecurity", score: 0.340 }
    ]
  },
  4: {
    success: true,
    student: { id: 4, student_number: "20261004", full_name: "Riadh Khelifi" },
    recommendation: { speciality: "Information Systems and Software Engineering", score: 0.890 },
    ranking: [
      { speciality: "Information Systems and Software Engineering", score: 0.890 },
      { speciality: "Cybersecurity", score: 0.540 },
      { speciality: "Artificial Intelligence", score: 0.380 },
      { speciality: "Data Science", score: 0.355 }
    ]
  },
  5: {
    success: true,
    student: { id: 5, student_number: "20261005", full_name: "Meriem Zidane" },
    recommendation: { speciality: "Artificial Intelligence", score: 0.720 },
    ranking: [
      { speciality: "Artificial Intelligence", score: 0.720 },
      { speciality: "Cybersecurity", score: 0.720 },
      { speciality: "Information Systems and Software Engineering", score: 0.530 },
      { speciality: "Data Science", score: 0.460 }
    ]
  }
};

function setStatus(el, message, isError = false) {
  if (!el) return;

  el.textContent = message;
  el.classList.remove("hidden", "error");

  if (isError) {
    el.classList.add("error");
  }
}

function hideStatus(el) {
  if (!el) return;

  el.classList.add("hidden");
  el.textContent = "";
}

async function fetchStudentsList() {
  if (USE_MOCK_DATA) {
    return MOCK_STUDENTS;
  }

  const response = await fetch(`${API_BASE}/students.php`);

  if (!response.ok) {
    throw new Error("Failed to load students list.");
  }

  const data = await response.json();

  if (Array.isArray(data)) return data;
  if (Array.isArray(data.students)) return data.students;

  throw new Error("Invalid students response format.");
}

async function fetchStudentResults(studentId) {
  if (USE_MOCK_DATA) {
    const mock = MOCK_RESULTS_BY_STUDENT[Number(studentId)];

    if (!mock) {
      throw new Error("No results found for the selected student.");
    }

    return mock;
  }

  const response = await fetch(
    `${API_BASE}/results.php?student_id=${encodeURIComponent(studentId)}`
  );

  if (!response.ok) {
    throw new Error("Failed to load student results.");
  }

  const data = await response.json();

  if (!data || data.success === false) {
    throw new Error(data?.message || "No results found.");
  }

  return data;
}

async function initDashboard() {
  const selectEl = document.getElementById("studentSelect");
  const formEl = document.getElementById("studentSelectForm");
  const statusEl = document.getElementById("dashboardStatus");
  const countEl = document.getElementById("studentsCount");

  setStatus(statusEl, "Loading students...");

  try {
    const students = await fetchStudentsList();

    if (countEl) {
      countEl.textContent = String(students.length);
    }

    if (!students.length) {
      setStatus(statusEl, "No students available.", true);
      return;
    }

    students.forEach((student) => {
      const option = document.createElement("option");

      option.value = student.id;
      option.textContent = `${student.full_name} (${student.student_number || "ID " + student.id})`;

      selectEl.appendChild(option);
    });

    hideStatus(statusEl);

  } catch (err) {
    setStatus(statusEl, err.message || "Error loading students.", true);
  }

  formEl.addEventListener("submit", (event) => {
    event.preventDefault();

    const studentId = selectEl.value;

    if (!studentId) {
      setStatus(statusEl, "Please select a student first.", true);
      return;
    }

    window.location.href = `results.html?student_id=${encodeURIComponent(studentId)}`;
  });
}

function renderChart(ranking) {
  const chartEl = document.getElementById("barChart");

  chartEl.innerHTML = "";

  const maxScore = Math.max(
    ...ranking.map((item) => Number(item.score) || 0),
    1
  );

  ranking.forEach((item) => {
    const scoreNum = Number(item.score) || 0;

    const widthPct = Math.max(
      0,
      Math.min(100, (scoreNum / maxScore) * 100)
    );

    const row = document.createElement("div");
    row.className = "bar-row";

    const label = document.createElement("div");
    label.className = "bar-label";
    label.textContent = item.speciality;

    const track = document.createElement("div");
    track.className = "bar-track";

    const fill = document.createElement("div");
    fill.className = "bar-fill";
    fill.style.width = `${widthPct}%`;

    track.appendChild(fill);

    const val = document.createElement("div");
    val.className = "bar-value";
    val.textContent = scoreNum.toFixed(3);

    row.appendChild(label);
    row.appendChild(track);
    row.appendChild(val);

    chartEl.appendChild(row);
  });
}

async function initResults() {
  const statusEl = document.getElementById("resultsStatus");
  const contentEl = document.getElementById("resultsContent");
  const studentInfoEl = document.getElementById("studentInfo");
  const recEl = document.getElementById("recommendationText");
  const tbodyEl = document.getElementById("rankingBody");

  const params = new URLSearchParams(window.location.search);
  const studentId = params.get("student_id");

  if (!studentId) {
    setStatus(
      statusEl,
      "No student selected. Please go back to the dashboard and choose a student.",
      true
    );
    return;
  }

  setStatus(statusEl, "Loading results...");

  try {
    const data = await fetchStudentResults(studentId);

    const ranking = Array.isArray(data.ranking) ? data.ranking : [];

    if (!ranking.length) {
      setStatus(statusEl, "No results found for this student.", true);
      return;
    }

    const studentName = data.student?.full_name || `Student #${studentId}`;

    const studentNum = data.student?.student_number
      ? ` (${data.student.student_number})`
      : "";

    studentInfoEl.textContent = `${studentName}${studentNum}`;

    const topScore = Number(ranking[0].score);

    const tiedSpecialities = ranking
      .filter((item) => Math.abs(Number(item.score) - topScore) < 1e-6)
      .map((item) => item.speciality);

    if (tiedSpecialities.length > 1) {
      recEl.textContent =
        `Tie detected between: ${tiedSpecialities.join(" & ")} (Score: ${topScore.toFixed(3)})`;

    } else if (data.recommendation) {
      recEl.textContent =
        `${data.recommendation.speciality} — Score: ${Number(data.recommendation.score).toFixed(3)}`;

    } else {
      recEl.textContent =
        `${ranking[0].speciality} — Score: ${topScore.toFixed(3)}`;
    }

    tbodyEl.innerHTML = "";

    ranking.forEach((item, index) => {
      const tr = document.createElement("tr");

      const tdRank = document.createElement("td");
      tdRank.textContent = String(index + 1);

      const tdSpec = document.createElement("td");
      tdSpec.textContent = item.speciality;

      const tdScore = document.createElement("td");
      tdScore.textContent = Number(item.score).toFixed(3);

      tr.appendChild(tdRank);
      tr.appendChild(tdSpec);
      tr.appendChild(tdScore);

      tbodyEl.appendChild(tr);
    });

    renderChart(ranking);

    hideStatus(statusEl);
    contentEl.classList.remove("hidden");

  } catch (err) {
    setStatus(statusEl, err.message || "Failed to load results.", true);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const page = document.body.dataset.page;

  if (page === "dashboard") {
    initDashboard();
  } else if (page === "results") {
    initResults();
  }
});
