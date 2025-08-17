<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Login Validation</title>
    <style>
        /* Basic CSS for styling without a framework */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        h1 {
            font-size: 1.5rem;
            text-align: center;
            color: #333;
            margin-bottom: 0.5rem;
        }

        p {
            text-align: center;
            color: #666;
            margin-bottom: 1.5rem;
        }
        
        form div {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #007bff;
        }
        
        .help-text {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.25rem;
        }

        button {
            width: 100%;
            padding: 0.75rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <?php
    // --- PHP VALIDATION LOGIC ---

    // Initialize variables to hold user input and error messages
    $username = "";
    $errorMessage = "";
    $successMessage = "";

    // Check if the form was submitted using the POST method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Get the submitted username and sanitize it
        $username = trim($_POST["username"]);

        // --- Validation Rules ---

        // 1. Validate if Username contains the "@" symbol
        if (strpos($username, '@') === false) {
            $errorMessage = "Username must contain the '@' symbol.";
        } else {
            // Split the username into two parts at the "@" symbol
            $parts = explode('@', $username);
            $namePart = $parts[0]; // This is the part before "@"

            // 2. Validate the length of the part before "@"
            if (strlen($namePart) < 4 || strlen($namePart) > 8) {
                $errorMessage = "The part of the username before '@' must be between 4 and 8 characters long.";
            }
            // 3. If all validations pass
            else {
                $successMessage = "Validation successful! Welcome, " . htmlspecialchars($username) . ".";
                // In a real application, you would now check credentials against a database.
            }
        }
    }
    ?>

    <!-- --- HTML FORM --- -->
    <div class="container">
        <h1>Login System</h1>
        <p>Please enter your username</p>

        <!-- Display Success or Error Messages -->
        <?php if (!empty($errorMessage)): ?>
            <div class="error-message">
                <span><?php echo $errorMessage; ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($successMessage)): ?>
            <div class="success-message">
                <span><?php echo $successMessage; ?></span>
            </div>
        <?php endif; ?>

        <!-- The form submits to the same page -->
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" novalidate>
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="e.g., user@name.com"
                       value="<?php echo htmlspecialchars($username); ?>" required>
                <p class="help-text">The part before '@' must be 4-8 characters.</p>
            </div>
            <div>
                <button type="submit">Login</button>
            </div>
        </form>
    </div>

</body>
</html>




