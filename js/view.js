// ============================================
// view.js — View / Edit / Delete Logic
// ============================================

let allStudents = [];

window.onload = function () {
  allStudents = getStudents();
  renderTable(allStudents);
};

// ---------- RENDER TABLE ----------
function renderTable(students) {
  const tbody = document.getElementById('studentBody');
  const noData = document.getElementById('no-data');
  const count = document.getElementById('recordCount');
  const wrapper = document.querySelector('.table-wrapper');

  count.textContent = `${students.length} record(s) found`;

  if (students.length === 0) {
    noData.classList.remove('hidden');
    wrapper.style.display = 'none';
    document.getElementById('summaryBar').innerHTML = '';
    return;
  }

  noData.classList.add('hidden');
  wrapper.style.display = 'block';

  tbody.innerHTML = '';
  students.forEach((s, idx) => {
    const grade = s.marks !== null ? getGrade(s.marks) : '—';
    const gradeClass = grade !== '—' ? `grade-${grade.replace('+','A')}` : '';

    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${idx + 1}</td>
      <td><strong>${s.id}</strong></td>
      <td>${s.name}</td>
      <td>${s.age}</td>
      <td>${s.gender}</td>
      <td>${s.course}</td>
      <td style="color:var(--muted);font-size:0.82rem">${s.email}</td>
      <td>${s.marks !== null ? s.marks : '—'}</td>
      <td><span class="grade-badge ${gradeClass}">${grade}</span></td>
      <td>
        <div class="action-btns">
          <button class="btn-edit" onclick="openEdit(${getOriginalIndex(s)})">✏️ Edit</button>
          <button class="btn-del" onclick="deleteStudent(${getOriginalIndex(s)})">🗑</button>
        </div>
      </td>
    `;
    tbody.appendChild(row);
  });

  renderSummary(students);
}

function getOriginalIndex(student) {
  return allStudents.findIndex(s => s.id === student.id);
}

// ---------- FILTER / SEARCH ----------
function filterStudents() {
  const search = document.getElementById('searchInput').value.toLowerCase();
  const course = document.getElementById('courseFilter').value;

  const filtered = allStudents.filter(s => {
    const matchSearch = s.name.toLowerCase().includes(search) || s.id.toLowerCase().includes(search);
    const matchCourse = !course || s.course === course;
    return matchSearch && matchCourse;
  });

  renderTable(filtered);
}

// ---------- DELETE ----------
function deleteStudent(index) {
  if (!confirm('Delete this student record?')) return;
  allStudents.splice(index, 1);
  saveStudents(allStudents);
  filterStudents();
  updateHomeStats();
}

// ---------- CLEAR ALL ----------
function clearAllStudents() {
  if (!confirm('Delete ALL student records? This cannot be undone!')) return;
  localStorage.removeItem('students');
  allStudents = [];
  renderTable([]);
  updateHomeStats();
}

// ---------- EDIT MODAL ----------
function openEdit(index) {
  const s = allStudents[index];
  document.getElementById('editIndex').value = index;
  document.getElementById('editName').value  = s.name;
  document.getElementById('editAge').value   = s.age;
  document.getElementById('editGender').value = s.gender;
  document.getElementById('editCourse').value = s.course;
  document.getElementById('editMarks').value  = s.marks !== null ? s.marks : '';
  document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('editModal').classList.add('hidden');
}

function saveEdit() {
  const idx = parseInt(document.getElementById('editIndex').value);
  allStudents[idx].name   = document.getElementById('editName').value.trim();
  allStudents[idx].age    = parseInt(document.getElementById('editAge').value);
  allStudents[idx].gender = document.getElementById('editGender').value;
  allStudents[idx].course = document.getElementById('editCourse').value;
  const m = document.getElementById('editMarks').value;
  allStudents[idx].marks  = m !== '' ? parseInt(m) : null;

  saveStudents(allStudents);
  closeModal();
  filterStudents();
}

// ---------- SUMMARY BAR ----------
function renderSummary(students) {
  if (students.length === 0) {
    document.getElementById('summaryBar').innerHTML = '';
    return;
  }

  const withMarks = students.filter(s => s.marks !== null);
  const avg = withMarks.length
    ? (withMarks.reduce((a, s) => a + s.marks, 0) / withMarks.length).toFixed(1)
    : 'N/A';
  const topperObj = withMarks.length
    ? withMarks.reduce((a, b) => a.marks > b.marks ? a : b)
    : null;

  const courses = {};
  students.forEach(s => { courses[s.course] = (courses[s.course] || 0) + 1; });
  const topCourse = Object.entries(courses).sort((a,b) => b[1]-a[1])[0];

  document.getElementById('summaryBar').innerHTML = `
    <div class="summary-item">📊 Average Marks: <strong>${avg}</strong></div>
    ${topperObj ? `<div class="summary-item">🏆 Topper: <strong>${topperObj.name} (${topperObj.marks})</strong></div>` : ''}
    ${topCourse ? `<div class="summary-item">📚 Top Course: <strong>${topCourse[0]} (${topCourse[1]})</strong></div>` : ''}
    <div class="summary-item">👥 Total: <strong>${students.length}</strong></div>
  `;
}
