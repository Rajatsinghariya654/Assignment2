<?php
// Dish Data 
$menu_items = [
    [
        "id" => 1,
        "name" => "Cheesy Peri Peri Burger",
        "category" => "Burgers",
        "price" => 179,
        "image" => "images/burger.jpg",
        "is_bestseller" => true,
        "stock" => 5
    ],
    [
        "id" => 2,
        "name" => "Paneer Tikka Pizza",
        "category" => "Pizza",
        "price" => 299,
        "image" => "images/pizza.jpg",
        "is_bestseller" => true,
        "stock" => 0 
    ],
    [
        "id" => 3,
        "name" => "Alfredo White Sauce Pasta",
        "category" => "Pasta",
        "price" => 229,
        "image" => "images/pasta.jpg",
        "is_bestseller" => false,
        "stock" => 3
    ],
    [
        "id" => 4,
        "name" => "Sizzling Chocolate Brownie",
        "category" => "Desserts",
        "price" => 149,
        "image" => "images/Brownie.jpg",
        "is_bestseller" => false,
        "stock" => 0
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zara Ye Bhi Dekh Le Laale</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="hero">
        <div class="hero-content">
            <h1>Ye Khana Na Mele Ga Dobara!!</h1>
            <p>Yummy Yummy, Ye Bite Tere Leye, Me Aao Ya Tu Aay Ga!</p>
            <p> Click Here 👇Your Menu Is Near!!</p>
            <button id="explore-btn"> Explore Me</button>
        </div>
    </header>

    <main class="container">
        
        <section class="bestsellers-section">
            <h2> Our Best Sellers</h2>
            <div class="menu-grid">
                <?php 
                $i = 0;
                // do-while loop bestsellers dekhane ke lye 
                do {
                    if ($menu_items[$i]['is_bestseller']) {
                        $item = $menu_items[$i];
                        ?>
                        <div class="food-card bestseller">
                            <!-- <span class="badge">Best Dish</span> -->
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            <h3><?php echo $item['name']; ?></h3>
                            <p class="price">₹<?php echo $item['price']; ?></p>
                        </div>
                        <?php
                    }
                    $i++;
                } while ($i < count($menu_items));
                ?>
            </div>
        </section>

        <section id="menu-section" class="full-menu">
            <h2> Explore Our Full Menu </h2>
            <div class="menu-grid">
                <?php 
                // foreach loop poore menu ko dekhane ke lye
                foreach ($menu_items as $dish) { 
                ?>
                    <div class="food-card">
                        <img src="<?php echo $dish['image']; ?>" alt="<?php echo $dish['name']; ?>">
                        <div class="card-info">
                            <span class="category"><?php echo $dish['category']; ?></span>
                            <h3><?php echo $dish['name']; ?></h3>
                            <p class="price">₹<?php echo $dish['price']; ?></p>
                            
                            <!-- // Stock check karne ke lye  -->
                            <?php 
                            $current_stock = $dish['stock'];
                            
                            if ($current_stock > 0) {
                                echo '<button class="buy-btn" data-name="'.$dish['name'].'">Buy Now</button>';
                                echo '<div class="stock-dots">Stock Left: ' . $current_stock . '</div>';
                            } else {
                                echo '<button class="sold-out-btn" disabled>Sold Out</button>';
                            }
                               
                            ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </main>
// Extra he mere taram  se 
    <div id="order-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2> Order Confirmed! 🎉</h2>
            <p id="modal-message">Thank you for ordering.</p>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>