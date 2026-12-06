
<?php

// Connecting to the Oracle database
putenv("ORACLE_SID=teaching");

$Connection = oci_connect("y4i68", "y4i68");

if (!$Connection) {
    $error = oci_error();
    die("Database connection failed: " . $error['message']);
}

// Get the search input
$searchTerm = trim($_GET['search'] ?? '');

// Retrieve rooms and branch information
$sql = "SELECT
            ROOM.roomID,
            BRANCH.branchID,
            BRANCH.city,
            ROOM.roomNumber,
            ROOM.roomSize,
            CASE
                WHEN EXECUTIVE_ROOM.roomID IS NOT NULL
                THEN 'Executive'
                ELSE 'Standard'
            END AS roomType
        FROM ROOM
        JOIN BRANCH
        ON ROOM.branchID = BRANCH.branchID
        LEFT JOIN STANDARD_ROOM
        ON ROOM.roomID = STANDARD_ROOM.roomID
        LEFT JOIN EXECUTIVE_ROOM
        ON ROOM.roomID = EXECUTIVE_ROOM.roomID";

if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(ROOM.roomID) = :searchID
              OR LOWER(BRANCH.city) LIKE LOWER(:searchCity)";
}

$sql .= " ORDER BY BRANCH.branchID, ROOM.roomNumber";

$Statement = oci_parse($Connection, $sql);

if ($searchTerm !== '') {
    $searchID = $searchTerm;
    $searchCity = '%' . $searchTerm . '%';

    oci_bind_by_name($Statement, ':searchID', $searchID);
    oci_bind_by_name($Statement, ':searchCity', $searchCity);
}

oci_execute($Statement);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASE Ltd - Rooms</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>EASE Ltd</h1>
        <p>Room Booking Management System</p>

        <nav class="navigation">
            <a href="index.php">Home</a>
            <a href="branches.php">Branches</a>
            <a href="rooms.php" class="active">Rooms</a>
            <a href="customers.php">Customers</a>
            <a href="employees.php">Employees</a>
            <a href="bookings.php">Standard Bookings</a>
            <a href="executive_bookings.php">Executive Bookings</a>
            <a href="suppliers.php">Suppliers</a>
            <a href="products.php">Products</a>
        </nav>
    </header>

    <main>

        <h2>Our Rooms</h2>

        <p>View room details, branch locations and room types.</p>

        <!-- Search form -->
        <form method="GET" action="rooms.php">

            <label for="search">Search by Room ID or Branch:</label>

            <input
                type="text"
                id="search"
                name="search"
                placeholder="Enter room ID or branch"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
            >

            <button type="submit">Search</button>

            <a href="rooms.php">Show All Rooms</a>

        </form>

        <table border="1">

            <tr>
                <th>Room ID</th>
                <th>Branch ID</th>
                <th>City</th>
                <th>Room Number</th>
                <th>Room Size</th>
                <th>Room Type</th>
            </tr>

            <?php

            // Track whether any rooms were found
            $found = false;

            // Display room records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['ROOMID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['BRANCHID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CITY']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ROOMNUMBER']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ROOMSIZE']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ROOMTYPE']) . "</td>";

                echo "</tr>";
            }

            // Display a message if no rooms were found
            if (!$found) {
                echo "<tr><td colspan='6'>No rooms found.</td></tr>";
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

oci_free_statement($Statement);
oci_close($Connection);

?>
