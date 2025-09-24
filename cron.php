<?php
    // set post fields
    
    $stored_token = 'Vq3LWCvuwvZ8oqKaMchJ938xuUDBSRawwuLFamK4CxHiZDikEzWRG0GASIuj17SxeIjbodCMaLs7DZUlgK1FZmjIG5rX5D027V0QVDVcR0u74CAImgA7IVcBTMJW1dE7lAld9uD1AGfgVZApe71x7ToipL7EHrkoI1vrfBbVpdPeiIcPs9uFMrYwjBKrw70r7WiGeeca6R8lme7CtvcKAKQ3lapFaxhf41ff9EpgxidaoVRGHHtYEhwYjubfAIeZMw6xsJMRSrhuBg3vE0zpf8GTRXhgP6KecZwAKVTmq3DMzKS6xjEGgobOx9Pr2UwaZBKBWDbCCaQ2UoEmWS1syfLsxX6ouojoPvRF4Oq7lv89gY5S2EB5o6rO874DUYIm2jYiSZKgUWKRZhP2hGVyFgIAErcyPzxUAD1QAeKqZxCjKxisbzVVtGHbocab3MGRYxBeBIIQsw6DroA7ZqYS4WkALB0AtjjMjSd';
    $post = [
        'username' => 'user1',
        'password' => 'passuser1',
        'gender'   => 1,
        'cron_token' => $stored_token
    ];
    
    
    $ch = curl_init('https://nextcomltd.com/index.php?route=account/crontransaction');
    
    curl_setopt( $ch, CURLOPT_POST, 1);
    curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt( $ch, CURLOPT_HEADER, 0);
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $post);

    
    // execute!
    $response = curl_exec($ch);
    
    curl_close($ch);
    
?>