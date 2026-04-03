<?php
    include "components/core.php";
    
if($_POST){
    $users = $link->query("SELECT * FROM `users` 
        WHERE `login` = '{$_POST['login']}'");
    if($users->num_rows == 0){
        $link->query("INSERT INTO `users`(`fullname`, `email`, `login`, `password`)
        VALUES (
            '{$_POST['fullname']}',
            '{$_POST['email']}',
            '{$_POST['login']}',
            '{$_POST['password']}'
        )");
    }else{
        $error = "This user already exists!";
    }
    header("Location: login.php");
}

include "components/header.php";
?>
<main class="cont">
        <div class="pre-beat-cont">
        <div class="pre-beat-tit">
            <h2>Welcome</h2>
        </div>
<div class="log-form-cont">
    <p>Sing Up</p>
    <form action="" method="post">
        <input type="text" id="fullname" name="fullname" placeholder="fullname" required>
        <input type="email" id="email" name="email" placeholder="mail" required>
        <input type="text" id="login" name="login" placeholder="login" required>
        <input type="password" id="password" name="password" placeholder="paswword" required>
        <div>
        <button type="submit">
            Confirm
        </button>
    <a href="login.php">
        <button type="button">
            Have an account?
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