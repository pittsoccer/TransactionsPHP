<?php

function exists($id, $conn)
{
    $sql = "SELECT * FROM payments WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        return true;
    } else {
        return false;
    }
}

function transfer($from, $to, $amount, $conn)
{
    if (!exists($from, $conn)) {
        echo "<br>Account $from does not exist";
        return false;
    }

    // check if the balance is sufficient for the transfer
    $bQuery = "select balance from payments where id=$from";
    $bResult = mysqli_query($conn, $bQuery);
    $bRow = mysqli_fetch_assoc($bResult);
    $bFrom = $bRow['balance'];
    if ($bFrom < $amount) {
        echo "<br>insufficient balance to transfer";
        return false;
    }

    $sql = "update payments set balance = balance - $amount where id = $from";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "<br>Money deduction from account $from failed";
        return false;
    }
    echo "<br>Money deducted from account id $from";

    if (!exists($to, $conn)) {
        echo "<br>Account $to does not exist";
        return false;
    }

    $sql = "update payments set balance = balance + $amount where id = $to";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "<br>Money credit to account $to failed";
        return false;
    }
    echo "<br>Money credited to account id $to";
    return true;
}

