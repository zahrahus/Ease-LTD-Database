
<?php

// Connecting to the Oracle database
putenv("ORACLE_SID=teaching");
$Connection = oci_connect("y4i68", "y4i68");

if (!$Connection) {
    $error = oci_error();
    die("Database connection failed: " . $error['message']);
}

// Get the search term entered by the user
$searchTerm = trim($_GET['search'] ?? '');

// SQL query to retrieve employee information
$sql = "SELECT
            EMPLOYEE.employeeID,
            EMPLOYEE.employeeName,
            EMPLOYEE.jobTitle,
            EMPLOYEE.telephoneNumber,
            EMPLOYEE.branchID,
            BRANCH.city
        FROM EMPLOYEE
        LEFT JOIN BRANCH
        ON EMPLOYEE.branchID = BRANCH.branchID";

// Add search conditions
if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(EMPLOYEE.employeeID) = :searchID
              OR LOWER(EMPLOYEE.employeeName) LIKE LOWER(:searchName)";
}

$sql .= " ORDER BY EMPLOYEE.employeeID";

// Parse the SQL query
$Statement = oci_parse($Connection, $sql);

// Bind the search values
if ($searchTerm !== '') {
    $searchID = $searchTerm;
    $searchName = '%' . $searchTerm . '%';

    oci_bind_by_name($Statement, ':searchID', $searchID);
    oci_bind_by_name($Statement, ':searchName', $searchName);
}

// Execute the SQL query
oci_execute($Statement);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASE Ltd - Employees</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>EASE Ltd</h1>
        <p>Room Booking Management System</p>

        <nav class="navigation">
            <a href="index.php">Home</a>
            <a href="branches.php">Branches</a>
            <a href="rooms.php">Rooms</a>
            <a href="customers.php">Customers</a>
            <a href="employees.php" class="active">Employees</a>
            <a href="bookings.php">Standard Bookings</a>
            <a href="executive_bookings.php">Executive Bookings</a>
            <a href="suppliers.php">Suppliers</a>
            <a href="products.php">Products</a>
        </nav>
    </header>

    <main>

        <h2>Our Employees</h2>

        <p>View employee details and the branches they work at.</p>

        <!-- Search form -->
        <form method="GET" action="employees.php">

            <label for="search">Search by Employee ID or Employee Name:</label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
                placeholder="Enter employee ID or name">

            <button type="submit">Search</button>

            <a href="employees.php">Show All Employees</a>

        </form>

        <table border="1">

            <tr>
                <th>Employee ID</th>
                <th>Employee Name</th>
                <th>Job Title</th>
                <th>Telephone Number</th>
                <th>Branch ID</th>
                <th>Branch City</th>
            </tr>

            <?php

            // Track whether any employees were found
            $found = false;

            // Display employee records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['EMPLOYEEID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['EMPLOYEENAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['JOBTITLE']) . "</td>";
                echo "<td>" . htmlspecialchars($row['TELEPHONENUMBER']) . "</td>";
                echo "<td>" . htmlspecialchars($row['BRANCHID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CITY'] ?? '') . "</td>";

                echo "</tr>";
            }

            // Display a message if no employees were found
            if (!$found) {
                echo "<tr><td colspan='6'>No employees found.</td></tr>";
            }

            ?>

        </table>

    </main>

    <footer>
        <p>&copy; 2026 EASE Ltd</p>
    </footer>

</body>
</html>

<?php

// Close the database connection
oci_free_statement($Statement);
oci_close($Connection);

?>
