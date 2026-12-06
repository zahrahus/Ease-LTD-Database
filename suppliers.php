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

// SQL query to retrieve supplier information and their products
$sql = "SELECT
            SUPPLIER.supplierID,
            SUPPLIER.supplierName,
            SUPPLIER.supplierAddress,
            SUPPLIER.telephoneNumber,
            PRODUCT.productName,
            PRODUCT.productType
        FROM SUPPLIER
        LEFT JOIN SUPPLIES
        ON SUPPLIER.supplierID = SUPPLIES.supplierID
        LEFT JOIN PRODUCT
        ON SUPPLIES.productID = PRODUCT.productID";

// Add search conditions
if ($searchTerm !== '') {
    $sql .= " WHERE TO_CHAR(SUPPLIER.supplierID) = :searchID
              OR LOWER(SUPPLIER.supplierName) LIKE LOWER(:searchName)";
}

$sql .= " ORDER BY SUPPLIER.supplierID";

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
    <title>EASE Ltd - Suppliers</title>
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
            <a href="suppliers.php" class="active">Suppliers</a>
            <a href="products.php">Products</a>
        </nav>
    </header>

    <main>

        <h2>Our Suppliers</h2>

        <p>View supplier details and the products they supply.</p>

        <!-- Search form -->
        <form method="GET" action="suppliers.php">

            <label for="search">Search by Supplier ID or Supplier Name:</label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?php echo htmlspecialchars($searchTerm); ?>"
                placeholder="Enter supplier ID or name">

            <button type="submit">Search</button>

            <a href="suppliers.php">Show All Suppliers</a>

        </form>

        <table border="1">

            <tr>
                <th>Supplier ID</th>
                <th>Supplier Name</th>
                <th>Address</th>
                <th>Telephone Number</th>
                <th>Product Name</th>
                <th>Product Type</th>
            </tr>

            <?php

            // Track whether any suppliers were found
            $found = false;

            // Display supplier records
            while ($row = oci_fetch_assoc($Statement)) {

                $found = true;

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row['SUPPLIERID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['SUPPLIERNAME']) . "</td>";
                echo "<td>" . htmlspecialchars($row['SUPPLIERADDRESS']) . "</td>";
                echo "<td>" . htmlspecialchars($row['TELEPHONENUMBER']) . "</td>";
                echo "<td>" . htmlspecialchars($row['PRODUCTNAME'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['PRODUCTTYPE'] ?? '') . "</td>";

                echo "</tr>";
            }

            // Display a message if no suppliers were found
            if (!$found) {
                echo "<tr><td colspan='6'>No suppliers found.</td></tr>";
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

