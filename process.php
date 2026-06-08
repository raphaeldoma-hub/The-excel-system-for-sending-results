<?php
/**
 * Process CSV Upload
 * Parse student results CSV and generate WhatsApp notification links
 */

// Check if file uploaded
if (!isset($_FILES['resultsFile']) || $_FILES['resultsFile']['error'] !== UPLOAD_ERR_OK) {
    die('No file uploaded or upload error.');
}

$file = $_FILES['resultsFile']['tmp_name'];
$filename = $_FILES['resultsFile']['name'];

// Validate CSV
if (pathinfo($filename, PATHINFO_EXTENSION) !== 'csv') {
    die('Please upload a CSV file.');
}

// Read CSV
$rows = [];
if (($handle = fopen($file, 'r')) !== false) {
    $header = fgetcsv($handle);
    while (($data = fgetcsv($handle)) !== false) {
        $rows[] = array_combine($header, $data);
    }
    fclose($handle);
}

// Process rows and generate WhatsApp links
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results - WhatsApp Links</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <header>
            <h1>Generated WhatsApp Links</h1>
            <p><?php echo count($rows); ?> result(s) processed</p>
        </header>

        <table class="results-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th>Grade</th>
                    <th>Parent Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['child_name'] ?? $row['student_name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['student_class'] ?? $row['class'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['subject'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['grade'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['parent_phone'] ?? ''); ?></td>
                    <td>
                        <a href="#" class="btn-whatsapp">Send WhatsApp</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="actions">
            <a href="index.php" class="btn-back">Upload Another File</a>
        </div>
    </main>
</body>
</html>
