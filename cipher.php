<?php
function encrypt_test($data_val)
{
   $data = $data_val;
   $key="saaaaaaaaaaaafaaaaaaaaaaa";
   do {
      $len_aes=openssl_cipher_iv_length('aes-256-cbc');
      $iv = openssl_random_pseudo_bytes($len_aes);
      $encrypted=openssl_encrypt($data, "aes-256-cbc", $key, 0, $iv);
      $string_enc=$encrypted."::".$iv;
      $valor =  base64_encode($string_enc);
   } while (findPus($valor)!="");
   return $valor;
}
function findPus($caracter) {
   $findme = '+';
   return strpos($caracter, $findme);
}

function decrypt_test($data)
{
   $key="saaaaaaaaaaaafaaaaaaaaaaa";
   list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
   return openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);
}

//var_dump($argv);
$usernew=$argv[1];
echo encrypt_test($usernew);
?>
