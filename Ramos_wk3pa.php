<?php
    //Connect to MySQL
    $hostname = "localhost";
    $username = "ecpi_user";
    $password = "Password1";
    $dbname = "sdc310_wk3pa";
    $conn = mysqli_connect($hostname, $username, $password);

    //Create and select the performance assessment database
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname`");
    mysqli_select_db($conn, $dbname);
    mysqli_set_charset($conn, "utf8mb4");

    //Create the personal information table if needed
    $tableQuery = "CREATE TABLE IF NOT EXISTS personalinfo (
        PersonNo INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(100) NOT NULL,
        DateOfBirth DATE NOT NULL,
        FavoriteColor VARCHAR(100) NOT NULL,
        FavoritePlace VARCHAR(150) NOT NULL,
        Nickname VARCHAR(100) NOT NULL
    )";
    mysqli_query($conn, $tableQuery);

    //Starting values for the form
    $personNo = -1;
    $name = "";
    $dob = "";
    $color = "";
    $place = "";
    $nickname = "";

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
    <title>Max Ramos Wk 3 Performance Assessment</title>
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
            background-color: lightskyblue;
        }
        tr:nth-child(even) {
            background-color: whitesmoke;
        }
        tr:nth-child(odd) {
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <h1>Max Ramos Wk 3 Performance Assessment</h1>
    <h2>Current Personal Information</h2>

    <table>
        <tr>
            <th>Person #</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Favorite Color</th>
            <th>Favorite Place To Visit</th>
            <th>Nickname</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['PersonNo']; ?></td>
                <td><?php echo showText($row['FullName']); ?></td>
                <td><?php echo showText($row['DateOfBirth']); ?></td>
                <td><?php echo showText($row['FavoriteColor']); ?></td>
                <td><?php echo showText($row['FavoritePlace']); ?></td>
                <td><?php echo showText($row['Nickname']); ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="person_no"
                            value="<?php echo $row['PersonNo']; ?>">
                        <input type="submit" name="edit" value="Edit">
                        <input type="submit" name="delete" value="Delete">
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <form method="post">
        <input type="hidden" name="person_no" value="<?php echo $personNo; ?>">

        <h3><label>Name:
            <input type="text" name="name" maxlength="100"
                value="<?php echo showText($name); ?>" required>
        </label></h3>

        <h3><label>Date of Birth:
            <input type="date" name="dob"
                value="<?php echo showText($dob); ?>" required>
        </label></h3>

        <h3><label>Favorite Color:
            <input type="text" name="color" maxlength="100"
                value="<?php echo showText($color); ?>" required>
        </label></h3>

        <h3><label>Favorite Place To Visit:
            <input type="text" name="place" maxlength="150"
                value="<?php echo showText($place); ?>" required>
        </label></h3>

        <h3><label>Nickname:
            <input type="text" name="nickname" maxlength="100"
                value="<?php echo showText($nickname); ?>" required>
        </label></h3>

        <?php if (!$edit): ?>
            <input type="submit" name="add" value="Add Person">
        <?php else: ?>
            <input type="submit" name="update" value="Update Person">
        <?php endif; ?>
    </form>
</body>
</html>
