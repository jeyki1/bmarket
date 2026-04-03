<?php
    include "components/core.php";
    $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
    $filter_artist = isset($_GET['artist_id']) ? (int)$_GET['artist_id'] : 0;

    $order = "products.id DESC";
    if($sort == 'bpm_asc')  $order = "products.bpm ASC";
    if($sort == 'bpm_desc') $order = "products.bpm DESC";
    if($sort == 'key')      $order = "products.beat_key ASC";
    if($sort == 'price')    $order = "products.price ASC";

    $where = "";
    if($filter_artist > 0) $where = "WHERE products.artist_id = $filter_artist";

    $query = "SELECT products.*, types.type, artists.artist FROM products
              LEFT JOIN types ON products.type_id = types.id
              LEFT JOIN artists ON products.artist_id = artists.id
              $where
              ORDER BY $order";
    $result = $link->query($query);

    $artists_res = $link->query("SELECT * FROM artists");

    include "components/header.php";
?>
<main class="cont">
    <div class="pre-beat-cont">
        <div class="pre-beat-tit">
            <h2>Explore beats</h2>
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px; align-items:center;">
            <span style="color:#aaa;">Sort:</span>
            <a href="explore.php?<?= $filter_artist ? 'artist_id='.$filter_artist.'&' : '' ?>sort=bpm_asc"
               style="color:<?= $sort=='bpm_asc' ? '#fff' : '#aaa' ?>; text-decoration:none; border:1px solid #555; padding:4px 10px; border-radius:4px;">BPM ↑</a>
            <a href="explore.php?<?= $filter_artist ? 'artist_id='.$filter_artist.'&' : '' ?>sort=bpm_desc"
               style="color:<?= $sort=='bpm_desc' ? '#fff' : '#aaa' ?>; text-decoration:none; border:1px solid #555; padding:4px 10px; border-radius:4px;">BPM ↓</a>
            <a href="explore.php?<?= $filter_artist ? 'artist_id='.$filter_artist.'&' : '' ?>sort=key"
               style="color:<?= $sort=='key' ? '#fff' : '#aaa' ?>; text-decoration:none; border:1px solid #555; padding:4px 10px; border-radius:4px;">Key A-Z</a>
            <a href="explore.php?<?= $filter_artist ? 'artist_id='.$filter_artist.'&' : '' ?>sort=price"
               style="color:<?= $sort=='price' ? '#fff' : '#aaa' ?>; text-decoration:none; border:1px solid #555; padding:4px 10px; border-radius:4px;">Price ↑</a>
            <a href="explore.php"
               style="color:<?= !$sort && !$filter_artist ? '#fff' : '#aaa' ?>; text-decoration:none; border:1px solid #555; padding:4px 10px; border-radius:4px;">Reset</a>

            <span style="color:#aaa; margin-left:10px;">Artist:</span>
            <?php while($a = $artists_res->fetch_assoc()): ?>
                <a href="explore.php?artist_id=<?= $a['id'] ?><?= $sort ? '&sort='.$sort : '' ?>"
                   style="color:<?= $filter_artist==$a['id'] ? '#fff' : '#aaa' ?>; text-decoration:none; border:1px solid #555; padding:4px 10px; border-radius:4px;">
                    <?= htmlspecialchars($a['artist']) ?>
                </a>
            <?php endwhile; ?>
        </div>

        <div class="beats-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="beat-item">
                    <div class="beat-cover">
                        <img src="uploads/images/<?= htmlspecialchars($row['image'] ?? 'musictravis.jpg') ?>" alt="Beat">
                        <?php if(!empty($row['audio'])): ?>
                        <button class="play-btn" data-src="uploads/audio/<?= htmlspecialchars($row['audio']) ?>" onclick="playBeat(this)">▶</button>
                        <?php endif; ?>
                    </div>
                    <div class="beat-meta">
                        <h4><?= htmlspecialchars($row['name']) ?></h4>
                        <p>
                            <?= $row['bpm'] ? $row['bpm'].' BPM' : '—' ?>
                            | <?= htmlspecialchars($row['beat_key'] ?? '—') ?>
                        </p>
                        <p style="color:#aaa;">
                            #<?= htmlspecialchars($row['artist'] ?? 'Unknown') ?>
                            #<?= htmlspecialchars($row['type'] ?? 'Unknown') ?>
                        </p>
                        <p><strong><?= number_format($row['price'], 0) ?> $</strong></p>
                        <?php if(isset($_SESSION['user'])): ?>
                            <form action="components/add.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                <button type="submit" class="but-cat">Add to Basket</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

<div class="lic-main">
    <div class="license-cont">
        <div class="license-card">
            <h3>MP3 License</h3>
            <p class="license-price">$29.95</p>
            <p>MP3 File Only</p>
            <ul>
                <li>HQ MP3 (320kbps)</li>
                <li>Commercial Use</li>
                <li>NO Content ID for YouTube Allowed</li>
            </ul>
            <button class="but-cat">Details</button>
        </div>
        <div class="license-card">
            <h3>WAV License</h3>
            <p class="license-price">$49.95</p>
            <p>MP3 + WAV</p>
            <ul>
                <li>MP3 + WAV</li>
                <li>Commercial Use</li>
                <li>NO Content ID for YouTube Allowed</li>
            </ul>
            <button class="but-cat">Details</button>
        </div>
        <div class="license-card">
            <h3>Trackout License</h3>
            <p class="license-price">$99.95</p>
            <p>MP3 + WAV + Trackout</p>
            <ul>
                <li>MP3 + WAV + STEMS</li>
                <li>Commercial Use</li>
                <li>NO Content ID for YouTube Allowed</li>
            </ul>
            <button class="but-cat">Details</button>
        </div>
        <div class="license-card">
            <h3>Exclusive</h3>
            <p class="license-price">Contract Price</p>
            <p>Exclusive Rights</p>
            <ul>
                <li>Full Commercial Usage</li>
                <li>Beat Removed from Catalog</li>
                <li>NO Content ID for YouTube Allowed</li>
            </ul>
            <button class="but-cat">Details</button>
        </div>
    </div>
</div>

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