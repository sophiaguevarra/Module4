<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['username'] == "Sophia" && $_POST['password'] == "123") {
        $_SESSION['logged_in'] = true;
        header("Location: account.php");
        exit;
    } else {
        $error = "Wrong username or password.";
    }
}
include 'includes/header.php';
?>

<div style="position:relative; min-height:100vh; background-image:url('img/bg.png'); background-size:cover; background-position:center; display:flex; justify-content:center; align-items:center;">

    
    <img src="img/logo (1).png" alt="Bank Logo" style="position:absolute; top:20px; left:20px; width:120px;">

    <div style="background-color:rgba(21,74,109,0.9); padding:40px 50px; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.5); text-align:center; color:white; min-width:300px;">

        <h2 style="margin-bottom:20px; text-shadow:1px 1px 3px black;">Login</h2>

        <form method="post">
            Username: <br>
            <input type="text" name="username" style="width:100%; padding:8px; margin:8px 0; border-radius:4px; border:none;"><br>

            Password: <br>
            <input type="password" name="password" style="width:100%; padding:8px; margin:8px 0; border-radius:4px; border:none;"><br><br>

            <button type="submit" style="width:100%; padding:10px; border:none; border-radius:4px; background-color:#0f3656; color:white; font-weight:bold; cursor:pointer;">Login</button>
        </form>

        <?php if (!empty($error)) echo "<p style='color:orange; margin-top:10px; text-shadow:1px 1px 2px black;'>$error</p>"; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
