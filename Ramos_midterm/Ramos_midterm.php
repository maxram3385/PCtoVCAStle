<?php
    //Connect to MySQL
    $hostname = "localhost";
    $username = "ecpi_user";
    $password = "Password1";
    $dbname = "sdc310_midterm";
    $conn = mysqli_connect($hostname, $username, $password);

    //Create and select the database
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname`");
    mysqli_select_db($conn, $dbname);
    mysqli_set_charset($conn, "utf8mb4");

    //Create the personal information table if needed
    $tableQuery = "CREATE TABLE IF NOT EXISTS addresses (
        AddressNo INT AUTO_INCREMENT PRIMARY KEY,
        First VARCHAR(25) NOT NULL,
        Last VARCHAR(30) NOT NULL,
        Street VARCHAR(100) NOT NULL,
        City VARCHAR(25) NOT NULL,
        State VARCHAR(2) NOT NULL,
        Zip VARCHAR(10) NOT NULL
    )";
    mysqli_query($conn, $tableQuery);

    //Starting values for the form
    $addressNo = -1;
    $first = "";
    $last = "";
    $street = "";
    $city = "";
    $state = "";
    $zip = "";

    //Determine which button was clicked
    $add = isset($_POST['add']);
    $edit = isset($_POST['edit']);
    $update = isset($_POST['update']);
    $delete = isset($_POST['delete']);

       if (isset($_POST['address_no'])) {
        $addressNo = (int) $_POST['address_no'];
    }

    if ($add) {
        //Add a new address
        $addQuery = "INSERT INTO addresses
            (First, Last, Street, City, State, Zip)
            VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $addQuery);
        mysqli_stmt_bind_param($stmt, "ssssss",
            $_POST['first'], $_POST['last'], $_POST['street'],
            $_POST['city'], $_POST['state'], $_POST['zip']);
        mysqli_stmt_execute($stmt);
    }
    else if ($edit) {
        //Get the selected address and fill in the form
        $selQuery = "SELECT * FROM addresses WHERE AddressNo = $addressNo";
        $result = mysqli_query($conn, $selQuery);
        $address = mysqli_fetch_assoc($result);

        if ($address) {
            $first = $address['First'];
            $last = $address['Last'];
            $street = $address['Street'];
            $city = $address['City'];
            $state = $address['State'];
            $zip = $address['Zip'];
        }
        else {
            $edit = false;
        }
    }
    else if ($update) {
        //Save the changes to the selected address
        $updQuery = "UPDATE addresses SET
            First = ?, Last = ?, Street = ?, City = ?, State = ?, Zip = ?
            WHERE AddressNo = ?";

        $stmt = mysqli_prepare($conn, $updQuery);
        mysqli_stmt_bind_param($stmt, "ssssssi",
            $_POST['first'], $_POST['last'], $_POST['street'],
            $_POST['city'], $_POST['state'], $_POST['zip'], $addressNo);
        mysqli_stmt_execute($stmt);
        $addressNo = -1;
    }
    else if ($delete) {
        //Delete the selected address
        $delQuery = "DELETE FROM addresses WHERE AddressNo = $addressNo";
        mysqli_query($conn, $delQuery);
        $addressNo = -1;
    }

    //Get all addresses to display in the table
    $query = "SELECT * FROM addresses ORDER BY AddressNo";
    $result = mysqli_query($conn, $query);


    //Display entered text in the table and form
    function showText($value) {
        return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Max Ramos Midterm Address Book</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px;
            text-align: center;
        }
        th {
            background-color: #C4A3CF;
        }
        tr:nth-child(even) {
            background-color: #FAF7FB;
        }
        tr:nth-child(odd) {
            background-color: #EEE5F1;
        }
    </style>
</head>
<body>
    <h1>Max Ramos Midterm Address Book</h1>
    <h2>Current Addresses</h2>

    <table>
        <tr>
            <th>Address #</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Street</th>
            <th>City</th>
            <th>State</th>
            <th>Zip</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['AddressNo']; ?></td>
                <td><?php echo showText($row['First']); ?></td>
                <td><?php echo showText($row['Last']); ?></td>
                <td><?php echo showText($row['Street']); ?></td>
                <td><?php echo showText($row['City']); ?></td>
                <td><?php echo showText($row['State']); ?></td>
                <td><?php echo showText($row['Zip']); ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="address_no"
                            value="<?php echo $row['AddressNo']; ?>">
                        <input type="submit" name="edit" value="Edit">
                        <input type="submit" name="delete" value="Delete">
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <form method="post">
        <input type="hidden" name="address_no" value="<?php echo $addressNo; ?>">

        <h3><label>First:
            <input type="text" name="first" maxlength="25"
                value="<?php echo showText($first); ?>" required>
        </label></h3>

         <h3><label>Last:
            <input type="text" name="last" maxlength="30"
                value="<?php echo showText($last); ?>" required>
        </label></h3>

        <h3><label>Street:
            <input type="text" name="street" maxlength="100"
                value="<?php echo showText($street); ?>" required>
        </label></h3>

        <h3><label>City:
            <input type="text" name="city" maxlength="25"
                value="<?php echo showText($city); ?>" required>
        </label></h3>

        <h3><label>State:
            <input type="text" name="state" maxlength="2"
                value="<?php echo showText($state); ?>" required>
        </label></h3>

        <h3><label>ZIP:
            <input type="text" name="zip" maxlength="10"
                value="<?php echo showText($zip); ?>" required>
        </label></h3>

        <?php if (!$edit): ?>
            <input type="submit" name="add" value="Add Address">
        <?php else: ?>
            <input type="submit" name="update" value="Update Address">
        <?php endif; ?>
    </form>
</body>
</html>