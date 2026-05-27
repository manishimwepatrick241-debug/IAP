const API_BASE = "http://127.0.0.1:5000";
const form = document.getElementById("salary-form");
const resultBox = document.getElementById("result");

function showResult(message, type) {
  resultBox.classList.remove("hidden", "success", "error");
  resultBox.classList.add(type);
  resultBox.textContent = message;
}

function fillSelect(name, options) {
  const select = form.elements[name];
  options.forEach((option) => {
    const node = document.createElement("option");
    node.value = option;
    node.textContent = option;
    select.appendChild(node);
  });
}

async function loadMeta() {
  try {
    const response = await fetch(`${API_BASE}/meta`);
    const data = await response.json();

    fillSelect("gender", data.accepted_values.gender || []);
    fillSelect("city", data.accepted_values.city || []);
    fillSelect("department", data.accepted_values.department || []);
    fillSelect("education_level", data.accepted_values.education_level || []);
  } catch (_error) {
    showResult("Could not load dropdown options from Flask API.", "error");
  }
}

form.addEventListener("submit", async (event) => {
  event.preventDefault();

  const formData = new FormData(form);
  const payload = {
    age: Number(formData.get("age")),
    gender: formData.get("gender"),
    city: formData.get("city"),
    department: formData.get("department"),
    education_level: formData.get("education_level"),
    years_experience: Number(formData.get("years_experience")),
    performance_score: Number(formData.get("performance_score")),
    year_hired: Number(formData.get("year_hired")),
  };

  try {
    const response = await fetch(`${API_BASE}/predict`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });

    const data = await response.json();
    if (!response.ok) {
      throw new Error(data.error || "Prediction request failed.");
    }

    showResult(
      `Predicted Salary: ${data.currency} ${data.predicted_salary_usd.toLocaleString()}`,
      "success"
    );
  } catch (error) {
    showResult(error.message, "error");
  }
});

loadMeta();
