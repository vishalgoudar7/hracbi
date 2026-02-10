<?php
// Secure KYC document viewer/downloader for admins only
session_start();

require_once 'config.php';
require_once 'functions.php';

// Only logged-in admins can access
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Unauthorized');
}

$currentUser = getUserById($_SESSION['user_id']);
if (!$currentUser || ($currentUser['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Forbidden');
}

$docId = (int)($_GET['id'] ?? 0);
$download = (int)($_GET['download'] ?? 0); // 1 = force download

if ($docId <= 0) {
    http_response_code(400);
    exit('Invalid document id');
}

try {
    $stmt = $pdo->prepare("SELECT id, file_name, original_name, mime_type FROM user_documents WHERE id = ?");
    $stmt->execute([$docId]);
    $doc = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doc) {
        http_response_code(404);
        exit('Document not found');
    }

    // file_name is stored as a relative path like: uploads/kyc/...
    $publicRoot = realpath(dirname(__DIR__)); // /public_html
    $kycDir = realpath($publicRoot . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'kyc');
    $absPath = realpath($publicRoot . DIRECTORY_SEPARATOR . $doc['file_name']);

    // Validate real paths and ensure file stays inside uploads/kyc
    if (!$kycDir || !$absPath || strpos($absPath, $kycDir) !== 0 || !is_file($absPath)) {
        http_response_code(404);
        exit('File not found');
    }

    $mime = $doc['mime_type'] ?: 'application/octet-stream';
    $originalName = $doc['original_name'] ?: basename($absPath);

    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');

    $disposition = $download === 1 ? 'attachment' : 'inline';
    header('Content-Disposition: ' . $disposition . '; filename="' . str_replace('"', '', $originalName) . '"');
    header('Content-Length: ' . filesize($absPath));

    readfile($absPath);
    exit();
} catch (Throwable $e) {
    error_log('view_document.php error: ' . $e->getMessage());
    http_response_code(500);
    exit('Server error');
}
