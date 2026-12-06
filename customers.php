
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

// SQL query to retrieve customer information
$sql = "SELECT
            customerID,
            customerName,
            customerAddress,
            telephoneNumber,
            email
        FROM CUSTOMER";

if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(customerID) = :searchID
              OR LOWER(customerName) LIKE LOWER(:searchName)";
}

$sql .= " ORDER BY customerID";

// Parse the SQL query
$Statement = oci_parse($Connection, $sql);

// Bind search values
if ($searchTerm !== '') {
    $searchID = $searchTerm;
    $searchName = '%' . $searchTerm . '%';

    oci_bind_by_name($Statement, ':searchID', $searchID);
    oci_bind_by_name($Statement, ':searchName', $searchName);
}

// Execute SQL query
oci_execute($Statement);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EASE Ltd - Customers</title>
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
            <a href="customers.php" class="active">Customers</a>
            <a href="employees.php">Employees</a>
            <a href="bookings.php">Standard Bookings</a>
            <a href="executive_bookings.php">Executive Bookings</a>
            <a href="suppliers.php">Suppliers</a>
            <a href="products.php">Products</a>
        </nav>
    </header>

    <main>

        <h2>Our Customers</h2>

        <p>View customer details and contact information.</p>

        <!-- Search form -->
        <form method="GET" action="customers.php">

            <label for="search">Search by Customer ID or Name:</label>

            <input
                type="text"
                id="search"
                name="search"
                placeholder="Enter customer ID or name"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
            >

            <button type="submit">Search</button>

            <a href="customers.php">Show All Customers</a>

        </form>

        <table border="1">

            <tr>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>Address</th>
                <th>Telephone Number</th>
                <th>Email</th>
            </tr>

            <?php

            // Track whether any customers were found
            $found = false;

            // Display customer records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['CUSTOMERID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CUSTOMERNAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['CUSTOMERADDRESS']) . "</td>";
                echo "<td>" . htmlspecialchars($row['TELEPHONENUMBER']) . "</td>";
                echo "<td>" . htmlspecialchars($row['EMAIL']) . "</td>";

                echo "</tr>";
            }

            // Display a message if no customers were found
            if (!$found) {
                echo "<tr><td colspan='5'>No customers found.</td></tr>";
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
