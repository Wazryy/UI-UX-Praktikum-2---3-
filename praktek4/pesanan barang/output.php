<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $akun = htmlspecialchars($_POST['akun']);
    $bank = htmlspecialchars($_POST['bank']);
    $holder = htmlspecialchars($_POST['holder']);
    $transaction = htmlspecialchars($_POST['transaction']);
    $mobile = htmlspecialchars($_POST['mobile']);
    $email = htmlspecialchars($_POST['email']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Nabr Link</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div>
        <nav class="navbar">
            <div class="bungkus-navbar">
                <ul class="isi-navbar">
                    <li><a href="#"><p>Home</p></a></li>
                    <li><p>|</p></li>
                    <li><a href="#"><p>Generate Link</p></a></li>
                    <li><p>|</p></li>
                    <li><a href="#"><p>Transaction History</p></a></li>
                    <li><p>|</p></li>
                    <li><a href="#"><p>Policy</p></a></li>
                    <li><p>|</p></li>
                    <li><a href="#"><p>Logout</p></a></li>
                </ul>
            </div>
        </nav>

        <?php
        // Check if form was submitted
        $isSubmitted = $_SERVER["REQUEST_METHOD"] == "POST";
        
        // Get form values if submitted, otherwise set to empty
        $title = $isSubmitted ? htmlspecialchars($_POST['title']) : '';
        $description = $isSubmitted ? htmlspecialchars($_POST['description']) : '';
        $akun = $isSubmitted ? htmlspecialchars($_POST['akun']) : '';
        $bank = $isSubmitted ? htmlspecialchars($_POST['bank']) : '';
        $holder = $isSubmitted ? htmlspecialchars($_POST['holder']) : '';
        $transaction = $isSubmitted ? htmlspecialchars($_POST['transaction']) : '';
        $mobile = $isSubmitted ? htmlspecialchars($_POST['mobile']) : '';
        $email = $isSubmitted ? htmlspecialchars($_POST['email']) : '';
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <section class="isi-web">
                <div class="pembungkus">
                    <!-- Bagian kiri -->
                    <div class="isi-web-kiri">
                        <div class="preview-box"></div>
                        <input type="file" class="upload-button" <?php if(!$isSubmitted) echo 'required'; ?>>
                    </div>

                    <!-- Bagian kanan -->
                    <div class="isi-web-kanan">
                        <table>
                            <tr>
                                <td><p>Title Here</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <input type="text" name="title" id="title" placeholder="Masukan Title" required>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $title; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Description</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <textarea name="description" id="description" cols="30" rows="4" placeholder="Masukan Deskripsi untuk barang" required></textarea>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $description; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Account Number</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <input type="text" name="akun" id="akun" placeholder="Masukan No akun anda" required>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $akun; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Bank</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <select name="bank" id="bank">
                                            <option value="HSBC">HSBC</option>
                                            <option value="BRI">BRI</option>
                                            <option value="BCA">BCA</option>
                                            <option value="Mandiri">Mandiri</option>
                                            <option value="BNI">BNI</option>
                                        </select>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $bank; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Account Holder</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <input type="text" name="holder" id="holder" placeholder="Masukan akun holder" required>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $holder; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Transaction</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <input type="number" name="transaction" id="transaction" placeholder="1" required>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $transaction; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Send to Mobile Phone</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <input type="text" name="mobile" id="mobile" placeholder="Masukan No telp anda " required>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $mobile; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><p>Send to Email</p></td>
                                <td>
                                    <?php if(!$isSubmitted): ?>
                                        <input type="email" name="email" id="email" placeholder="masukan akun kamu" required>
                                    <?php else: ?>
                                        <div class="output-display" style="display: block;"><?php echo $email; ?></div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>

                        <!-- Tombol di bawah -->
                        <div class="tombol-bawah">
                            <?php if(!$isSubmitted): ?>
                                <button type="submit" class="generate-btn">Generate Nabr Link</button>
                            <?php else: ?>
                                <p>Form submitted successfully!</p>
                                <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">Submit another form</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        </form>
    </div>
</body>
</html>