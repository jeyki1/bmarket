<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit();
    }

    $user_id = (int)$_SESSION['user']['id'];

    if(isset($_POST['remove'])){
        $basket_id = (int)$_POST['basket_id'];
        $link->query("DELETE FROM basket WHERE id = $basket_id AND user_id = $user_id");
        header("Location: basket.php");
        exit();
    }

    $basket_items = $link->query("SELECT basket.id as basket_id, products.*, types.type 
        FROM basket 
        JOIN products ON basket.product_id = products.id 
        LEFT JOIN types ON products.type_id = types.id
        WHERE basket.user_id = $user_id");

    $total = 0;
    $items_arr = [];
    while($item = $basket_items->fetch_assoc()){
        $total += $item['price'];
        $items_arr[] = $item;
    }

    include "components/header.php";
?>

<main class="cont">
    <div class="pre-beat-cont">
        <div class="pre-beat-tit">
            <h2>Your Basket</h2>
            <?php if(count($items_arr) > 0): ?>
                <span style="color:#a0a0a0;"><?= count($items_arr) ?> beat<?= count($items_arr) > 1 ? 's' : '' ?></span>
            <?php endif; ?>
        </div>

        <?php if(count($items_arr) > 0): ?>
<div class="beats-grid">
                <?php foreach($items_arr as $item): ?>
                    <div class="beat-item">
                        <div class="beat-cover">
                            <img src="uploads/images/<?= htmlspecialchars($item['image'] ?? 'musictravis.jpg') ?>" alt="Beat">
                            
                            <?php if(!empty($item['audio'])): ?>
                                <button class="play-btn" data-src="uploads/audio/<?= htmlspecialchars($item['audio']) ?>" onclick="playBeat(this)">▶</button>
                            <?php endif; ?>
                        </div>

                        <div class="beat-meta">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            
                            <p>
                                <?= $item['bpm'] ? $item['bpm'].' BPM' : '—' ?> 
                                | <?= htmlspecialchars($item['beat_key'] ?? '—') ?>
                            </p>

                            <p style="color:#aaa;">
                                #<?= htmlspecialchars($item['artist'] ?? 'Unknown') ?>
                                #<?= htmlspecialchars($item['type'] ?? 'Unknown') ?>
                            </p>

                            <p><strong><?= number_format($item['price'], 0) ?> $</strong></p>

                            <form method="POST" style="margin-top:10px;">
                                <input type="hidden" name="basket_id" value="<?= $item['basket_id'] ?>">
                                <button type="submit" name="remove" class="but-oth">Remove</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="basket-total">
                <div class="basket-total-inner">
                    <span>Total:</span>
                    <strong>$<?= number_format($total, 2) ?></strong>
                </div>
                <button class="but-cat" style="padding:12px 30px;font-size:16px;">Checkout</button>
            </div>

        <?php else: ?>
            <div style="text-align:center;padding:80px 0;color:#666;">
                <p style="font-size:18px;margin-bottom:20px;">Your basket is empty</p>
                <a href="explore.php" class="but-cat" style="display:inline-block;">Browse Beats</a>
            </div>
        <?php endif; ?>
    </div>
</main>
<div class="form-cont">
    <h2>Contact with us</h2>
        <form action="components/contact.php" method="post">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="phone" id="phone" name="phone" placeholder="+7 (999) 999-99-99" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" id="message" placeholder="Message"></textarea>
            <button type="submit">Confirm</button>
        </form>
    </div>
</main>

<main class="cont">
<footer>
    <div class="foot-cont">
        <h2 class="foot-title">
            PPM MARKET
        </h2>
        <div class="foot-nav">
        <nav>
            <a href="index.php">Main</a>
            <a href="explore.php">Beats</a>
            <a href="about.php">Other Services</a>
            <a href="about.php">About</a>
            <a href="about.php">Prices</a>
            <a href="login.php">Log In</a>
        </nav>
        </div>
        <p>
            © All Rights Reserved
        </p>
    </div>
</footer>
</main>
</body>
</html>