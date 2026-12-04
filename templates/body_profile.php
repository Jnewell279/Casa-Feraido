<div class="profile_body profile_col">
    <div></div>
    <div class="profile_icon">
        <img src="images/profile_image.png" alt="" height="400px" width="auto"border-radius="100%">
        <?php

        if (isset($_POST['end_session'])) {
            session_destroy(); 
            header('Location: index.php');
            exit();
        }
        ?>

        <!-- Your HTML goes below the PHP -->
        <form method="post">
            <button type="submit" name="end_session" class="profile_logout">Log Out</button>
        </form>

    </div>
    <div></div>
    <div class="profile_row">
        <div class="profile_info">user info and below
            <?php
                print_r($_SESSION["username"]);
            ?>
        </div>
        <div class="profile_info">here too</div>
    </div>

</div>

