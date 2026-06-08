<?php
// Main upload form and instructions for the Academic Master
// This is the entry point for the application
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mzumbe Secondary School Results Sender</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <header>
            <h1>Mzumbe Secondary School</h1>
            <p>Academic Master uploads student result data and generates parent WhatsApp notification links.</p>
        </header>

        <section class="upload-card">
            <form action="process.php" method="post" enctype="multipart/form-data" class="upload-form">
                <label for="resultsFile">Choose student results CSV file</label>
                <input type="file" name="resultsFile" id="resultsFile" accept=".csv" required>
                <button type="submit">Upload and Generate Links</button>
            </form>

            <div class="instructions">
                <h2>CSV format for school results</h2>
                <p>The first row must contain headers. Supported columns:</p>
                <ul>
                    <li><strong>child_name</strong> or <strong>student_name</strong></li>
                    <li><strong>student_class</strong> or <strong>class</strong></li>
                    <li><strong>term</strong></li>
                    <li><strong>subject</strong></li>
                    <li><strong>grade</strong></li>
                    <li><strong>parent_phone</strong> (digits only)</li>
                    <li><strong>parent_name</strong> (optional)</li>
                    <li><strong>message</strong> or <strong>result</strong> (optional)</li>
                </ul>
                <p>Upload your CSV file to generate WhatsApp notification links for parents.</p>
            </div>
        </section>
    </main>
</body>
</html>
