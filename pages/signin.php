<?php 
include __DIR__ . "/../controller/signinController.php";
?>
   
   
   
   
<form method="POST"  class="signin h-[300px] w-[400px] bg-white flex flex-col rounded-xl p-[25px] gap-[20px] ml-[38%] border shadow ">
    <h1 class="font-bold text-3xl">Log in</h1>
    <input type="email" placeholder="Enter your email" required class="w-[100%] h-[50px] pl-[10px] rounded border border-[2px]">
    <h6><?php echo isset($erreursSignin['erreurEmail']) ? $erreursSignin['erreurEmail'] : "" ?></h6>
    <input type="password" placeholder="Enter the password" required class="w-[100%] h-[50px] pl-[10px] rounded border border-[2px]">
    <h6><?php echo isset($erreursSignin['erreurPassword']) ? $erreursSignin['erreurPassword'] : "" ?></h6>
    <input type="submit" value="Log in" required class="w-[100%] h-[50px] bg-[#12ABC4] pl-[10px] rounded flex justify-center text-xl">
</form>

<!-- w-[100%] h-[100vh] flex justify-center items-center bg-[#0D2831] -->