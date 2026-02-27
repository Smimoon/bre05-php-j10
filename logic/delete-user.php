<?php
    require "../models/User.class.php";
    require "../managers/UserManager.class.php";
    
    $userId = $_GET['id'];
    $userDel = new User('', '', '', '');
    $userManager = new UserManager();
    $userDel->setId($userId);
    
    $userManager->deleteUser($userDel);
    
    header('Location: ../index.php');
?>