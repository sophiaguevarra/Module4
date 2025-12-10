<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = array(
    new Account(10010001, "Checking", 2500),
    new Account(10010002, "Savings", 12000),
    new Account(10010003, "Time Deposit", 50000),
    new Account(10010004, "Business", 20000)
);

// Customer info
$customer = new Customer("Sophia", "Guevarra", "sophiaguevarra@gmail.com", $accounts);

include 'includes/header.php';
?>

<div style="position:relative; min-height:100vh; background-image:url('img/bg.png'); background-size:cover; background-position:center;">

    <img src="img/logo (1).png" alt="Bank Logo" style="position:absolute; top:20px; left:20px; width:120px;">

    <div style="display:flex; justify-content:center; flex-direction:column; align-items:center; padding-top:100px;">

        <h2 style="color:white; text-shadow:1px 1px 3px black;">Name: <?php echo $customer->getFullName(); ?></h2>

        <table border="1" 
               style="border-collapse:collapse; text-align:center; background-color:rgba(21,74,109,0.9); color:white; box-shadow:0 0 10px rgba(0,0,0,0.5); width:70%;">

            <tr style="background-color:rgba(15,54,86,0.9);">
                <th>Account Number</th>
                <th>Account Type</th>
                <th>Balance</th>
            </tr>

            <?php 
            $rowColor = false;
            foreach ($customer->accounts as $acc): 
                $rowColor = !$rowColor;
                $bgColor = $rowColor ? 'rgba(26,74,115,0.8)' : 'rgba(18,80,130,0.8)';
                $balanceColor = $acc->balance >= 0 ? 'white' : 'orange';
            ?>
                <tr style="background-color:<?php echo $bgColor; ?>;">
                    <td><?php echo $acc->number; ?></td>
                    <td><?php echo $acc->type; ?></td>
                    <td style="color:<?php echo $balanceColor; ?>;">
                        ₱<?php echo number_format($acc->balance, 2); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <a href="logout.php" style="color:white; font-weight:bold; text-shadow:1px 1px 2px black;">Logout</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
