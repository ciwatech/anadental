<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/lib/db.php';
require_once dirname(__DIR__) . '/lib/helpers.php';

// CSP reports come as JSON with Content-Type: application/csp-report or application/json
ad_cors_public();

// Only accept POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    ad_json(['ok' => false, 'error' => 'Method not allowed'], 405);
}

// Read raw input
$raw = file_get_contents('php://input');
if ($raw === false || $raw === '') {
    ad_json(['ok' => false, 'error' => 'Empty report'], 400);
}

// Parse JSON
$report = json_decode($raw, true);
if (!is_array($report)) {
    ad_json(['ok' => false, 'error' => 'Invalid JSON'], 400);
}

// Extract CSP report object
$csp = $report['csp-report'] ?? $report;

// Prepare data for logging
$documentUri = $csp['document-uri'] ?? '';
$referrer = $csp['referrer'] ?? '';
$violatedDirective = $csp['violated-directive'] ?? '';
$effectiveDirective = $csp['effective-directive'] ?? '';
$originalPolicy = $csp['original-policy'] ?? '';
$blockedUri = $csp['blocked-uri'] ?? '';
$lineNumber = $csp['line-number'] ?? 0;
$columnNumber = $csp['column-number'] ?? 0;
$sourceFile = $csp['source-file'] ?? '';
$scriptSample = $csp['script-sample'] ?? '';
$disposition = $csp['disposition'] ?? 'enforce';

// Log to database (optional - create table if needed)
try {
    $stmt = ad_db()->prepare(
        'INSERT INTO csp_reports (document_uri, referrer, violated_directive, effective_directive, original_policy, blocked_uri, line_number, column_number, source_file, script_sample, disposition, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([
        $documentUri,
        $referrer,
        $violatedDirective,
        $effectiveDirective,
        $originalPolicy,
        $blockedUri,
        (int)$lineNumber,
        (int)$columnNumber,
        $sourceFile,
        $scriptSample,
        $disposition
    ]);
} catch (Throwable $e) {
    // Table might not exist, just log to PHP error log
    error_log('CSP Report: ' . $e->getMessage() . ' | ' . json_encode($csp));
}

// Always return 204 No Content for CSP reports
http_response_code(204);