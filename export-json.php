<?php
// Run once to generate data/barangays.json, then delete this script.
$oldAppJs = file_get_contents(__DIR__ . '/assets/app.js');

if (preg_match('/const\s+historyData\s*=\s*(\{[\s\S]*?\n\});/', $oldAppJs, $matches)) {
    // Save raw JS object temporarily to convert via Node, or use the browser console snippet below
    echo "Match found. Use the browser console method below for 100% lossless JS-to-JSON serialization.";
}