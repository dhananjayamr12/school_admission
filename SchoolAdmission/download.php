<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Letter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
     
        h1 {
            text-align: center;
            color: #333;
            text-transform: uppercase;
            margin-bottom: 30px;
            font-size: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            font-size: 18px;
        }
        strong {
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        // Include your database connection file or establish a new connection
        include 'session.php';
        // Fetch student data from the database
        $sql_student = "SELECT * FROM student WHERE id = " . $_GET['id']; // Assuming you pass the student ID via GET parameter
        $result_student = $cn->query($sql_student);

        if ($result_student->num_rows > 0) {
            // Output student data
            while($row_student = $result_student->fetch_assoc()) {
                // Exclude uid and status from the output
                unset($row_student['uid']);
                unset($row_student['status']);

                // Output all other details
                echo "<h1>Approval Letter</h1>";
                echo "<table>";
                foreach ($row_student as $key => $value) {
                    echo "<tr><td><strong>" . ucwords(str_replace("_", " ", $key)) . "</strong></td><td>" . $value . "</td></tr>";
                }
                echo "</table>";
            }
        } else {
            echo "<p>No student found with the given ID.</p>";
        }

        // Close the database connection
        $cn->close();
        ?>
        <div class="footer">
            <p><strong>Student Approved for Admission</strong></p>
        </div>
    </div>
    <script>
        // Automatically trigger print when the page loads
        window.onload = function() {
            window.print();
        };

        // Redirect to viewenq.php when print dialog is closed or canceled
        window.onafterprint = function() {
            window.location.href = 'viewenq';
        };
    </script>
</body>
</html>
