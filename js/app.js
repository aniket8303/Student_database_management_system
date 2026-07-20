// ============================================
// app.js — Shared Utilities
// Student Management System
// ============================================

// ---------- GRADE CALCULATOR ----------
function getGrade(marks) {
  if (marks >= 90) return 'A+';
  if (marks >= 80) return 'A';
  if (marks >= 70) return 'B';
  if (marks >= 60) return 'C';
  if (marks >= 50) return 'D';
  return 'F';
}

// ---------- STUDENT DATA (localStorage) ----------
function getStudents() {
  return JSON.parse(localStorage.getItem('students') || '[]');
}

function saveStudents(students) {
  localStorage.setItem('students', JSON.stringify(students));
}

// ---------- UPDATE HOME STAT ----------
function updateHomeStats() {
  const el = document.getElementById('totalCount');
  if (el) {
    el.textContent = getStudents().length;
  }
}

// Run on every page
updateHomeStats();

// ---------- LOAD SAMPLE DATA ----------
function loadSampleData() {
  const existing = getStudents();
  if (existing.length > 0) return; // Don't overwrite

  const sample = [
    { id: 'STU001', name: 'Rahul Sharma', age: 21, gender: 'Male', course: 'Computer Science', email: 'rahul@example.com', marks: 88 },
    { id: 'STU002', name: 'Priya Patel', age: 20, gender: 'Female', course: 'Information Technology', email: 'priya@example.com', marks: 92 },
    { id: 'STU003', name: 'Arjun Mehta', age: 22, gender: 'Male', course: 'Electronics', email: 'arjun@example.com', marks: 74 },
    { id: 'STU004', name: 'Sneha Verma', age: 21, gender: 'Female', course: 'Computer Science', email: 'sneha@example.com', marks: 56 },
    { id: 'STU005', name: 'Vikram Rao', age: 23, gender: 'Male', course: 'Mechanical', email: 'vikram@example.com', marks: 63 },
  ];
  saveStudents(sample);
}

// Load sample data when page first opens
loadSampleData();
updateHomeStats();
