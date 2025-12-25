
    <?php
    include __DIR__ . "/../controller/signupController.php";
    ?>
    
    
<form method="POST" class="signin min-h-[350px] w-[400px] bg-white flex flex-col rounded-xl p-[25px] gap-[20px] flex items-center ml-[38%] border shadow">
    <h1 class="font-bold text-3xl text-[#12ABC4]">Sign up</h1>
    <input type="text" placeholder="Name" name="name" required class="w-[100%] h-[50px] pl-[10px] rounded border-b border-b-[2px] border-black">
    <h6 class="text-red-500 text-sm"><?php echo isset($erreursSignup['erreurName']) ? $erreursSignup['erreurName'] : "" ?></h6>
    <input type="email" placeholder="Email" name="email" required class="w-[100%] h-[50px] pl-[10px] rounded border-b border-b-[2px] border-black">
    <h6 class="text-red-500 text-sm"><?php echo isset($erreursSignup['erreurEmail']) ? $erreursSignup['erreurEmail'] : "" ?></h6>
    <input type="password" placeholder="Password" name="password" required class="w-[100%] h-[50px] pl-[10px] rounded border-b border-b-[2px] border-black">
    <h6><?php echo isset($erreursSignup['erreurPassword']) ? $erreursSignup['erreurPassword'] : "" ?></h6>
    <input type="submit" value="Sign up" required class="w-[100%] h-[50px] bg-[#12ABC4] pl-[10px] text-white rounded flex justify-center text-xl">
</form>

<!-- w-[100%] h-[100vh] flex justify-center items-center bg-[#0D2831] -->