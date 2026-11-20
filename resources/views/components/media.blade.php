@php
    $mediaPath = trim((string) ($path ?? ''));
    $mediaPath = str_replace('\\', '/', $mediaPath);

    // Normalize paths accidentally saved with Laravel storage prefixes.
    foreach (['app/storage/app/public/', 'storage/app/public/', 'app/public/', 'public/storage/', 'storage/'] as $prefix) {
        if (str_starts_with($mediaPath, $prefix)) {
            $mediaPath = substr($mediaPath, strlen($prefix));
        }
    }

    if (str_starts_with($mediaPath, 'public/')) {
        $mediaPath = substr($mediaPath, 7);
    }

    $mediaUrl = null;

    if ($mediaPath !== '') {
        if (str_starts_with($mediaPath, 'assets/')) {
            $mediaUrl = asset($mediaPath);
        } elseif (preg_match('/^https?:\\/\\//i', $mediaPath)) {
            $mediaUrl = $mediaPath;
        } elseif (config('filesystems.disks.public.driver') === 's3') {
            $endpoint = rtrim((string) config('filesystems.disks.public.endpoint'), '/');
            $bucket = (string) config('filesystems.disks.public.bucket');

            // Supabase S3 endpoint is not the public object endpoint.
            $endpoint = preg_replace('#/storage/v1/s3$#', '', $endpoint);

            if ($endpoint !== '' && $bucket !== '') {
                $encodedPath = implode('/', array_map('rawurlencode', explode('/', ltrim($mediaPath, '/'))));
                $mediaUrl = $endpoint . '/storage/v1/object/public/' . rawurlencode($bucket) . '/' . $encodedPath;
            } else {
                $mediaUrl = \\Illuminate\\Support\\Facades\\Storage::disk('public')->url($mediaPath);
            }
        } else {
            $mediaUrl = \\Illuminate\\Support\\Facades\\Storage::disk('public')->url($mediaPath);
        }
    }
@endphp
@if($mediaUrl)
    <img src="{{ $mediaUrl }}" alt="{{ $alt ?? '' }}" @if(!empty($class)) class="{{ $class }}" @endif loading="{{ $loading ?? 'lazy' }}" decoding="async">
@endif
