<?php

function checkVotingAge() {
    // Current Year as per scenario
    $currentYear = 2026;

    // Check if data exists in $_POST
    if (isset($_POST['birth_year'])) {
        
        $fullName = $_POST['full_name'];
        $birthYear = $_POST['birth_year'];
        
        // Logic: Calculate Age
        $age = $currentYear - $birthYear;

        echo "<h3>Result for: " . htmlspecialchars($fullName) . "</h3>";

        if ($age >= 18) {
            // Green message for 18+
            echo "<h1 style='color: green;'>Verification Successful</h1>";
            echo "<p>Age: $age. You are eligible for the e-portal.</p>";
        } else {
            // Red message for under 18
            echo "<h1 style='color: red;'>Access Denied: Under 18</h1>";
            echo "<p>Age: $age. Minimum age required is 18.</p>";
        }
    } else {
        echo "No data submitted.";
    }
}

// Function call karein
checkVotingAge();

?>