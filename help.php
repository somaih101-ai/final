<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - CoffeeTools</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar container">
        <h2 class="logo">☕ CoffeeTools</h2>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="help.php">Help</a></li>
        </ul>
    </nav>
</header>

<main class="container faq-page">

    <section class="hero">
        <div class="hero-text">
            <h1>FAQ</h1>
            <h2>Frequently Asked Questions</h2>
            <p>
                Here are some of the most common questions <br>
                we get from our customers.
            </p>
        </div>
    </section>

    <div class="buttons">
        <a href="index.php" class="btn">← Back to Store</a>
        <button onclick="openPopup()" class="btn">
            Contact Support
        </button>
    </div>

    <section class="faq-grid">
        <div class="faq-card">
            <div class="faq-number">1</div>
            <h3>Do you offer delivery?</h3>
            <p>No, currently we do not offer delivery service.</p>
        </div>

        <div class="faq-card">
            <div class="faq-number">2</div>
            <h3>What payment methods do you accept?</h3>
            <p>We accept cash and credit card payments only.</p>
        </div>

        <div class="faq-card">
            <div class="faq-number">3</div>
            <h3>Can I return or exchange a product?</h3>
            <p>Yes, products can be returned within 7 days if unused.</p>
        </div>

        <div class="faq-card">
            <div class="faq-number">4</div>
            <h3>What if the product is damaged?</h3>
            <p>Please contact customer support immediately.</p>
        </div>

        <div class="faq-card">
            <div class="faq-number">5</div>
            <h3>Are your coffee tools original?</h3>
            <p>Yes, all products are 100% original and high quality.</p>
        </div>

        <div class="faq-card">
            <div class="faq-number">6</div>
            <h3>Can I cancel my order?</h3>
            <p>Yes, orders can be canceled before confirmation.</p>
        </div>
    </section>

</main>

<div id="overlay" onclick="closePopup()"></div>

<div id="helpPopup">
    <h3>Support Chat</h3>
    <textarea id="helpMsg" rows="5" placeholder="Type your message..."></textarea>
    <button onclick="sendHelp()" class="btn">Send</button>
    <button onclick="closePopup()" class="btn close-btn">Close</button>
</div>

<footer>
    <p>© 2026 CoffeeTools Store</p>
</footer>

<script>
function openPopup(){
    document.getElementById("helpPopup").style.display = "block";
    document.getElementById("overlay").style.display = "block";
}

function closePopup(){
    document.getElementById("helpPopup").style.display = "none";
    document.getElementById("overlay").style.display = "none";
}

function sendHelp(){
    let msg = document.getElementById("helpMsg").value.trim();
    if(msg === ""){
        alert("Please enter a message.");
    } else {
        alert("Thank you! Your inquiry has been received.");
        closePopup();
    }
}
</script>

</body>
</html>