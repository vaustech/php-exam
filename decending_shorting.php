<?php
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get input values and split into an array
    $numbers_str = $_POST['numbers'] ?? ''; // Use null coalescing operator for safety
    $numbers = explode(",", $numbers_str);

    // Remove spaces and convert to integers
    $numbers = array_map('trim', $numbers);
    $numbers = array_filter($numbers, 'is_numeric'); // Filter out non-numeric values first
    $numbers = array_map('intval', $numbers);

    if (empty($numbers)) {
        $result = "<span style='color:red;'>Please enter at least one valid number.</span>";
    } else {
        // Manual sorting (Bubble Sort for Descending Order)
        $n = count($numbers);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                // << পরিবর্তন: ডিসেন্ডিং অর্ডারের জন্য < চিহ্ন ব্যবহার করা হয়েছে
                if ($numbers[$j] < $numbers[$j + 1]) {
                    // Swap
                    $temp = $numbers[$j];
                    $numbers[$j] = $numbers[$j + 1];
                    $numbers[$j + 1] = $temp;
                }
            }
        }

        $result = "<span style='color:green;'>Sorted Numbers (Descending): " . implode(", ", $numbers) . "</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manual Sort Numbers (Descending)</title>
</head>
<body>
    <h2>Sort Numbers (Descending)</h2>
    <form method="post">
        <label>Enter numbers separated by commas:</label><br>
        <input type="text" name="numbers" placeholder="e.g., 5,3,9,1,4,8,2" required>
        <br><br>
        <input type="submit" value="Sort Descending">
    </form>
    <br>
    <?php echo $result; ?>
</body>
</html>