<?php 
// Nilai awal
$harga = 20;
$nom = isset($_POST['nom']) ? (int)$_POST['nom'] : 1;
$subtotal = $nom * $harga;
$total = $subtotal;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Overluck Collection</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header>
    <div>
      <h1>Overluck Collection</h1>
    </div>

    <ul>
      <li><a href="#">Category 1</a></li>
      <li>|</li>
      <li><a href="#">Category 2</a></li>
      <li>|</li>
      <li><a href="#">Category 3</a></li>
    </ul>

    <div class="right-section">
      <i class='bx bx-search'></i>
      <i class='bx bx-cart'></i>
      <a href="#">Cart (1)</a>
    </div>
  </header>

  <form class="cart" action="output.php" method="post">
    <h2>Your Cart</h2>
    <div class="cart-container">
      <!-- KIRI -->
      <div class="cart-items">
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Price</th>
              <th>Quantity</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="item-info">
                <img src="assets/img/image1.png" alt="" class="item-img">
                <div class="item-details">
                  <p>T-Shirt</p>
                  <p style="font-size: 14px; color: #666;">Size: Small</p>
                </div>
              </td>
              <td class="price" data-price="<?php echo $harga; ?>">$<?php echo $harga; ?>.00</td>
              <td>
                <input 
                  type="number" 
                  value="<?php echo $nom; ?>" 
                  min="1" 
                  class="qty-input" 
                  name="nom"
                  id="nom"
                >
              </td>
            </tr>
          </tbody>
        </table>
        
        <div class="subtotal">Subtotal: $<span id="subtotal"><?php echo $subtotal; ?></span>.00</div>
      </div>
      
      <!-- KANAN -->
      <div class="summary">
        <h3>Summary (<span id="jumlah-item"><?php echo $nom; ?></span> item)</h3>
        <div><span>Subtotal</span><span>$<span id="summary-subtotal"><?php echo $subtotal; ?></span>.00</span></div>
        <div><span>Shipping</span><span>-</span></div>
        <div><span>Est. Taxes</span><span>-</span></div>
        <hr>
        <div class="total"><span>Total</span><span>$<span id="summary-total"><?php echo $total; ?></span>.00</span></div>

        <!-- data total dikirim ke output.php -->
        <input type="hidden" name="total" id="hidden-total" value="<?php echo $total; ?>">
        <input type="submit" value="Check" class="checkout-btn">
      </div>
    </div>
  </form>

  <footer>
    <div class="footer-left">
      <h3>Site Name</h3>
      <div class="footer-categories">
        <a href="#">Category X</a> <span>|</span>
        <a href="#">Category Y</a> <span>|</span>
        <a href="#">Category Z</a>
      </div>  
    </div>

    <div class="footer-right">
      <p><strong>Stay In Touch!</strong> Join our Newsletter:</p>
      <form class="newsletter">
        <input type="email" placeholder="Enter Email" required>
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </footer>

  <script>
    const qtyInput = document.querySelector('.qty   -input');
    const priceElement = document.querySelector('.price');
    const subtotalElement = document.getElementById('subtotal');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryTotal = document.getElementById('summary-total');
    const jumlahItem = document.getElementById('jumlah-item');
    const hiddenTotal = document.getElementById('hidden-total');

    qtyInput.addEventListener('input', function() {
      const qty = parseInt(qtyInput.value) || 1;
      const price = parseFloat(priceElement.dataset.price);
      const subtotal = qty * price;

      subtotalElement.textContent = subtotal.toFixed(2);
      summarySubtotal.textContent = subtotal.toFixed(2);
      summaryTotal.textContent = subtotal.toFixed(2);
      jumlahItem.textContent = qty;
      hiddenTotal.value = subtotal.toFixed(2); // kirim ke output.php
    });
  </script>
</body>
</html>
