<?php
/**
 * Easy cryptography functions.
 *
 * Uses Sodium because OpenSSL and RSA make me uncomfortable.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */


// 404 if page is accessed directly
if (strpos($_SERVER['REQUEST_URI'], 'crypto.php')) {
  header("HTTP/1.1 404 Not Found");
  include '404.php';
  exit;
}

/**
 * Encrypts using XChaCha20 with Poly1305 hash for AEAD. Ciphertext and nonce
 * are Base64 encoded and concatenated with a '.' separator.
 *
 * @param string  $plaintext  Plaintext
 *
 * @return string
 */
function encrypt($plaintext) {
  $key = sodium_hex2bin(getenv("SODIUM_KEY"));
  $nonce = random_bytes(24);
  $ciphertext = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
    $plaintext,
    "",
    $nonce,
    $key
  );
  $nonce = sodium_bin2base64($nonce, SODIUM_BASE64_VARIANT_URLSAFE);
  $ciphertext = sodium_bin2base64($ciphertext, SODIUM_BASE64_VARIANT_URLSAFE);
  return $ciphertext . "." . $nonce;
}

/**
 * Decrypts using XChaCha20 with Poly1305 hash for AEAD. Ciphertext and nonce
 * are extracted from a string and decoded from Base64.
 *
 * @param string  $ciphertext Ciphertext
 *
 * @return string
 */
function decrypt($ciphertext) {
  $key = sodium_hex2bin(getenv("SODIUM_KEY"));
  $strs = explode(".", $ciphertext, 2);
  $ciphertext = sodium_base642bin($strs[0], SODIUM_BASE64_VARIANT_URLSAFE);
  $nonce = sodium_base642bin($strs[1], SODIUM_BASE64_VARIANT_URLSAFE);
  $plaintext = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
    $ciphertext,
    "",
    $nonce,
    $key
  );
  return $plaintext;
}

?>