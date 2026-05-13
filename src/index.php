<?php

$appTitle = getenv("APP_TITLE") ?: "Markdown CMS";
$contentDir = getenv("CONTENT_DIR") ?: "/app/content";

if (!is_dir($contentDir)) {
    mkdir($contentDir, 0777, true);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"] ?? "";
    $content = $_POST["content"] ?? "";

    if ($title != "" && $content != "") {
        $fileName = preg_replace("/[^a-zA-Z0-9]/", "_", $title) . ".md";
        $filePath = $contentDir . "/" . $fileName;

        file_put_contents($filePath, $content);

        $message = "File saved: " . $fileName;
    } else {
        $message = "Title or content is empty.";
    }
}

$files = glob($contentDir . "/*.md");

?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $appTitle; ?></title>
</head>
<body>

<h1><?php echo $appTitle; ?></h1>

<p><?php echo $message; ?></p>

<form method="POST">
    <p>Title:</p>
    <input type="text" name="title">

    <p>Content:</p>
    <textarea name="content" rows="8" cols="60"></textarea>

    <br><br>

    <button type="submit">Save</button>
</form>

<h2>Saved Files</h2>

<?php
foreach ($files as $file) {
    echo "<h3>" . basename($file) . "</h3>";
    echo "<pre>" . htmlspecialchars(file_get_contents($file)) . "</pre>";
}
?>

</body>
</html>