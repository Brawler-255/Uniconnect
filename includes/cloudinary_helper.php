<?php
/**
 * Minimal Cloudinary upload helper using the raw REST API (signed upload).
 * No Composer / SDK needed — just cURL, which every PHP install has.
 *
 * Reads credentials from environment variables (set these in Render):
 *   CLOUDINARY_CLOUD_NAME
 *   CLOUDINARY_API_KEY
 *   CLOUDINARY_API_SECRET
 */

function cloudinary_config_ok(): bool {
    return getenv('CLOUDINARY_CLOUD_NAME') && getenv('CLOUDINARY_API_KEY') && getenv('CLOUDINARY_API_SECRET');
}

/**
 * Upload a local tmp file to Cloudinary.
 *
 * @param string $tmpPath   The PHP tmp upload path ($_FILES[...]['tmp_name'])
 * @param string $folder    Cloudinary folder, e.g. "uniconnect/notes"
 * @param string $publicId  Optional custom public_id (no extension)
 * @return string|null      The secure_url on success, null on failure
 */
function cloudinary_upload_file(string $tmpPath, string $folder, string $publicId = ''): ?string {
    if (!cloudinary_config_ok()) {
        return null;
    }

    $cloudName = getenv('CLOUDINARY_CLOUD_NAME');
    $apiKey    = getenv('CLOUDINARY_API_KEY');
    $apiSecret = getenv('CLOUDINARY_API_SECRET');

    $timestamp = time();

    // Params that go into the signature MUST be sorted alphabetically by key,
    // and only params actually sent (besides file/api_key/signature) count.
    $paramsToSign = [
        'folder'    => $folder,
        'timestamp' => $timestamp,
    ];
    if ($publicId !== '') {
        $paramsToSign['public_id'] = $publicId;
    }
    ksort($paramsToSign);

    $toSign = '';
    foreach ($paramsToSign as $k => $v) {
        $toSign .= ($toSign === '' ? '' : '&') . $k . '=' . $v;
    }
    $signature = sha1($toSign . $apiSecret);

    $postFields = [
        'file'      => new CURLFile($tmpPath),
        'api_key'   => $apiKey,
        'timestamp' => $timestamp,
        'signature' => $signature,
        'folder'    => $folder,
    ];
    if ($publicId !== '') {
        $postFields['public_id'] = $publicId;
    }

    $ch = curl_init("https://api.cloudinary.com/v1_1/{$cloudName}/auto/upload");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode >= 300) {
        return null;
    }

    $data = json_decode($response, true);
    return $data['secure_url'] ?? null;
}

/**
 * Turn a stored path into a usable <a href>/<img src> URL.
 * - If it's already a full Cloudinary/http URL, return as-is.
 * - Otherwise (legacy local uploads), prefix with ../ for the old behavior.
 */
function asset_url(?string $path): string {
    if (!$path) {
        return '';
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return '../' . $path;
}
