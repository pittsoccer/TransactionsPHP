
<?php
include_once 'functions.php';
include_once 'db_connect.php';
?>

<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        mysqli_autocommit($conn, FALSE);
        
        echo "ready to go!<br><br>";
        // transfer money (rollback)
        if (transfer(2, 1, 100, $conn)) {
            mysqli_commit($conn);
            echo "<br>Transfer SUCCESS<br>";
        }
        else {
            mysqli_rollback($conn);
            echo "<br>Transfer FAILURE<br>";
            error_log("Transfer FAILURE");
        }
        echo "<hr/>";

        // select
        $sql = "SELECT * FROM payments";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "id: " . $row["id"] . " - Name: " . $row["name"] . " " . $row["balance"] . "<br>";
            }
        } else {
            echo "0 results";
        }

        $conn->close();
        ?>
    </body>
</html>
