<?php
    //Connect to the performance assessment database
    $hostname = "localhost";
    $username = "ecpi_user";
    $password = "Password1";
    $dbname = "sdc310_wk3pa";

    $conn = mysqli_connect($hostname, $username, $password, $dbname);
    mysqli_set_charset($conn, "utf8mb4");

    //Create the table if it does not already exist
    $tableQuery = "CREATE TABLE IF NOT EXISTS personalinfo (
        PersonNo INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(100) NOT NULL,
        DateOfBirth DATE NOT NULL,
        FavoriteColor VARCHAR(100) NOT NULL,
        FavoritePlace VARCHAR(150) NOT NULL,
        Nickname VARCHAR(100) NOT NULL
    )";
    mysqli_query($conn, $tableQuery);

    //Set the starting values for the form
    $personNo = 0;
    $fullName = "";
    $dateOfBirth = "";
    $favoriteColor = "";
    $favoritePlace = "";
    $nickname = "";
    $edit = false;

    //Read the selected record number
    if (isset($_POST['person_no'])) {
        $personNo = (int) $_POST['person_no'];
    }

    //Add and Update use the same five form fields
    if (isset($_POST['add']) || isset($_POST['update'])) {
        $fullName = trim($_POST['full_name']);
        $dateOfBirth = $_POST['date_of_birth'];
        $favoriteColor = trim($_POST['favorite_color']);
        $favoritePlace = trim($_POST['favorite_place']);
        $nickname = trim($_POST['nickname']);

        if (isset($_POST['add'])) {
            $addQuery = "INSERT INTO personalinfo
                (FullName, DateOfBirth, FavoriteColor, FavoritePlace, Nickname)
                VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $addQuery);
            mysqli_stmt_bind_param($stmt, "sssss", $fullName, $dateOfBirth,
                $favoriteColor, $favoritePlace, $nickname);
        }
        else {
            $updateQuery = "UPDATE personalinfo SET
                FullName = ?, DateOfBirth = ?, FavoriteColor = ?,
                FavoritePlace = ?, Nickname = ?
                WHERE PersonNo = ?";

            $stmt = mysqli_prepare($conn, $updateQuery);
            mysqli_stmt_bind_param($stmt, "sssssi", $fullName, $dateOfBirth,
                $favoriteColor, $favoritePlace, $nickname, $personNo);
        }

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        //Return to the blank form after saving
        header("Location: index.php");
        exit;
    }
    else if (isset($_POST['edit'])) {
        //Load the selected record into the form
        $editQuery = "SELECT * FROM personalinfo WHERE PersonNo = $personNo";
        $editResult = mysqli_query($conn, $editQuery);
        $person = mysqli_fetch_assoc($editResult);

        if ($person) {
            $edit = true;
            $fullName = $person['FullName'];
            $dateOfBirth = $person['DateOfBirth'];
            $favoriteColor = $person['FavoriteColor'];
            $favoritePlace = $person['FavoritePlace'];
            $nickname = $person['Nickname'];
        }
    }
    else if (isset($_POST['delete'])) {
        //Delete the selected record
        $deleteQuery = "DELETE FROM personalinfo WHERE PersonNo = $personNo";
        mysqli_query($conn, $deleteQuery);

        header("Location: index.php");
        exit;
    }

    //Get all records to display in the table
    $query = "SELECT * FROM personalinfo ORDER BY PersonNo";
    $result = mysqli_query($conn, $query);

    //Display text safely in the table and form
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
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: lightskyblue;
        }
        tbody tr:nth-child(even) {
            background-color: whitesmoke;
        }
        tbody tr:nth-child(odd) {
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <h1>Max Ramos Wk 3 Performance Assessment</h1>

    <h2>Current Personal Information</h2>
    <table>
        <thead>
            <tr>
                <th>Person #</th>
                <th>Name</th>
                <th>Date of Birth</th>
                <th>Favorite Color</th>
                <th>Favorite Place To Visit</th>
                <th>Nickname</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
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
        </tbody>
    </table>

    <h2><?php echo $edit ? "Edit Personal Information" : "Add Personal Information"; ?></h2>

    <form method="post">
        <input type="hidden" name="person_no" value="<?php echo $personNo; ?>">

        <p>
            <label for="full_name">Name:</label>
            <input type="text" id="full_name" name="full_name" maxlength="100"
                value="<?php echo showText($fullName); ?>" required>
        </p>
        <p>
            <label for="date_of_birth">Date of Birth:</label>
            <input type="date" id="date_of_birth" name="date_of_birth"
                value="<?php echo showText($dateOfBirth); ?>" required>
        </p>
        <p>
            <label for="favorite_color">Favorite Color:</label>
            <input type="text" id="favorite_color" name="favorite_color" maxlength="100"
                value="<?php echo showText($favoriteColor); ?>" required>
        </p>
        <p>
            <label for="favorite_place">Favorite Place To Visit:</label>
            <input type="text" id="favorite_place" name="favorite_place" maxlength="150"
                value="<?php echo showText($favoritePlace); ?>" required>
        </p>
        <p>
            <label for="nickname">Nickname:</label>
            <input type="text" id="nickname" name="nickname" maxlength="100"
                value="<?php echo showText($nickname); ?>" required>
        </p>

        <?php if ($edit): ?>
            <input type="submit" name="update" value="Update Person">
        <?php else: ?>
            <input type="submit" name="add" value="Add Person">
        <?php endif; ?>
    </form>
</body>
</html>
