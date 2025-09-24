<?php
if (strpos($_SERVER['REQUEST_URI'], 'crypto.php')) {
  header("HTTP/1.1 404 Not Found");
  include '404.php';
  exit;
}

function encrypt($plaintext) {
  $key = sodium_hex2bin(getenv("SODIUM_KEY"));
  $nonce = random_bytes(24);
  $ciphertext = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt($plaintext, "", $nonce, $key);
  $nonce = sodium_bin2base64($nonce, SODIUM_BASE64_VARIANT_URLSAFE);
  $ciphertext = sodium_bin2base64($ciphertext, SODIUM_BASE64_VARIANT_URLSAFE);
  return $ciphertext . "." . $nonce;
}

function decrypt($ciphertext) {
  $key = sodium_hex2bin(getenv("SODIUM_KEY"));
  $exploded = explode(".", $ciphertext, 2);
  $ciphertext = sodium_base642bin($exploded[0], SODIUM_BASE64_VARIANT_URLSAFE);
  $nonce = sodium_base642bin($exploded[1], SODIUM_BASE64_VARIANT_URLSAFE);
  $plaintext = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt($ciphertext, "", $nonce, $key);
  return $plaintext;
}

?>