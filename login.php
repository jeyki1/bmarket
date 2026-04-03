<?php
    include "components/core.php";

if($_POST){
    $users = $link->query("SELECT * FROM `users` 
        WHERE `login` = '{$_POST['login']}'
            AND `password` = '{$_POST['password']}'");
        if($users->num_rows !=0){
            $user = $users->fetch_assoc();
            $_SESSION['user'] = [
                'id' =>$user['id'],
                'role' =>$user['role_id'],
            ];
            header("Location: basket.php");
        }else{
            $error = "Incorrect login or password";
        }
}
include "components/header.php";
?>
<main class="cont">
        <div class="pre-beat-cont">
        <div class="pre-beat-tit">
            <h2>Welcome</h2>
        </div>
<div class="log-form-cont">
    <p>Log In</p>
    <form action="" method="post">
        <input type="login" id="login" name="login" placeholder="login" required>
        <input type="password" id="password" name="password" placeholder="paswword" required>
        <div>
        <button type="submit">
            Confirm
        </button>
    <a href="singup.php">
        <button type="button">
            No account?
        </button>
    </a>
        </div>
    </a>
    </form>
<p class="comment">
    By creating an account and/or logging in, you agree to the terms of use and privacy policy of PPM Market
</p>
</div>
</div>
</main>
<script src="assets/scripts/main.js"></script>
</body>
</html>