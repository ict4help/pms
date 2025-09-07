<?php

$version = '2.1.2'; // Set your new version here

// Run git command to get modified or staged files
// To get all changes (staged + unstaged), use: git diff --name-only && git diff --name-only --cached
// Here we combine both:
$modifiedFiles = [];
exec('git diff --name-only', $unstaged);
exec('git diff --name-only --cached', $staged);
$modifiedFiles = array_unique(array_merge($unstaged, $staged));

if (empty($modifiedFiles)) {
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

foreach ($modifiedFiles as $file) {
    // Skip deleted files or files outside the repo (just in case)
    if (!file_exists($file) || is_dir($file) || realpath($file) === __FILE__) {
        echo "Skipping $file (not found, directory, or the script itself)\n";
        continue;
    }
    $localName = str_replace('\\', '/', $file); // Normalize slashes for ZIP
    $zip->addFile($file, $localName);
    echo "Added: $file\n";
}

$zip->close();

echo "Update ZIP created successfully: $outputZip\n";
