<?php 
Class Login {
    public static function isLoggedIn() {
        //database details redacted
		$db = new DB("xxxxx", "xxxxx", "xxxxx", "xxxxx"); 
        if (isset($_COOKIE['SNID'])) {
            if ($db->query('SELECT user_id FROM login_tokens WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])))) {
                $userid = $db->query('SELECT user_id FROM login_tokens WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])))[0]['user_id'];

                if (isset($_COOKIE['SNID_'])) {
                    return $userid;
                } else {
                    $cstrong = True;
                    $token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
                    $db->query('INSERT INTO login_tokens VALUES (\'\', :token, :user_id)', array(':token'=>sha1($token), ':user_id'=>$userid));
                    $db->query('DELETE FROM login_tokens WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])));

                    setcookie("SNID", $token, [
                        'expires'  => time() + 60 * 60 * 24 * 7,
                        'path'     => '/',
                        'domain'   => '',
                        'secure'   => false,
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);

                    setcookie("SNID_", '1', [
                        'expires'  => time() + 60 * 60 * 24 * 3,
                        'path'     => '/',
                        'domain'   => '',
                        'secure'   => false,
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);

                    return $userid;
                }
            }
        }

        return false;
    }
}
?>