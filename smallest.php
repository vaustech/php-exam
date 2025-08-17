<?php

$outputMessage = '';
$inputValue = '';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get the raw input from the form
    $numberInput = $_POST['numbers'];
    // Sanitize the input for displaying it back in the form
    $inputValue = htmlspecialchars($numberInput); 

    // Check if the input is empty
    if (empty($numberInput)) {
        $outputMessage = "Please enter some numbers.";
    } else {
        // Split the comma-separated string into an array
        $numbersArray = explode(',', $numberInput);

        // Initialize variables for finding the minimum number
        $minNumber = null; // << CHANGE: Initialize minNumber to null
        $foundValidNumber = false; 
        
        // Loop through each item in the array
        foreach ($numbersArray as $numStr) {
            
            // Remove any extra spaces from the beginning or end
            $trimmedNumStr = trim($numStr);

            // Check if the trimmed string is a valid number
            if (is_numeric($trimmedNumStr)) {
                $foundValidNumber = true;
                
                // Convert the string to a floating-point number
                $currentNum = (float)$trimmedNumStr;

                // << CHANGE: Logic to find the smallest number
                // If minNumber is not set yet, or if the current number is smaller
                if ($minNumber === null || $currentNum < $minNumber) {
                    $minNumber = $currentNum;
                }
            }
        }

        // After the loop, check if any valid number was found
        if ($foundValidNumber) {
            // << CHANGE: Update the output message
            $outputMessage = "The smallest number is " . $minNumber;
        } else {
            // If no valid numbers were entered
            $outputMessage = "Please Enter a Valid Number (e.g., 10, 5, 23, 8)";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find the Smallest Number</title>
    
</head>
<body>

    <h2>Find the Smallest Number</h2>
    <p>Enter numbers separated by commas:</p>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <input type="text" id="numberInput" name="numbers" placeholder="e.g., 10, 5, 23, 8" value="<?php echo $inputValue; ?>">
        <button type="submit">Find Min</button>
    </form>

    <div id="output">
        <?php echo $outputMessage; ?>
    </div>

</body>
</html>