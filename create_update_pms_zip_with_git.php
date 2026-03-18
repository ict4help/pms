<?php

$version = '2.1.0'; // Set your new version here

// Run git command to get modified or staged files
// To get all changes (staged + unstaged), use: git diff --name-only && git diff --name-only --cached
// Here we combine both:

// Detect modified & staged files
$modifiedFiles = [];
exec('git diff --name-only', $unstaged);
exec('git diff --name-only --cached', $staged);
$modifiedFiles = array_unique(array_merge($unstaged, $staged));

// Detect deleted files
$deletedFiles = [];
exec('git diff --name-only --diff-filter=D', $deletedFiles);

if (empty($modifiedFiles) && empty($deletedFiles)) {
    exit("No modified files detected in Git.\n");
}

// Output ZIP file path
// $outputZip = __DIR__ . '/update_' . str_replace('.', '_', $version) . '.zip';
$outputZip = __DIR__ . '/update_pms_' . $version . '.zip';

// Create ZIP archive
$zip = new ZipArchive();

if ($zip->open($outputZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    exit("Cannot open <$outputZip>\n");
}

// Add version.txt with version number at root
$zip->addFromString('version.txt', $version);

$self = basename(__FILE__); // Exclude the script itself from being added to the ZIP

// Add modified files
foreach ($modifiedFiles as $file) {
    // Skip deleted files or files outside the repo (just in case)
    if (!file_exists($file) || is_dir($file) || basename($file) === $self) {
        echo "Skipping (deleted or directory): $file\n";
        continue;
    }
    $zip->addFile($file, str_replace('\\', '/', $file)); // Normalize slashes for ZIP
    echo "Added: $file\n";
}

// Add deleted files list
if (!empty($deletedFiles)) {
    $zip->addFromString('deleted_files.json', json_encode($deletedFiles, JSON_PRETTY_PRINT));
    echo "Added deleted_files.json\n";
}

$zip->close();
echo "Update ZIP created: $outputZip\n";
