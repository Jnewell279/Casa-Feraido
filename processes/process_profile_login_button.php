<?php
if (isset($_SESSION['username'])){
    echo '<button class="nav_button"><a href="profile_page.php">Profile</a></button>';
} else{
    echo '<button class="nav_button"><a href="login_page.php">Login</a></button>';
}
?>