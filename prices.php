<?php
    include "components/core.php";
    
    include "components/header.php";
?>
<main class="cont">
        <div class="pre-beat-cont">
            <div class="pre-beat-tit">
                <h2>Prices</h2>
            </div>
<div class="lic-main">
    <div class="license-cont">
        <div class="license-card">
                <h3>MP3 License</h3>
                <p class="license-price">$29.95</p>
                <p>MP3 File Only</p>
                <p>
                    <ul>
                        <li>
                            HQ MP3 (320kbps)
                        </li>
                        <li>
                            Up to 10,000 Streams
                        </li>
                        <li>
                            Commercial Use
                        </li>
                        <li>
                            Spotify, Apple, iTunes, etc
                        </li>
                        <li>
                            NO Content ID for YouTube Allowed
                        </li>
                    </ul>
                </p>
                <button class="but-cat">
                    Buy
                </button>
            </div>

            <div class="license-card">
                <h3>WAV License</h3>
                <p class="license-price">$49.95</p>
                <p>MP3 + WAV</p>
                <p>
                    <ul>
                        <li>
                            MP3 + WAV
                        </li>
                        <li>
                            Up to 100,000 Streams
                        </li>
                        <li>
                            Commercial Use
                        </li>
                        <li>
                            Spotify, Apple, iTunes, etc
                        </li>
                        <li>
                            NO Content ID for YouTube Allowed
                        </li>
                    </ul>
                </p>
                <button class="but-cat">
                    Buy
                </button>
            </div>
            <div class="license-card">
                <h3>Trackout License</h3>
                <p class="license-price">$99.95</p>
                <p>MP3 + WAV + Trackout</p>
                <p>
                    <ul>
                        <li>
                            MP3 + WAV + STEMS
                        </li>
                        <li>
                            Up to 200,000 Streams
                        </li>
                        <li>
                            Full WAV Trackout files
                        </li>
                        <li>
                            Commercial Use
                        </li>
                        <li>
                            Spotify, Apple, iTunes, etc
                        </li>
                        <li>
                            NO Content ID for YouTube Allowed
                        </li>
                    </ul>
                </p>
                <button class="but-cat">
                    Buy
                </button>
            </div>
            <div class="license-card">
                <h3>Exclusive</h3>
                <p class="license-price">Contract Price</p>
                <p>Exclusive Rights</p>
                <p>
                    <ul>
                        <li>
                            Full Commercial Usage
                        </li>
                        <li>
                            Spotify, Apple, YouTube, etc
                        </li>
                        <li>
                            Unlimited Streams, Sales
                        </li>
                        <li>
                            Publishing Split 50/50
                        </li>
                        <li>
                            Beat Removed from Catalog
                        </li>
                        <li>
                            NO Content ID for YouTube Allowed
                        </li>
                    </ul>
                </p>
            <button class="but-cat">
                Buy
            </button>
            </div>
        </div>

        </div>
    <div class="main-cont">
            <div class="main-cont-publ"></div>
            <div class="cont main-cont-content">
            <p class="header-p">Why do I need publishing?</p>
            <h1>Music earns money from two sides:</h1>
            <p>
                the sound recording (aka Master) and the composition. Publishing makes sure you collect the performance, mechanical, and sync royalties tied to the composition side of your work.
            </p>
        </div>
            <p>
            </p>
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