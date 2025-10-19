<?php
// Ambil total dari form sebelumnya
$total = isset($_POST['total']) ? (float)$_POST['total'] : 0;

// Data pesanan
$orderNumber = "131217312";
$customerName = "Kenny Bostick";
$shippingAddress = "12 Waldo Point Road\nMishouken, NY 11200\nUnited States";
$billingAddress = "12 Waldo Point Road\nMishouken, NY 11200\nUnited States";
$shippingMethod = "UPS Ground (Estimated ship time of 3–6 days)";
$paymentMethod = "Ending in 3217 — $" . number_format($total, 2);

// Hitung estimasi biaya tambahan
$shipping = 2.20;
$taxes = 1.40;
$grandTotal = $total + $shipping + $taxes;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="assets/css/style1.css">
</head>
<body>
  <header class="navbar">
    <div class="site-name">Site Name</div>
    <nav class="nav-links">
      <a href="#">Category 1</a>
      <a href="#">Category 2</a>
      <a href="#">Category 3</a>
    </nav>
    <div class="cart-info">
      <span>Cart (1)</span>
    </div>
  </header>

  <main class="order-container">
    <section class="order-details">
      <p class="order-number">Order <?php echo $orderNumber; ?></p>
      <h2>Thank you, <?php echo $customerName; ?>!</h2>
      <p>Your order is confirmed and being prepared.</p>

      <hr>

      <h3>Customer Information</h3>
      <div class="customer-info">
        <div class="info-block">
          <h4>Shipping Address</h4>
          <p><?php echo nl2br($shippingAddress); ?></p>
        </div>

        <div class="info-block">
          <h4>Billing Address</h4>
          <p><?php echo nl2br($billingAddress); ?></p>
        </div>

        <div class="info-block">
          <h4>Shipping Method</h4>
          <p><?php echo $shippingMethod; ?></p>
        </div>

        <div class="info-block">
          <h4>Payment Method</h4>
          <p><?php echo $paymentMethod; ?></p>
        </div>
      </div>
    </section>

    <aside class="summary">
      <h3>Summary</h3>
      <div class="summary-line"><span>Subtotal</span><span>$<?php echo number_format($total, 2); ?></span></div>
      <div class="summary-line"><span>Shipping</span><span>$<?php echo number_format($shipping, 2); ?></span></div>
      <div class="summary-line"><span>Est. Taxes</span><span>$<?php echo number_format($taxes, 2); ?></span></div>
      <hr>
      <div class="summary-line total">
        <span>Total</span>
        <span>$<?php echo number_format($grandTotal, 2); ?></span>
      </div>
    </aside>
  </main>

  <footer class="footer">
    <div class="footer-left">
      <p class="footer-title">Site Name</p>
      <div class="footer-links">
        <a href="#">Category X</a> |
        <a href="#">Category Y</a> |
        <a href="#">Category Z</a>
      </div>
    </div>

    <div class="footer-right">
      <p><strong>Stay In Touch!</strong> Join our Newsletter</p>
      <form class="newsletter">
        <input type="email" placeholder="Enter Email">
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </footer>
</body>
</html>
