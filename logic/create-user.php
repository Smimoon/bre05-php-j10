<?php
    require "../models/User.class.php";
    require "../managers/UserManager.class.php";
    $newUser = new User($_POST["username"], $_POST["email"], $_POST["password"], $_POST["role"]);
    
    $userManager = new UserManager();
    
    $userManager->saveUser($newUser);
    
    header('Location: ../index.php');

?>
