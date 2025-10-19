<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['name']);
  $address = htmlspecialchars($_POST['address']);
  $phone = htmlspecialchars($_POST['phone']);
  $email = htmlspecialchars($_POST['email']);
  $instructions = htmlspecialchars($_POST['delivery-instruction']);
  $crust = htmlspecialchars($_POST['pizza-crust']);
  $toppings = isset($_POST['toppings']) ? $_POST['toppings'] : [];
  $quantity = htmlspecialchars($_POST['quantity']);
} else {
  echo "<h2>Silakan isi form pemesanan terlebih dahulu.</h2>";
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Pemesanan Pizza Telah Berhasil</title>
</head>
<body>
  <fieldset style="margin: 40px auto; width: 50%; background-color:#ffffb4; border: 1px solid #ccc; padding: 20px;">
    <h1 style="text-align:center;">THANK YOU</h1>
    <hr style="border: 2px solid lightblue" />
    <p>Thank you for ordering from <b>Black Goose Bistro</b>. We have received the following information about your order:</p>
    
    <h3>Your Information</h3>
    <ul style="list-style:none; padding-left:0;">
      <li><b>Name:</b> <?= $name ?></li>
      <li><b>Address:</b> <?= $address ?></li>
      <li><b>Phone:</b> <?= $phone ?></li>
      <li><b>Email:</b> <?= $email ?></li>
    </ul>

    <p><b>Delivery instructions:</b> <?= $instructions ?></p>

    <h3>Your Pizza</h3>
    <ul style="list-style:none; padding-left:0;">
      <li><b>Crust:</b> <?= $crust ?></li>
      <li><b>Toppings:</b> <?= implode(", ", $toppings) ?></li>
      <li><b>Quantity:</b> <?= $quantity ?></li>
    </ul>

    <hr style="border: 1px solid lightsalmon" />
    <p>This site is for educational purposes only. No pizzas will be delivered.</p>
  </fieldset>
</body>
</html>
