<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get input values and split into an array
    $numbers = explode(",", $_POST['numbers']);

    // Remove spaces and convert to integers
    $numbers = array_map('trim', $numbers);
    $numbers = array_map('intval', $numbers);

    // Remove empty or invalid values
    $numbers = array_filter($numbers, 'is_numeric');

    if (empty($numbers)) {
        $result = "<span style='color:red;'>Please enter at least one valid number.</span>";
    } else {
        // Manual sorting (Bubble Sort)
        $n = count($numbers);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($numbers[$j] > $numbers[$j + 1]) {
                    // Swap
                    $temp = $numbers[$j];
                    $numbers[$j] = $numbers[$j + 1];
                    $numbers[$j + 1] = $temp;
                }
            }
        }

        $result = "<span style='color:green;'>Sorted Numbers: " . implode(", ", $numbers) . "</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manual Sort Numbers</title>
</head>
<body>
    <h2>Sort Numbers </h2>
    <form method="post">
        <label>Enter numbers separated by commas:</label><br>
        <input type="text" name="numbers" placeholder="e.g., 5,3,9,1,4,8,2" required>
        <br><br>
        <input type="submit" value="Sort">
    </form>
    <br>
    <?php echo $result; ?>
</body>
</html>
