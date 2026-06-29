<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

const DOCUMENTS_DIR = __DIR__ . '/documents';
const MAX_DOCUMENT_BYTES = 5 * 1024 * 1024;

function document_filename(string $invoiceNumber): string
{
    return $invoiceNumber . '.pdf';
}

function document_path(string $invoiceNumber): string
{
    return DOCUMENTS_DIR . '/' . document_filename($invoiceNumber);
}

function has_document(string $invoiceNumber): bool
{
    return is_file(document_path($invoiceNumber));
}

/**
 * Validate an optional uploaded invoice document.
 * Returns an error message string, or null when the upload is a valid PDF
 * or when no file was provided (uploading is optional).
 */
function validate_document(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'The file could not be uploaded. Please try again.';
    }

    if (($file['size'] ?? 0) > MAX_DOCUMENT_BYTES) {
        return 'The PDF must be 5 MB or smaller.';
    }

    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if ($extension !== 'pdf' || $mime !== 'application/pdf') {
        return 'Only PDF files are allowed.';
    }

    return null;
}

/**
 * Save an uploaded PDF as documents/<invoice_number>.pdf, creating the
 * documents directory if needed and replacing any existing file.
 * No-op when no file was uploaded.
 */
function save_document(string $invoiceNumber, ?array $file): void
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return;
    }

    if (!is_dir(DOCUMENTS_DIR)) {
        mkdir(DOCUMENTS_DIR, 0775, true);
    }

    move_uploaded_file($file['tmp_name'], document_path($invoiceNumber));
}

function delete_document(string $invoiceNumber): void
{
    $path = document_path($invoiceNumber);
    if (is_file($path)) {
        unlink($path);
    }
}
