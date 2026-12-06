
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

// SQL query to retrieve executive bookings and customer details
$sql = "SELECT
            EXECUTIVE_BOOKING.bookingID,
            CUSTOMER.customerName,
            EXECUTIVE_BOOKING.roomID,
            EXECUTIVE_BOOKING.startDateTime,
            EXECUTIVE_BOOKING.endDateTime
        FROM EXECUTIVE_BOOKING
        JOIN CUSTOMER
        ON EXECUTIVE_BOOKING.customerID = CUSTOMER.customerID";

// Add search conditions
if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(EXECUTIVE_BOOKING.bookingID) = :searchID
              OR LOWER(CUSTOMER.customerName) LIKE LOWER(:searchName)";
}

$sql .= " ORDER BY EXECUTIVE_BOOKING.bookingID";

// Parse the SQL query
$Statement = oci_parse($Connection, $sql);

// Bind search values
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
    <title>EASE Ltd - Executive Bookings</title>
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
            <a href="employees.php">Employees</a>
            <a href="bookings.php">Standard Bookings</a>
            <a href="executive_bookings.php" class="active">Executive Bookings</a>
            <a href="suppliers.php">Suppliers</a>
            <a href="products.php">Products</a>
        </nav>
    </header>

    <main>

        <h2>Executive Room Bookings</h2>

        <p>View executive room bookings and their customer details.</p>

        <!-- Search form -->
        <form method="GET" action="executive_bookings.php">

            <label for="search">Search by Booking ID or Customer Name:</label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
                placeholder="Enter booking ID or customer name">

            <button type="submit">Search</button>

            <a href="executive_bookings.php">Show All Bookings</a>

        </form>

        <table border="1">

            <tr>
                <th>Booking ID</th>
                <th>Customer Name</th>
                <th>Room ID</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>

            <?php

            // Track whether any bookings were found
            $found = false;

            // Display executive booking records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['BOOKINGID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CUSTOMERNAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ROOMID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['STARTDATETIME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ENDDATETIME']) . "</td>";

                echo "</tr>";
            }

            // Display a message if no bookings were found
            if (!$found) {
                echo "<tr><td colspan='5'>No bookings found.</td></tr>";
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
