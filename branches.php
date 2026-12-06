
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

// Retrieve branch details and count the rooms at each branch
$sql = "SELECT
            BRANCH.branchID,
            BRANCH.branchAddress,
            BRANCH.road,
            BRANCH.city,
            BRANCH.postcode,
            BRANCH.telephoneNumber,
            BRANCH.email,
            COUNT(ROOM.roomID) AS roomCount
        FROM BRANCH
        LEFT JOIN ROOM
        ON BRANCH.branchID = ROOM.branchID";

// Add search conditions
if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(BRANCH.branchID) = :searchID
              OR LOWER(BRANCH.city) LIKE LOWER(:searchCity)";
}

$sql .= " GROUP BY
            BRANCH.branchID,
            BRANCH.branchAddress,
            BRANCH.road,
            BRANCH.city,
            BRANCH.postcode,
            BRANCH.telephoneNumber,
            BRANCH.email
          ORDER BY BRANCH.branchID";

// Parse the SQL query
$Statement = oci_parse($Connection, $sql);

// Bind search values
if ($searchTerm !== '') {
    $searchID = $searchTerm;
    $searchCity = '%' . $searchTerm . '%';

    oci_bind_by_name($Statement, ':searchID', $searchID);
    oci_bind_by_name($Statement, ':searchCity', $searchCity);
}

// Execute the SQL query
oci_execute($Statement);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASE Ltd - Branches</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>EASE Ltd</h1>
        <p>Room Booking Management System</p>

        <nav class="navigation">
            <a href="index.php">Home</a>
            <a href="branches.php" class="active">Branches</a>
            <a href="rooms.php">Rooms</a>
            <a href="customers.php">Customers</a>
            <a href="employees.php">Employees</a>
            <a href="bookings.php">Standard Bookings</a>
            <a href="executive_bookings.php">Executive Bookings</a>
            <a href="suppliers.php">Suppliers</a>
            <a href="products.php">Products</a>
        </nav>
    </header>

    <main>

        <h2>Our Branches</h2>

        <p>View branch details and the number of rooms at each location.</p>

        <!-- Search form -->
        <form method="GET" action="branches.php">

            <label for="search">Search by Branch ID or City:</label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
                placeholder="Enter branch ID or city">

            <button type="submit">Search</button>

            <a href="branches.php">Show All Branches</a>

        </form>

        <table border="1">

            <tr>
                <th>Branch ID</th>
                <th>Address</th>
                <th>Road</th>
                <th>City</th>
                <th>Postcode</th>
                <th>Telephone Number</th>
                <th>Email</th>
                <th>Number of Rooms</th>
            </tr>

            <?php

            // Track whether any branches were found
            $found = false;

            // Display branch records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['BRANCHID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['BRANCHADDRESS']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ROAD']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CITY']) . "</td>";
                echo "<td>" . htmlspecialchars($row['POSTCODE']) . "</td>";
                echo "<td>" . htmlspecialchars($row['TELEPHONENUMBER']) . "</td>";
                echo "<td>" . htmlspecialchars($row['EMAIL']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ROOMCOUNT']) . "</td>";

                echo "</tr>";
            }

            // Display a message if no branches were found
            if (!$found) {
                echo "<tr><td colspan='8'>No branches found.</td></tr>";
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
