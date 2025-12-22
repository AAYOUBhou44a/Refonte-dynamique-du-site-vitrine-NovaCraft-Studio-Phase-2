<?php 
include "auth.php";
//session_start();
?>


<div class="container h-[100%] w-[95%] flex flex-col gap-[30px] ml-[30px] mr-[30px] mt-[150px]">

    <div class="flex justify-between ">
        <div class="profile h-[80px] w-[80px] bg-black rounded-[50%] "></div>
        <a href="/novacraft2/logout.php" class="h-[40px] w-[80px] bg-blue-500 mt-[17px] text-white rounded">Log out</a>
    </div>
    <div class="flex justify-between">
        <h1>user name : </h1>
        <h1><?php echo htmlspecialchars($_SESSION['user_name'])?></h1>
    </div>
    <div class="flex justify-between">
        <h1>email : </h1>
        <h1><?php echo htmlspecialchars($_SESSION["user_email"]) ?></h1>
    </div>
    <hr>

</div>