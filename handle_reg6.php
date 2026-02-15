<?php
// Suppress PHP warnings from user view
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $gender     = $_POST['gender'];
    $age        = $_POST['age'];
    $comments   = $_POST['comments'];

    echo "<h2>Registration Results</h2>";

    // #1 First Name
    if (!empty($first_name)) {
        echo "<p>First Name: $first_name</p>";
    } else {
        echo "<p><strong>First name is missing.</strong></p>";
    }

    // #2 Last Name
    if (!empty($last_name)) {
        echo "<p>Last Name: $last_name</p>";
    } else {
        echo "<p><strong>Last name is missing.</strong></p>";
    }

    // #3 Email
    if (!empty($email)) {
        echo "<p>Email: $email</p>";
    } else {
        echo "<p><strong>Email address is missing.</strong></p>";
    }

    // #4 Gender (if–elseif–else)
    if ($gender == 'M') {
        echo "<p>Gender: Male</p>";
    } elseif ($gender == 'F') {
        echo "<p>Gender: Female</p>";
    } else {
        echo "<p><strong>Gender not selected.</strong></p>";
    }

    // #5 Age category (if–elseif–else)
    if (!empty($age)) {

        echo "<p>Age: $age</p>";

        if ($age < 18) {
            echo "<p>Status: Minor</p>";
        } elseif ($age >= 18 && $age < 65) {
            echo "<p>Status: Adult</p>";
        } else {
            echo "<p>Status: Senior</p>";
        }

    } else {
        echo "<p><strong>Age not selected.</strong></p>";
    }

    // #6 Comments
    if (!empty($comments)) {
        echo "<p>Comments:<br>" . nl2br($comments) . "</p>";
    } else {
        echo "<p><strong>No comments entered.</strong></p>";
    }

} else {
    // #7 Accessed incorrectly
    echo "<p>This page has been accessed incorrectly.</p>";
}
?>
