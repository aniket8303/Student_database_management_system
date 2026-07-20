<?php
/**
 * ==============================================
 * students.php — PHP Student Management Page
 * EduTrack Mini Project
 * Run with: XAMPP / WAMP / LAMP (PHP + Apache)
 * ==============================================
 */

// ---------- SIMULATED DATABASE (Array) ----------
// In a real project, connect to MySQL:
//   $conn = mysqli_connect("localhost", "root", "", "edutrack");
//   $result = mysqli_query($conn, "SELECT * FROM students");

$students = [
    ["id" => "STU001", "name" => "Rahul Sharma",  "age" => 21, "gender" => "Male",   "course" => "Computer Science",       "email" => "rahul@example.com",  "marks" => 88],
    ["id" => "STU002", "name" => "Priya Patel",   "age" => 20, "gender" => "Female", "course" => "Information Technology", "email" => "priya@example.com",  "marks" => 92],
    ["id" => "STU003", "name" => "Arjun Mehta",   "age" => 22, "gender" => "Male",   "course" => "Electronics",            "email" => "arjun@example.com",  "marks" => 74],
    ["id" => "STU004", "name" => "Sneha Verma",   "age" => 21, "gender" => "Female", "course" => "Computer Science",       "email" => "sneha@example.com",  "marks" => 56],
    ["id" => "STU005", "name" => "Vikram Rao",    "age" => 23, "gender" => "Male",   "course" => "Mechanical",             "email" => "vikram@example.com", "marks" => 63],
];

// ---------- HANDLE FORM SUBMISSION (POST) ----------
$successMsg = "";
$errorMsg   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["studentName"])) {
    $newStudent = [
        "id"     => htmlspecialchars(trim($_POST["studentId"]   ?? "")),
        "name"   => htmlspecialchars(trim($_POST["studentName"] ?? "")),
        "age"    => (int)($_POST["studentAge"] ?? 0),
        "gender" => htmlspecialchars($_POST["studentGender"] ?? ""),
        "course" => htmlspecialchars($_POST["studentCourse"] ?? ""),
        "email"  => htmlspecialchars(trim($_POST["studentEmail"] ?? "")),
        "marks"  => (int)($_POST["studentMarks"] ?? 0),
    ];

    if (empty($newStudent["id"]) || empty($newStudent["name"])) {
        $errorMsg = "⚠️ Student ID and Name are required!";
    } else {
        // Check duplicate
        $isDuplicate = false;
        foreach ($students as $s) {
            if ($s["id"] === $newStudent["id"]) { $isDuplicate = true; break; }
        }

        if ($isDuplicate) {
            $errorMsg = "⚠️ Student ID '{$newStudent['id']}' already exists!";
        } else {
            // In real project: INSERT INTO students VALUES(...)
            // mysqli_query($conn, "INSERT INTO students(id,name,age,gender,course,email,marks) VALUES('{$newStudent['id']}',...)");
            array_unshift($students, $newStudent);
            $successMsg = "✅ Student '{$newStudent['name']}' added successfully!";
        }
    }
}

// ---------- GRADE FUNCTION ----------
function getGrade($marks) {
    if ($marks >= 90) return "A+";
    if ($marks >= 80) return "A";
    if ($marks >= 70) return "B";
    if ($marks >= 60) return "C";
    if ($marks >= 50) return "D";
    return "F";
}

