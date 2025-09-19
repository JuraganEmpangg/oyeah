<?php
include 'koneksi.php';

// Mendapatkan ID produk dari URL
$id = $_GET['id'];

// Mengambil data produk dari database                                                  
$query = "SELECT * FROM tb_produk WHERE id='$id'";
$simpan = mysqli_query($conn, $query)
$datwsa = mysqli_fetch_array($simpan);
                                                                                                                               
if (!$data) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Detail Produk">
    <meta name="author" content="Your Name">
    <title>Detail Produk - <?= $data['nama'] ?></title>
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-image {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body>
    <header data-bs-theme="dark">
        <div class="navbar navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a href="index.php" class="navbar-brand d-flex align-items-center">
                    <strong>Guitarrrrrr</strong>
                </a>
                <div class="cart-icon">
                    <button class="btn btn-outline-light" type="button" id="cartButton" data-bs-toggle="modal" data-bs-target="#cartModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                            <path d="M5.5 0a.5.5 0 0 1 .5.5v1h5V.5a.5.5 0 0 1 1 0v1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1h-1.5l-1.5 8H4.5l-1.5-8H1a1 1 0 0 1-1-1V1a1 1 0 0 1 1-1h4.5zM4 2H1v1h3l1.5 8h7l1.5-8h1V2h-1.5l-1.5 8H4.5L3 2H4z"/>
                        </svg>
                        <span class="cart-count">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <img src="img/<?= $data['foto'] ?>" alt="<?= $data['nama'] ?>" class="product-image">
            </div>
            <div class="col-md-6">
                <h1><?= $data['nama'] ?></h1>
                <p class="lead">Price: $<?= number_format($data['harga'], 2) ?></p>
                <p><?= $data['deskripsi'] ?></p>
                <button class="btn btn-primary" onclick="addToCart('<?= $data['nama'] ?>', <?= $data['harga'] ?>)">Add to Cart</button>
            </div>
        </div>
    </main>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Shopping Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody id="cartItems">
                            <!-- Cart items will be dynamically added here -->
                        </tbody>
                    </table>
                    <h5 id="cartTotal">Total: $0.00</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Checkout</button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let cartCount = 0;
        let cartItems = [];

        function addToCart(itemName, itemPrice) {
            cartCount++;
            document.querySelector('.cart-count').textContent = cartCount;

            // Add item to cart
            cartItems.push({ name: itemName, price: itemPrice, quantity: 1 });
            updateCart();
            alert(itemName + ' has been added to your cart!');
        }

        function updateCart() {
            const cartItemsContainer = document.getElementById('cartItems');
            cartItemsContainer.innerHTML = '';
            let total = 0;

            cartItems.forEach(item => {
                total += item.price;
                cartItemsContainer.innerHTML += `
                    <tr>
                        <td>${item.name}</td>
                        <td>$${item.price.toFixed(2)}</td>
                        <td>1</td>
                        <td>$${item.price.toFixed(2)}</td>
                    </tr>
                `;
            });

            document.getElementById('cartTotal').textContent = 'Total: $' + total.toFixed(2);
        }
    </script>
</body>

</html>