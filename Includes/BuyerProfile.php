<?php
if (isset($_SESSION['phonenumber'])) {
echo "../BuyerPortal2/BuyerProfile.php";
}
else {
echo "../auth/BuyerLogin.php";
}
?>