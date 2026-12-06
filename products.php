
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

// SQL query to retrieve product information
$sql = "SELECT
            productID,
            productName,
            productType
        FROM PRODUCT";

// Add search conditions
if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(productID) = :searchID
              OR LOWER(productName) LIKE LOWER(:searchName)";
}

$sql .= " ORDER BY productID";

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
    <title>EASE Ltd - Products</title>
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
            <a href="executive_bookings.php">Executive Bookings</a>
            <a href="suppliers.php">Suppliers</a>
            <a href="products.php" class="active">Products</a>
        </nav>
    </header>

    <main>

        <h2>Our Products</h2>

        <p>View product information and product types.</p>

        <!-- Search form -->
        <form method="GET" action="products.php">

            <label for="search">Search by Product ID or Product Name:</label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
                placeholder="Enter product ID or name">

            <button type="submit">Search</button>

            <a href="products.php">Show All Products</a>

        </form>

        <table border="1">

            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Product Type</th>
            </tr>

            <?php

            // Track whether any products were found
            $found = false;

            // Display product records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['PRODUCTID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['PRODUCTNAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['PRODUCTTYPE']) . "</td>";

                echo "</tr>";
            }

            // Display a message if no products were found
            if (!$found) {
                echo "<tr><td colspan='3'>No products found.</td></tr>";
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

