// =====================================================
// StudentServlet.java
// Java Servlet — handles HTTP requests for students
// Deploy to: WEB-INF/classes/ (compiled .class file)
// URL mapping: /StudentServlet  (see web.xml)
// =====================================================

import java.io.*;
import java.util.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class StudentServlet extends HttpServlet {

    // ---- Simulated in-memory "database" ----
    // In a real project, use MySQL + JDBC instead
    private static List<String[]> studentDB = new ArrayList<>(Arrays.asList(
        new String[]{"STU001", "Rahul Sharma",  "21", "Male",   "Computer Science",       "rahul@example.com",  "88"},
        new String[]{"STU002", "Priya Patel",   "20", "Female", "Information Technology", "priya@example.com",  "92"},
        new String[]{"STU003", "Arjun Mehta",   "22", "Male",   "Electronics",            "arjun@example.com",  "74"}
    ));
    // Columns: [id, name, age, gender, course, email, marks]

    // ===================================================
    //  doGet — Handles: GET /StudentServlet?action=view
    // ===================================================
    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html;charset=UTF-8");
        PrintWriter out = response.getWriter();

        String action = request.getParameter("action");

        if ("view".equals(action)) {
            // Forward to JSP for rendering
            request.setAttribute("students", studentDB);
            RequestDispatcher rd = request.getRequestDispatcher("/view_students.jsp");
            rd.forward(request, response);

        } else if ("delete".equals(action)) {
            String idToDelete = request.getParameter("id");
            studentDB.removeIf(s -> s[0].equals(idToDelete));
            response.sendRedirect("StudentServlet?action=view");

        } else {
            // Default: show form
            RequestDispatcher rd = request.getRequestDispatcher("/add_student.jsp");
            rd.forward(request, response);
        }
    }

    // ===================================================
    //  doPost — Handles: POST /StudentServlet
    //  Called when the HTML form is submitted
    // ===================================================
    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        // 1. Read form parameters
        String id     = request.getParameter("studentId");
        String name   = request.getParameter("studentName");
        String age    = request.getParameter("studentAge");
        String gender = request.getParameter("studentGender");
        String course = request.getParameter("studentCourse");
        String email  = request.getParameter("studentEmail");
        String marks  = request.getParameter("studentMarks");

        // 2. Basic validation
        if (id == null || id.isEmpty() || name == null || name.isEmpty()) {
            request.setAttribute("error", "Student ID and Name are required!");
            RequestDispatcher rd = request.getRequestDispatcher("/add_student.jsp");
            rd.forward(request, response);
            return;
        }

        // 3. Check for duplicate ID
        boolean exists = studentDB.stream().anyMatch(s -> s[0].equals(id));
        if (exists) {
            request.setAttribute("error", "Student ID already exists!");
            RequestDispatcher rd = request.getRequestDispatcher("/add_student.jsp");
            rd.forward(request, response);
            return;
        }

        // 4. Add to "database"
        // In real project:
        //   Connection con = DriverManager.getConnection(DB_URL, USER, PASS);
        //   PreparedStatement ps = con.prepareStatement(
        //       "INSERT INTO students(id,name,age,gender,course,email,marks) VALUES(?,?,?,?,?,?,?)");
        //   ps.setString(1, id); ... ps.executeUpdate(); con.close();
        studentDB.add(new String[]{id, name, age, gender, course, email, marks != null ? marks : "0"});

        // 5. Redirect to view page
        response.sendRedirect("StudentServlet?action=view");
    }
}

/*
 * =====================================================
 * web.xml  (Servlet Deployment Descriptor)
 * Place this file at: WEB-INF/web.xml
 * =====================================================
 *
 * <?xml version="1.0" encoding="UTF-8"?>
 * <web-app xmlns="http://xmlns.jcp.org/xml/ns/javaee" version="3.1">
 *
 *   <servlet>
 *     <servlet-name>StudentServlet</servlet-name>
 *     <servlet-class>StudentServlet</servlet-class>
 *   </servlet>
 *
 *   <servlet-mapping>
 *     <servlet-name>StudentServlet</servlet-name>
 *     <url-pattern>/StudentServlet</url-pattern>
 *   </servlet-mapping>
 *
 *   <welcome-file-list>
 *     <welcome-file>index.html</welcome-file>
 *   </welcome-file-list>
 *
 * </web-app>
 *
 * =====================================================
 * HOW TO RUN (Apache Tomcat):
 *   1. Install Apache Tomcat (tomcat.apache.org)
 *   2. Copy this project to: webapps/StudentManagement/
 *   3. Compile: javac -cp tomcat/lib/servlet-api.jar StudentServlet.java
 *   4. Place StudentServlet.class in WEB-INF/classes/
 *   5. Start Tomcat: bin/startup.sh (Linux) or startup.bat (Windows)
 *   6. Open: http://localhost:8080/StudentManagement/
 * =====================================================
 */
