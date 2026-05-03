<?php
$room = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789'),0,8);
header("Location: /meet/$room");
exit;
?>