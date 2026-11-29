<?php

umask(0077);

$url = getenv('APP_URL');

if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)
    || ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
    throw new RuntimeException('APP_URL must be a full http:// or https:// URL.');
}

$directory = dirname(__DIR__).'/storage/app/private';

if (! is_dir($directory) && ! mkdir($directory, 0700, true)) {
    throw new RuntimeException('Could not create the private storage directory.');
}

$path = $directory.'/installation.env';
$lock = fopen($directory.'/installation.lock', 'c');

if ($lock === false || ! flock($lock, LOCK_EX)) {
    throw new RuntimeException('Could not lock installation setup.');
}

try {
    if (! is_file($path)) {
        $loginKey = bin2hex(random_bytes(32));
        $appKey = 'base64:'.base64_encode(random_bytes(32));
        $hash = password_hash($loginKey, PASSWORD_BCRYPT);

        $contents = "APP_KEY={$appKey}\nUPLOAD_KEY_HASH='{$hash}'\n";
        $temporary = $path.'.tmp';

        if (file_put_contents($temporary, $contents) !== strlen($contents)
            || ! rename($temporary, $path)) {
            throw new RuntimeException('Could not save installation credentials.');
        }

        echo "Upload login key (save this; shown only on first setup):\n{$loginKey}\n";
    }
} finally {
    flock($lock, LOCK_UN);
    fclose($lock);
}
