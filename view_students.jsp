<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.util.*" %>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>View Students - JSP | EduTrack</title>
  <style>
    :root {
      --bg: #0d0f1a; --card: #151829; --accent: #6c63ff;
      --text: #e8eaf6; --muted: #8892b0; --border: rgba(108,99,255,0.2);
      --accent2: #ff6584; --accent3: #43e97b;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; padding:2rem; }
    h1 { font-size:2rem; color:var(--accent); margin-bottom:0.5rem; }
    p.sub { color:var(--muted); margin-bottom:2rem; }
    .tech-tag {
      display:inline-block; background:rgba(255,120,0,0.15);
      color:#ff7800; border:1px solid rgba(255,120,0,0.3);
      border-radius:50px; font-size:0.78rem; padding:3px 12px;
      font-weight:700; letter-spacing:1px; text-transform:uppercase; margin-bottom:1.5rem;
    }
    table {
      width:100%; border-collapse:collapse;
      background:var(--card); border-radius:14px; overflow:hidden;
      border:1px solid var(--border); margin-bottom:1.5rem;
    }
    th {
      background:rgba(108,99,255,0.2); padding:0.9rem 1.1rem;
      text-align:left; font-size:0.8rem; text-transform:uppercase;
      letter-spacing:0.5px; color:var(--accent);
    }
    td { padding:0.8rem 1.1rem; font-size:0.88rem; border-top:1px solid var(--border); }
    tr:hover { background:rgba(108,99,255,0.05); }
    .empty { text-align:center; padding:2rem; color:var(--muted); font-size:1rem; }
    .btn-link {
      display:inline-block; background:rgba(108,99,255,0.15); color:var(--accent);
      padding:6px 14px; border-radius:6px; text-decoration:none; font-size:0.85rem; font-weight:600;
    }
    .explain {
      max-width:800px; background:#151829; border:1px solid var(--border);
      border-radius:12px; padding:1.2rem; font-size:0.85rem; color:var(--muted);
    }
    .explain h3 { color:var(--text); margin-bottom:0.5rem; }
    code { background:#1a1e35; border-radius:4px; padding:2px 6px; font-size:0.82rem; color:#ff7800; }
  </style>
</head>
<body>

<span class="tech-tag">☕ JSP Page</span>
<h1>View Students — JSP</h1>
<p class="sub">Data retrieved from the <strong>Java session</strong> object on the server.</p>

<%
  /* =============================================
     JSP: Read student list from session
     In real project, this would query a database:
       ResultSet rs = stmt.executeQuery("SELECT * FROM students");
     ============================================= */
  @SuppressWarnings("unchecked")
  java.util.List<String[]> studentList =
      (java.util.List<String[]>) session.getAttribute("studentList");

  // Seed with demo data if empty
  if (studentList == null || studentList.isEmpty()) {
    studentList = new java.util.ArrayList<>();
    studentList.add(new String[]{"STU001", "Rahul Sharma",  "21", "Computer Science",       "rahul@example.com"});
    studentList.add(new String[]{"STU002", "Priya Patel",   "20", "Information Technology", "priya@example.com"});
    studentList.add(new String[]{"STU003", "Arjun Mehta",   "22", "Electronics",            "arjun@example.com"});
    studentList.add(new String[]{"STU004", "Sneha Verma",   "21", "Computer Science",       "sneha@example.com"});
    session.setAttribute("studentList", studentList);
  }

  int total = studentList.size();
%>

<p style="margin-bottom:1rem; color:var(--muted);">
  Total Students: <strong style="color:var(--accent)"><%= total %></strong>
  &nbsp;&nbsp;
  <a class="btn-link" href="add_student.jsp">+ Add Student</a>
</p>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Student ID</th>
      <th>Name</th>
      <th>Age</th>
      <th>Course</th>
      <th>Email</th>
    </tr>
  </thead>
  <tbody>
    <%
      if (studentList.isEmpty()) {
    %>
      <tr><td colspan="6" class="empty">No students found. <a href="add_student.jsp">Add one!</a></td></tr>
    <%
      } else {
        int i = 1;
        for (String[] student : studentList) {
    %>
      <tr>
        <td><%= i++ %></td>
        <td><strong><%= student[0] %></strong></td>
        <td><%= student[1] %></td>
        <td><%= student[2] %></td>
        <td><%= student[3] %></td>
        <td style="color:var(--muted); font-size:0.82rem"><%= student[4] %></td>
      </tr>
    <%
        }
      }
    %>
  </tbody>
</table>

<div class="explain">
  <h3>📘 How JSP Displays Data:</h3>
  <p>
    • <code>&lt;%= variable %&gt;</code> — outputs a Java variable into HTML.<br/>
    • <code>&lt;% for (...) { %&gt;</code> — Java loop generates table rows dynamically.<br/>
    • In production, replace <code>session</code> with a <strong>JDBC database query</strong>.<br/>
    • JSP compiles to a Servlet on first request — subsequent requests are fast.<br/>
    • Total count <code>&lt;%= total %&gt;</code> is computed server-side before the page is sent.
  </p>
</div>

</body>
</html>
