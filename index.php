<?php
    include "components/core.php";

    $beats = $link->query("SELECT products.*, types.type, artists.artist 
          FROM products 
          LEFT JOIN types ON products.type_id = types.id
          LEFT JOIN artists ON products.artist_id = artists.id
          ORDER BY products.id DESC LIMIT 4");
    include "components/header.php"; 
?>
<div class="main-cont">
        <div class="main-cont-end"></div>
        <div class="cont main-cont-content">
            <p class="header-p">Our community</p>
            <h1>provides you with</h1>
            <p>A team of producers, samplers, and mix engineers has been developing their brand and bringing their sound to the masses for 7 years.</p>
            <div>
                <a href="explore.php">
                <button class="but-cat">
                    Go to #beatmarket
                </button>
                </a>
                <a href="othservs.php">
                <button class="but-oth">
                    Other Services
                </button>
                </a>
            </div>
        </div>
    </div>
    <main class="cont">
        <div class="pre-beat-cont">
<div class="pre-beat-cont">
    <div class="pre-beat-tit">
        <h2>Popular beats</h2>
    </div>

    <div class="beats-grid">
        <?php if($beats && $beats->num_rows > 0): ?>
            <?php while($beat = $beats->fetch_assoc()): ?>
                <div class="beat-item">
                    <div class="beat-cover">
                        <img src="uploads/images/<?= htmlspecialchars($beat['image'] ?? 'musictravis.jpg') ?>" alt="Beat">
                        
                        <?php if(!empty($beat['audio'])): ?>
                            <button class="play-btn" data-src="uploads/audio/<?= htmlspecialchars($beat['audio']) ?>" onclick="playBeat(this)">▶</button>
                        <?php endif; ?>
                    </div>
                    
                    <div class="beat-meta">
                        <h4><?= htmlspecialchars($beat['name']) ?></h4>
                        <p>
                            <?= $beat['bpm'] ? $beat['bpm'].' BPM' : '—' ?> 
                            | <?= htmlspecialchars($beat['beat_key'] ?? '—') ?>
                        </p>
                        <p style="color:#aaa;">
                            #<?= htmlspecialchars($beat['artist'] ?? 'Unknown') ?> 
                            #<?= htmlspecialchars($beat['type'] ?? 'Unknown') ?>
                        </p>
                        <p><strong><?= number_format($beat['price'], 0) ?> $</strong></p>
                        
                        <?php if(isset($_SESSION['user'])): ?>
                            <form action="components/add.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $beat['id'] ?>">
                                <button type="submit" class="but-cat">Add to Basket</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#666;">No beats added yet.</p>
        <?php endif; ?>
    </div>
</div>

    <div class="add-cont">
        <div class="add-cont-end"></div>
        <div class="cont add-cont-content">
            <p>Get to know your employees.</p>
            <div class="add-cont-btns">
                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/artistavy.jpg" alt="Atrist">
                    </div>
                    <div class="card-meta">
                        <h4>Avylock</h4>
                        <p>a.k.a. n3ssw4lls, Vyacheslav Parphenov</p>
                    <p class="comment">
                        (born September 10, 2005) is a Russian beatmaker, mix engeneer, atrist originally from Omsk.
                    </p>
                    </div>
                </div>

                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/artistillm4tic.jpg" alt="Atrist">
                    </div>
                    <div class="card-meta">
                        <h4>Illm4tic</h4>
                        <p>a.k.a. Ilya Alachev</p>
                    <p class="comment">
                    (born April 4, 2008) is a Russian beatmaker, mix engeneer, atrist originally from Omsk.
                    </p>
                    </div>
                </div>

                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/artistdeele.jpg" alt="Atrist">
                    </div>
                    <div class="card-meta">
                        <h4>Deeleone</h4>
                        <p>a.k.a. Andew Repenko</p>
                    <p class="comment">
                        (born April 20, 2006) is a Russian samplemaker, loopmaker originally from Omsk.
                    </p>
                    </div>
                </div>

                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/artistjeyki.jpg" alt="Atrist">
                    </div>
                    <div class="card-meta">
                        <h4>Jeyki</h4>
                        <p>a.k.a. 1jeyki Evgeniy Ivanov</p>
                    <p class="comment">
                    (born July 3, 2006) is a Russian beatmaker, loopmaker originally from Omsk.
                    </p>
                    </div>
                </div>

                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/artistrose.jpg" alt="Atrist">
                    </div>
                    <div class="card-meta">
                        <h4>Roselorde</h4>
                        <p>a.k.a. Pavel Varakin</p>
                    <p class="comment">
                    (born June 27, 2004) is a Russian beatmaker, loopmaker originally from Omsk.
                    </p>
                    </div>
                </div>
                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/artistr3versme.jpg" alt="Atrist">
                    </div>
                    <div class="card-meta">
                        <h4>R3versme</h4>
                        <p>a.k.a. Aleksandr Malishkin</p>
                    <p class="comment">
                        (born June 28, 2007) is a Russian music producer.</p>
                    </div>
                </div>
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