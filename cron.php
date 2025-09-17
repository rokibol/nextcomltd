<?php
    // set post fields
    
    $stored_token = 'ShlkqKdmLljJoBvfKXc9dGLUK4pWOfZtSPucyojX7P0IZM8wEMfivbiBmzaTL9zOL3V8KZvRrYMAwSHcL7lM1iczDOLY9zY7mLmP9H3KkCr3pZHD71dBk3uFiWSX8sBXClZmZzxsE93j2eqeXizAAX70XgYHPsYsqE7pbmRr4MlqPKooMegoCVGWdjPCrC';
    $post = [
        'username' => 'user1',
        'password' => 'passuser1',
        'gender'   => 1,
        'cron_token' => $stored_token
    ];
    
    
    $ch = curl_init('https://beecombd.com/index.php?route=account/crontransaction');
    
    curl_setopt( $ch, CURLOPT_POST, 1);
    curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt( $ch, CURLOPT_HEADER, 0);
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $post);

    
    // execute!
    $response = curl_exec($ch);
    
    curl_close($ch);
    
?>