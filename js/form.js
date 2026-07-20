// ============================================
// form.js — Add Student Logic
// ============================================

// Live preview update on every input
document.querySelectorAll('input, select').forEach(el => {
  el.addEventListener('input', updatePreview);
});

function updatePreview() {
  const name = document.getElementById('studentName').value.trim();
  const id   = document.getElementById('studentId').value.trim();
  const age  = document.getElementById('studentAge').value;
  const gen  = document.getElementById('studentGender').value;
  const crs  = document.getElementById('studentCourse').value;
  const em   = document.getElementById('studentEmail').value.trim();
  const mks  = document.getElementById('studentMarks').value;

  document.getElementById('pId').textContent     = id   || '—';
  document.getElementById('pName').textContent   = name || '—';
  document.getElementById('pAge').textContent    = age  || '—';
  document.getElementById('pGender').textContent = gen  || '—';
  document.getElementById('pCourse').textContent = crs  || '—';
  document.getElementById('pEmail').textContent  = em   || '—';
  document.getElementById('pMarks').textContent  = mks !== '' ? mks : '—';

  // Grade preview
  if (mks !== '') {
    document.getElementById('pGrade').textContent = getGrade(parseInt(mks));
  } else {
    document.getElementById('pGrade').textContent = '—';
  }

  // Avatar initial
  const avatar = document.getElementById('previewAvatar');
  avatar.textContent = name ? name.charAt(0).toUpperCase() : '?';
}

// ---------- ADD STUDENT ----------
function addStudent() {
  const id     = document.getElementById('studentId').value.trim();
  const name   = document.getElementById('studentName').value.trim();
  const age    = document.getElementById('studentAge').value;
  const gender = document.getElementById('studentGender').value;
  const course = document.getElementById('studentCourse').value;
  const email  = document.getElementById('studentEmail').value.trim();
  const marks  = document.getElementById('studentMarks').value;

  // Validation
  if (!id || !name || !age || !gender || !course || !email) {
    showMsg('⚠️ Please fill in all required fields!', 'error');
    return;
  }

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showMsg('⚠️ Please enter a valid email address!', 'error');
    return;
  }

  const students = getStudents();

  // Duplicate ID check
  if (students.find(s => s.id === id)) {
    showMsg('⚠️ Student ID already exists! Use a unique ID.', 'error');
    return;
  }

  const newStudent = {
    id, name,
    age: parseInt(age),
    gender, course, email,
    marks: marks !== '' ? parseInt(marks) : null
  };

  students.push(newStudent);
  saveStudents(students);
  updateHomeStats();

  showMsg('✅ Student added successfully!', 'success');
  resetForm();
  updatePreview();
}

// ---------- RESET FORM ----------
function resetForm() {
  ['studentId','studentName','studentAge','studentEmail','studentMarks'].forEach(id => {
    document.getElementById(id).value = '';
  });
  document.getElementById('studentGender').value = '';
  document.getElementById('studentCourse').value = '';
  updatePreview();
}

// ---------- MSG BOX ----------
function showMsg(text, type) {
  const box = document.getElementById('msg-box');
  box.textContent = text;
  box.className = `msg-box ${type}`;
  box.classList.remove('hidden');
  setTimeout(() => box.classList.add('hidden'), 3500);
}
