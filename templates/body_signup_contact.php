<?php require_once 'processes/process_api_calling_codes.php';?>

<div class="body_signup_col">
    <div></div>
    <div class="body_main">
        <form action="processes/process_signup_contact.php" method="post" class="body_signup_form">
            <p>
                <label for="phone_number" class="body_signup_label">Phone nmuber</label>
                <input placeholder="" list="phone_number">
                <datalist id="phone_number">
                    <?php foreach (array_map(null, $unique_code, $unique_name) as [$code, $name]):?>
                        <option value="<?= htmlspecialchars($code); ?>" label="<?= htmlspecialchars($name)?>">
                    <?php endforeach; ?>
                </datalist>
                <input placeholder="7123 456789" type="integer" name="phone_number" class="body_signup_box" required></p>
            <p>
                <label for="email" class="body_signup_label">Email</label>
                <input placeholder="Email@email.com" type="text" name="email" class="body_signup_box" required></p>
            <input type="submit" value="Continue">
            
        </form>
    </div>
    <div></div>
</div>