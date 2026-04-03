<?php
    include "components/core.php";
    include "components/header.php";
?>
<div class="main-cont">
        <div class="about-cont-end"></div>
        <div class="cont main-cont-content">
            <p class="header-p">About PPM Market</p>
            <h1>7 Years in the game</h1>
            <h1 style="font-size: 3rem; margin-bottom: 20px;">Our Sound, Your Success</h1>
            <p>
                PPM Market is more than just a beat store. We are a collective of producers, mix engineers, and sound designers based in Omsk, dedicated to pushing the boundaries of modern music production. 
                For over 7 years, we have helped hundreds of artists find their unique voice.
            </p>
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
    <div class="main-cont">
            <div class="cont main-about-content">
            <p class="header-p">Portfolio</p>
            <h1>and General Works</h1>
            <div class="card-art">
                    <div class="card-cover">
                        <img src="images/ogbaby.jpg" alt="placement">
                    </div>
                    <div class="card-meta">
                        <h4>Og Buda - Babytron 3</h4>
                        <p>coprod by jeyki</p>
                    </div>
                </div>
                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/ogsmack.jpg" alt="placement">
                    </div>
                    <div class="card-meta">
                        <h4>Og Buda - Smack</h4>
                        <p>coprod by jeyki + roselorde</p>
                    </div>
                </div>
                <div class="card-art">
                    <div class="card-cover">
                        <img src="images/pbm.jpg" alt="placement">
                    </div>
                    <div class="card-meta">
                        <h4>PlaqueBoyMax - Clear2 (unraleased)</h4>
                        <p>prod by r3versme + jeyki </p>
                    </div>
                </div>
    <p>
    We don't just create sound—we transform ideas into finished products. Need a turnkey beat or a brilliant mix? We'll get it done.
    </p>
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