// ---------- STATS ----------
$total       = count($students);
$totalMarks  = array_sum(array_column($students, "marks"));
$avgMarks    = $total > 0 ? round($totalMarks / $total, 1) : 0;
$topper      = $total > 0 ? array_reduce($students, fn($carry, $s) => (!$carry || $s["marks"] > $carry["marks"]) ? $s : $carry) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Students PHP | EduTrack</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --bg:#0d0f1a; --card:#151829; --card2:#1a1e35;
      --accent:#6c63ff; --accent2:#ff6584; --accent3:#43e97b;
      --text:#e8eaf6; --muted:#8892b0; --border:rgba(108,99,255,0.2);
      --shadow:0 8px 32px rgba(0,0,0,0.4); --radius:14px;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; }

    /* NAV */
    nav {
      display:flex; align-items:center; justify-content:space-between;
      padding:1rem 3rem; background:rgba(21,24,41,0.95);
      border-bottom:1px solid var(--border); position:sticky; top:0; z-index:100;
    }
    .logo { font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; color:var(--accent); }
    nav ul { list-style:none; display:flex; gap:2rem; }
    nav a { text-decoration:none; color:var(--muted); font-size:0.9rem; font-weight:500; transition:color 0.2s; }
    nav a:hover, nav a.active { color:var(--accent); }

    /* PAGE */
    .page { padding:2.5rem 3rem; max-width:1200px; margin:0 auto; }
    .tech-tag {
      display:inline-block; background:rgba(100,170,255,0.15); color:#64aaff;
      border:1px solid rgba(100,170,255,0.3); border-radius:50px;
      font-size:0.78rem; padding:3px 12px; font-weight:700;
      letter-spacing:1px; text-transform:uppercase; margin-bottom:1rem;
    }
    h1 { font-family:'Syne',sans-serif; font-size:2rem; font-weight:800; margin-bottom:0.3rem; }
    .sub { color:var(--muted); margin-bottom:2rem; font-size:0.92rem; }

    /* STATS */
    .stats { display:flex; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; }
    .stat {
      background:var(--card); border:1px solid var(--border); border-radius:12px;
      padding:1rem 1.5rem; flex:1; min-width:140px;
    }
    .stat-n { font-family:'Syne',sans-serif; font-size:2rem; font-weight:800; color:var(--accent); }
    .stat-l { font-size:0.78rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.5px; }

    /* MESSAGES */
    .msg-s { background:rgba(67,233,123,0.12); color:var(--accent3); border:1px solid rgba(67,233,123,0.3); border-radius:8px; padding:0.8rem 1rem; margin-bottom:1.2rem; }
    .msg-e { background:rgba(255,101,132,0.12); color:var(--accent2); border:1px solid rgba(255,101,132,0.3); border-radius:8px; padding:0.8rem 1rem; margin-bottom:1.2rem; }

    /* FORM */
    .form-wrap { display:flex; gap:2rem; margin-bottom:2.5rem; align-items:flex-start; }
    .add-form {
      background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden;
      flex:1; max-width:500px; box-shadow:var(--shadow);
    }
    .form-head { background:linear-gradient(135deg,#6c63ff,#8b80ff); padding:1.2rem 1.5rem; }
    .form-head h3 { font-family:'Syne',sans-serif; font-size:1.1rem; font-weight:800; }
    .form-head p { font-size:0.82rem; opacity:0.85; margin-top:0.2rem; }
    .form-inner { padding:1.5rem; }
    .fg { margin-bottom:1rem; }
    label { display:block; font-size:0.8rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.35rem; }
    input, select {
      width:100%; background:var(--card2); border:1.5px solid var(--border);
      border-radius:8px; padding:0.65rem 0.9rem; color:var(--text);
      font-family:'DM Sans',sans-serif; font-size:0.9rem;
    }
    input:focus, select:focus { outline:none; border-color:var(--accent); }
    .frow { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .submit-btn {
      width:100%; background:linear-gradient(135deg,#6c63ff,#8b80ff); color:#fff;
      border:none; border-radius:8px; padding:0.75rem; font-weight:700;
      font-size:0.95rem; cursor:pointer; margin-top:0.5rem; transition:transform 0.2s;
    }
    .submit-btn:hover { transform:translateY(-1px); }

    /* TABLE */
    .table-wrap { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow-x:auto; box-shadow:var(--shadow); }
    table { width:100%; border-collapse:collapse; }
    thead tr { background:rgba(108,99,255,0.2); }
    th { padding:0.9rem 1.1rem; text-align:left; font-size:0.78rem; text-transform:uppercase; letter-spacing:0.5px; color:var(--accent); font-family:'Syne',sans-serif; white-space:nowrap; }
    td { padding:0.8rem 1.1rem; font-size:0.87rem; border-top:1px solid var(--border); }
    tbody tr:hover { background:rgba(108,99,255,0.05); }
    .g-badge { padding:3px 10px; border-radius:50px; font-size:0.78rem; font-weight:700; font-family:'Syne',sans-serif; }
    .gA { background:rgba(67,233,123,0.15); color:var(--accent3); }
    .gB { background:rgba(108,99,255,0.15); color:var(--accent); }
    .gC { background:rgba(255,220,50,0.15); color:#ffd700; }
    .gD, .gF { background:rgba(255,101,132,0.15); color:var(--accent2); }

    /* CODE BOX */
    .code-box {
      background:var(--card2); border:1px solid var(--border); border-radius:12px;
      padding:1.2rem 1.5rem; margin-top:2rem; font-size:0.83rem; color:var(--muted);
    }
    .code-box h3 { color:var(--text); margin-bottom:0.5rem; font-family:'Syne',sans-serif; }
    code { background:#0d0f1a; border-radius:4px; padding:2px 6px; font-size:0.82rem; color:#64aaff; font-family:monospace; }

    footer { text-align:center; padding:1.5rem; color:var(--muted); font-size:0.82rem; border-top:1px solid var(--border); margin-top:2rem; }
  </style>
</head>
<body>

<nav>
  <div class="logo">🎓 EduTrack</div>
  <ul>
    <li><a href="../index.html">Home</a></li>
    <li><a href="../add_student.html">Add Student</a></li>
    <li><a href="../view_students.html">View Students</a></li>
    <li><a href="students.php" class="active">PHP View</a></li>
  </ul>
</nav>

<div class="page">

  <span class="tech-tag">🐘 PHP Page</span>
  <h1>Students — PHP Backend</h1>
  <p class="sub">This page is powered by <strong>PHP (server-side scripting)</strong>. The form data is processed by PHP on the server before HTML is sent to the browser.</p>

  <!-- SUCCESS / ERROR MSG -->
  <?php if ($successMsg): ?>
    <div class="msg-s"><?= $successMsg ?></div>
  <?php elseif ($errorMsg): ?>
    <div class="msg-e"><?= $errorMsg ?></div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="stats">
    <div class="stat">
      <div class="stat-n"><?= $total ?></div>
      <div class="stat-l">Total Students</div>
    </div>
    <div class="stat">
      <div class="stat-n"><?= $avgMarks ?></div>
      <div class="stat-l">Average Marks</div>
    </div>
    <?php if ($topper): ?>
    <div class="stat">
      <div class="stat-n"><?= $topper["marks"] ?></div>
      <div class="stat-l">Topper: <?= $topper["name"] ?></div>
    </div>
    <?php endif; ?>
    <div class="stat">
      <div class="stat-n"><?= date("d M Y") ?></div>
      <div class="stat-l">Today's Date (PHP)</div>
    </div>
  </div>

  <div class="form-wrap">
    <!-- ADD STUDENT FORM -->
    <div class="add-form">
      <div class="form-head">
        <h3>➕ Add New Student (PHP)</h3>
        <p>Form submits via POST to this same PHP file</p>
      </div>
      <div class="form-inner">
        <form method="POST" action="students.php">
          <div class="fg">
            <label>Student ID *</label>
            <input type="text" name="studentId" placeholder="e.g. STU006" required maxlength="10"/>
          </div>
          <div class="fg">
            <label>Full Name *</label>
            <input type="text" name="studentName" placeholder="e.g. Anita Singh" required/>
          </div>
          <div class="frow">
            <div class="fg">
              <label>Age *</label>
              <input type="number" name="studentAge" placeholder="20" min="15" max="35" required/>
            </div>
            <div class="fg">
              <label>Gender</label>
              <select name="studentGender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>
          </div>
          <div class="fg">
            <label>Course *</label>
            <select name="studentCourse" required>
              <option value="">-- Select --</option>
              <option value="Computer Science">Computer Science</option>
              <option value="Information Technology">Information Technology</option>
              <option value="Electronics">Electronics</option>
              <option value="Mechanical">Mechanical</option>
              <option value="Civil">Civil</option>
            </select>
          </div>
          <div class="fg">
            <label>Email *</label>
            <input type="email" name="studentEmail" placeholder="student@example.com" required/>
          </div>
          <div class="fg">
            <label>Marks (out of 100)</label>
            <input type="number" name="studentMarks" placeholder="85" min="0" max="100"/>
          </div>
          <button type="submit" class="submit-btn">💾 Submit via PHP</button>
        </form>
      </div>
    </div>
  </div>

  <!-- STUDENT TABLE -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Student ID</th>
          <th>Name</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Course</th>
          <th>Email</th>
          <th>Marks</th>
          <th>Grade</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($students)): ?>
          <tr><td colspan="9" style="text-align:center;padding:2rem;color:var(--muted)">No students found.</td></tr>
        <?php else: ?>
          <?php foreach ($students as $i => $s): ?>
            <?php
              $grade = getGrade($s["marks"]);
              $cls   = match(true) {
                $grade === "A+" || $grade === "A" => "gA",
                $grade === "B"                   => "gB",
                $grade === "C"                   => "gC",
                default                          => "gD",
              };
            ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><strong><?= $s["id"] ?></strong></td>
              <td><?= $s["name"] ?></td>
              <td><?= $s["age"] ?></td>
              <td><?= $s["gender"] ?></td>
              <td><?= $s["course"] ?></td>
              <td style="color:var(--muted);font-size:0.82rem"><?= $s["email"] ?></td>
              <td><?= $s["marks"] ?></td>
              <td><span class="g-badge <?= $cls ?>"><?= $grade ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- CODE EXPLANATION -->
  <div class="code-box">
    <h3>📘 How PHP Works Here:</h3>
    <p>
      • <code>&lt;?php ... ?&gt;</code> — PHP code runs on the server, HTML is sent to the browser.<br/>
      • <code>$_POST["fieldName"]</code> — reads submitted form data on the server.<br/>
      • <code>$_SERVER["REQUEST_METHOD"]</code> — detects if the form was submitted (POST) or just visited (GET).<br/>
      • <code>foreach ($students as $s)</code> — PHP loop generates HTML table rows dynamically.<br/>
      • <code>&lt;?= $s["name"] ?&gt;</code> — shorthand to print a PHP variable inside HTML.<br/>
      • <code>date("d M Y")</code> — built-in PHP function to get today's date (server-side).<br/>
      • In a real project: Use <code>mysqli_connect()</code> to connect to MySQL database.<br/>
      • Requires <strong>XAMPP / WAMP / LAMP</strong> to run locally.
    </p>
  </div>

</div>

<footer>© 2024 EduTrack — Student Management System | Mini Project</footer>

</body>
</html>
