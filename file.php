<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP File Upload</title>
    <style> .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;</style>

</head>
<body>

<div class="container">
    <h2>Secure File Uploader</h2>

    <?php
    // This block handles the file upload logic
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["fileToUpload"])) {
        
        // --- CONFIGURATION ---
        $upload_dir = "uploads/"; // The directory where files will be stored.
        $max_file_size = 400 * 1024; // 400 KB in bytes.
        $allowed_file_types = [
            // Allowed file extensions
            'pdf'  => 'application/pdf',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif'
        ];
        
        $message = "";
        $message_type = "";

        // Check if a file was actually selected
        if ($_FILES["fileToUpload"]["error"] == UPLOAD_ERR_NO_FILE) {
            $message = "Error: No file was selected for upload.";
            $message_type = "error";
        } else if ($_FILES["fileToUpload"]["error"] != UPLOAD_ERR_OK) {
            $message = "An unexpected error occurred during upload. Error code: " . $_FILES["fileToUpload"]["error"];
            $message_type = "error";
        } else {
            $file_name = basename($_FILES["fileToUpload"]["name"]);
            $file_size = $_FILES["fileToUpload"]["size"];
            $file_tmp_name = $_FILES["fileToUpload"]["tmp_name"];
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            // --- VALIDATION CHECKS ---

            // 1. Check file size
            if ($file_size > $max_file_size) {
                $message = "Error: File size is larger than the allowed limit of 400 KB.";
                $message_type = "error";
            }
            // 2. Check file type
            else if (!array_key_exists($file_extension, $allowed_file_types)) {
                $message = "Error: Invalid file type. Only PDF, DOC, DOCX, JPG, PNG, and GIF files are allowed.";
                $message_type = "error";
            }
            // If all checks pass, proceed with the upload
            else {
                // To prevent overwriting, create a unique filename
                $new_file_name = uniqid('', true) . '.' . $file_extension;
                $target_path = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp_name, $target_path)) {
                    $message = "Success! The file '" . htmlspecialchars($file_name) . "' has been uploaded successfully.";
                    $message_type = "success";
                } else {
                    $message = "Error: There was a problem uploading your file. Please try again.";
                    $message_type = "error";
                }
            }
        }

        // Display the message
        if (!empty($message)) {
            echo "<div class='message " . $message_type . "'>" . $message . "</div>";
        }
    }
    ?>

    <!-- HTML Upload Form -->
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        <div class="upload-form">
            <label for="fileToUpload" class="file-label">Choose File</label>
            <input type="file" name="fileToUpload" id="fileToUpload">
            <div class="file-name" id="fileNameDisplay">No file chosen</div>
        </div>
        <input type="submit" value="Upload File" name="submit">
    </form>
    
    <p class="info">
        Max file size: 400 KB. Allowed types: PDF, DOC, DOCX, JPG, PNG, GIF.
    </p>
</div>

<script>
    // JavaScript to display the selected file name
    document.getElementById('fileToUpload').addEventListener('change', function() {
        var fileName = this.files[0] ? this.files[0].name : 'No file chosen';
        document.getElementById('fileNameDisplay').textContent = fileName;
    });
</script>

</body>
</html>


