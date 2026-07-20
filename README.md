# 🎓 EduTrack — Student Management System

## Mini Project | HTML + CSS + JavaScript + JSP + Servlet + PHP

---

## 📁 PROJECT STRUCTURE

```
StudentManagement/
│
├── index.html              ← HOME PAGE (HTML + CSS + JS)
├── add_student.html        ← ADD STUDENT FORM (HTML + JS)
├── view_students.html      ← VIEW / EDIT / DELETE (HTML + JS)
│
├── add_student.jsp         ← ADD STUDENT (JSP — Java)
├── view_students.jsp       ← VIEW STUDENTS (JSP — Java)
│
├── css/
│   └── style.css           ← All styles (dark theme)
│
├── js/
│   ├── app.js              ← Shared utilities (grade, localStorage)
│   ├── form.js             ← Add student form logic (JS)
│   └── view.js             ← Table, search, edit, delete (JS)
│
├── WEB-INF/
│   ├── web.xml             ← Servlet deployment descriptor
│   └── classes/
│       └── StudentServlet.java  ← Java Servlet (backend)
│
└── php/
    └── students.php        ← PHP page (add + view students)
```

---

## 🚀 HOW TO RUN

### ✅ Part 1: HTML + CSS + JavaScript (No Server Needed)

1. Open `index.html` directly in any browser
2. Navigate using the navbar:
   - **Add Student** → Fill form → Click Save
   - **View Students** → See table, edit, delete, search
3. Data is stored in **browser localStorage** (no server required)

---

### ☕ Part 2: JSP + Servlet (Requires Apache Tomcat)

1. Install [Apache Tomcat](https://tomcat.apache.org/) (v9 or v10)
2. Copy this entire folder to: `tomcat/webapps/StudentManagement/`
3. Compile the Servlet:
   ```bash
   javac -cp tomcat/lib/servlet-api.jar WEB-INF/classes/StudentServlet.java -d WEB-INF/classes/
   ```
4. Start Tomcat:
   - Windows: `bin/startup.bat`
   - Linux/Mac: `bin/startup.sh`
5. Open browser: `http://localhost:8080/StudentManagement/`
6. JSP pages:
   - `http://localhost:8080/StudentManagement/add_student.jsp`
   - `http://localhost:8080/StudentManagement/view_students.jsp`
   - `http://localhost:8080/StudentManagement/StudentServlet?action=view`

---

### 🐘 Part 3: PHP (Requires XAMPP / WAMP / LAMP)

1. Install [XAMPP](https://www.apachefriends.org/) (includes Apache + PHP)
2. Copy project to: `xampp/htdocs/StudentManagement/`
3. Start XAMPP → Start **Apache**
4. Open browser: `http://localhost/StudentManagement/php/students.php`

---

## 🛠️ TECHNOLOGIES EXPLAINED

| Technology     | File                                                   | Purpose                              |
| -------------- | ------------------------------------------------------ | ------------------------------------ |
| **HTML5**      | `index.html`, `add_student.html`, `view_students.html` | Structure & Forms                    |
| **CSS3**       | `css/style.css`                                        | Dark theme, layout, responsive       |
| **JavaScript** | `js/app.js`, `js/form.js`, `js/view.js`                | Client-side logic, localStorage      |
| **JSP**        | `add_student.jsp`, `view_students.jsp`                 | Server-side Java HTML rendering      |
| **Servlet**    | `WEB-INF/classes/StudentServlet.java`                  | Java backend, handles GET/POST       |
| **PHP**        | `php/students.php`                                     | Server-side scripting, form handling |

---

## ✨ FEATURES

- ➕ Add students with full validation
- 📊 View all students in a table
- ✏️ Edit student records (modal popup)
- 🗑️ Delete individual or all records
- 🔍 Search by name or ID
- 🎓 Automatic grade calculation (A+, A, B, C, D, F)
- 📱 Responsive design (mobile-friendly)
- 🌙 Dark theme throughout

---

## 📝 HOW TO EXPLAIN IN VIVA

1. **HTML** → Structure of the web pages, forms with input fields
2. **CSS** → Dark theme, grid layout, animations, responsive design
3. **JavaScript** → Form validation, localStorage, dynamic table rendering
4. **JSP** → Java code embedded in HTML with `<% %>` tags, runs on Tomcat server
5. **Servlet** → Pure Java class handling HTTP requests (doGet/doPost), URL mapping in web.xml
6. **PHP** → Server-side scripting, `$_POST` for form data, `foreach` for loops, runs on Apache

---
