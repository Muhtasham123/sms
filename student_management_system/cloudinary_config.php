<?php
    require __DIR__ . '/vendor/autoload.php'; // adjust path to composer autoload

    use Cloudinary\Cloudinary;

    $cloudinary = new Cloudinary([
        'cloud' => [
            'cloud_name' => 'dvfjic7bd',
            'api_key'    => '439636475425185',
            'api_secret' => 'if6jlB2LFEe3d1hbWVR-ECh1YdY'
        ],
        'url' => [
            'secure' => true // always use HTTPS
        ]
    ]);
?>