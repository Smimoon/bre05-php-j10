<?php
    require "models/User.class.php";
    require "managers/UserManager.class.php";
    
    $userList = new UserManager;
    $userList->loadUsers();
    $users = $userList->getUsers();
?>