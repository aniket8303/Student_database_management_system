<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.util.*" %>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Add Student - JSP | EduTrack</title>
  <style>
    /* Same theme variables */
    :root {
      --bg: #0d0f1a; --card: #151829; --accent: #6c63ff;
      --text: #e8eaf6; --muted: #8892b0; --border: rgba(108,99,255,0.2);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; padding:2rem; }
    h1 { font-size:2rem; color:var(--accent); margin-bottom:0.5rem; }
    p.sub { color:var(--muted); margin-bottom:2rem; }
    .tech-tag {
      display:inline-block; background:rgba(255,120,0,0.15);
      color:#ff7800; border:1px solid rgba(255,120,0,0.3);
      border-radius:50px; font-size:0.78rem; padding:3px 12px;
      font-weight:700; letter-spacing:1px; text-transform:uppercase;
      margin-bottom:1.5rem;
    }
    form {
      background:var(--card); border:1px solid var(--border);
      border-radius:16px; padding:2rem; max-width:550px;
    }
    .fg { margin-bottom:1.2rem; }
    label { display:block; font-size:0.82rem; font-weight:600; color:var(--muted);
            text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.4rem; }
    input, select {
      width:100%; background:#1a1e35; border:1.5px solid var(--border);
      border-radius:8px; padding:0.7rem 1rem; color:var(--text); font-size:0.95rem;
    }
    input:focus, select:focus { outline:none; border-color:var(--accent); }
    .row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    button {
      background:linear-gradient(135deg,#6c63ff,#8b80ff); color:#fff;
      padding:0.75rem 2rem; border:none; border-radius:8px;
      font-weight:700; font-size:0.95rem; cursor:pointer; margin-top:0.5rem;
    }
    .msg {
      background:rgba(67,233,123,0.15); color:#43e97b;
      border:1px solid rgba(67,233,123,0.3);
      border-radius:8px; padding:0.8rem 1rem; margin-bottom:1.5rem; max-width:550px;
    }
    .back { color:var(--accent); text-decoration:none; font-size:0.9rem; margin-top:1rem; display:inline-block; }
    .explain {
      max-width:550px; background:#151829; border:1px solid var(--border);
      border-radius:12px; padding:1.2rem; margin-top:2rem; font-size:0.85rem; color:var(--muted);
    }
    .explain h3 { color:var(--text); margin-bottom:0.5rem; }
    code { background:#1a1e35; border-radius:4px; padding:2px 6px; font-size:0.82rem; color:#ff7800; }
  </style>
</head>
<body>

<span class="tech-tag">☕ JSP Page</span>
<h1>Add Student — JSP</h1>
<p class="sub">This page is handled by a <strong>Java Server Page (JSP)</strong>. Form data is processed on the Java server side.</p>

<%
  /* =============================================
     JSP SERVER-SIDE PROCESSING
     This block runs on the Java/Tomcat server
     ============================================= */
  String successMsg = "";
  String studentId   = request.getParameter("studentId");
  String studentName = request.getParameter("studentName");
  String studentAge  = request.getParameter("studentAge");
  String studentCourse = request.getParameter("studentCourse");
  String studentEmail  = request.getParameter("studentEmail");

  // Process only on POST request
  if ("POST".equals(request.getMethod()) && studentName != null && !studentName.isEmpty()) {
    // In a real app: save to database using JDBC
    // Example:
    //   Connection con = DriverManager.getConnection(DB_URL, USER, PASS);
    //   PreparedStatement ps = con.prepareStatement("INSERT INTO students VALUES(?,?,?,?,?)");
    //   ps.setString(1, studentId); ps.setString(2, studentName); ...
    //   ps.executeUpdate();

    // Store in session for demo
    @SuppressWarnings("unchecked")
    java.util.List<String[]> studentList =
        (java.util.List<String[]>) session.getAttribute("studentList");
    if (studentList == null) {
      studentList = new java.util.ArrayList<>();
    }
    studentList.add(new String[]{studentId, studentName, studentAge, studentCourse, studentEmail});
    session.setAttribute("studentList", studentList);

    successMsg = "✅ Student '" + studentName + "' added successfully! (Stored in session)";
  }
%>

<% if (!successMsg.isEmpty()) { %>
  <div class="msg"><%= successMsg %></div>
<% } %>

<form method="POST" action="add_student.jsp">
  <div class="fg">
    <label>Student ID *</label>
    <input type="text" name="studentId" placeholder="e.g. STU006" required/>
  </div>
  <div class="fg">
    <label>Full Name *</label>
    <input type="text" name="studentName" placeholder="e.g. Anita Singh" required/>
  </div>
  <div class="row">
    <div class="fg">
      <label>Age *</label>
      <input type="number" name="studentAge" placeholder="20" min="15" max="35" required/>
    </div>
    <div class="fg">
      <label>Course *</label>
      <select name="studentCourse" required>
        <option value="">-- Select --</option>
        <option value="Computer Science">Computer Science</option>
        <option value="Information Technology">Information Technology</option>
        <option value="Electronics">Electronics</option>
        <option value="Mechanical">Mechanical</option>
      </select>
    </div>
  </div>
  <div class="fg">
    <label>Email *</label>
    <input type="email" name="studentEmail" placeholder="student@example.com" required/>
  </div>
  <button type="submit">💾 Submit via JSP</button>
</form>

<a class="back" href="view_students.jsp">📊 View Students (JSP) →</a>

<div class="explain">
  <h3>📘 How JSP Works Here:</h3>
  <p>
    • The <code>&lt;% ... %&gt;</code> scriptlet tag runs Java code on the server.<br/>
    • <code>request.getParameter("name")</code> reads submitted form data.<br/>
    • <code>session.setAttribute()</code> stores data temporarily in session.<br/>
    • In a real app, you'd use <strong>JDBC</strong> to connect to MySQL and save records.<br/>
    • Requires <strong>Apache Tomcat</strong> server to run.
  </p>
</div>

</body>
</html>
