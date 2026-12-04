<div class="profile_body">
    <?php
    $ch = curl_init('https://api.restcountries.com/countries/v5?q=canada');
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer rc_live_7de2e481afb2469fb2e9ccef3cbc9e97']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $data = json_decode(curl_exec($ch), true);

    echo $data;
?>
</div>

<?php /* api code/key rc_live_7de2e481afb2469fb2e9ccef3cbc9e97*/?>