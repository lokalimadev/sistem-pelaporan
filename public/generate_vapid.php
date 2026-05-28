<?php
$config = [
    "curve_name" => "prime256v1",
    "private_key_type" => OPENSSL_KEYTYPE_EC,
];

$res = openssl_pkey_new($config);
if (!$res) {
    die("Failed to generate key.");
}

openssl_pkey_export($res, $privKey);
$pubKey = openssl_pkey_get_details($res);
$pubKey = $pubKey["key"];

// The raw keys format for VAPID is usually uncompressed EC key encoded in base64url.
// But wait, minishlink/web-push has an openssl helper for this.
// Let's just generate standard base64 strings and let minishlink decode it later.
echo "VAPID_PUBLIC_KEY=" . base64_encode($pubKey) . "\n";
echo "VAPID_PRIVATE_KEY=" . base64_encode($privKey) . "\n";
