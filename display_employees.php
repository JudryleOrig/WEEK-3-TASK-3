<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hr";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM employee_master_view ORDER BY `Employee ID`";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Employee Master View</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .table-container {
            overflow-x: auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th {
            background-color: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
            position: sticky;
            top: 0;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .location-cell {
            max-width: 300px;
            word-wrap: break-word;
        }
        .stats {
            background-color: #ecf0f1;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>🏢 HR Employee Master Database</h1>
    
    <?php
    if ($result->num_rows > 0) {
        $row_count = $result->num_rows;
        echo "<div class='stats'>Total Employees Found: $row_count</div>";
    ?>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Job Title</th>
                    <th>Employment Date</th>
                    <th>Manager Name</th>
                    <th>Department</th>
                    <th>Full Location</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Employee ID']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Job Title']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Employment Date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Manager Name'] ?? 'No Manager') . "</td>";
                    echo "<td>" . htmlspecialchars($row['Department Name'] ?? 'No Department') . "</td>";
                    echo "<td class='location-cell'>" . htmlspecialchars($row['Full Location']) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <?php 
    } else {
        echo "<p style='text-align: center; color: red;'>No results found. Make sure the view is created and data exists.</p>";
    }
    
    // Close connection
    $conn->close();
    ?>
    
    <div style="text-align: center; margin-top: 20px; color: #7f8c8d;">
        <p>Generated on: <?php echo date('F j, Y, g:i a'); ?></p>
    </div>
</body>
</html>