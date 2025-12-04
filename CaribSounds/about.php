<?php
include 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Caribésounds</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .about-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .about-hero {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #eaeaea;
        }
        
        .about-hero h2 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .about-hero .tagline {
            color: #7f8c8d;
            font-size: 1.2rem;
            font-style: italic;
        }
        
        .story-section {
            margin-bottom: 3rem;
            line-height: 1.8;
        }
        
        .story-section h3 {
            color: #3498db;
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }
        
        .story-section h4 {
            color: #2c3e50;
            margin: 1.5rem 0 1rem 0;
            font-size: 1.4rem;
        }
        
        .story-intro {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid #3498db;
        }
        
        .quote {
            font-style: italic;
            color: #555;
            padding: 1.5rem;
            margin: 2rem 0;
            background: #f1f8ff;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        
        .founder-signature {
            text-align: right;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #eaeaea;
        }
        
        .mission-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem;
            border-radius: 10px;
            margin: 3rem 0;
            text-align: center;
        }
        
        .mission-section h3 {
            color: white;
            margin-bottom: 1rem;
        }
        
        .church-image {
            float: right;
            margin: 0 0 1rem 2rem;
            width: 300px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .snare-drum-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 1rem;
            margin: 1.5rem 0;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        
        .what-we-offer {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .offer-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .offer-card:hover {
            transform: translateY(-5px);
        }
        
        .offer-card h4 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .church-image {
                float: none;
                display: block;
                margin: 0 auto 2rem auto;
                width: 100%;
            }
            
            .story-section {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">
            <h1>🎵 Caribésounds</h1>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php" class="active">About</a></li>
            <li><a href="partners.php">Partners</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="cart.php">Cart 🛒</a></li>
        </ul>
    </nav>

    <div class="about-container">
        <div class="about-hero">
            <h2>Our Story</h2>
            <p class="tagline">From a Church in Morne Jaloux to the Caribbean's Sound Leader</p>
        </div>
        
        <div class="story-intro">
            <p>Caribésounds isn't just a business—it's a journey that began with a single second-hand snare drum in a small Grenadian village. It's the story of how passion, community, and the right tools can amplify not just sound, but dreams.</p>
        </div>

        <div class="story-section">
            <img src="images/church-morne-jaloux.jpg" alt="Morne Jaloux Church of God" class="church-image" onerror="this.style.display='none'">
            
            <h3>The Beginning: A Hillside Boy and His First Drum</h3>
            <p>In the quiet, terraced village of <strong>Morne Jaloux, Grenada</strong>, where the green hills slope gently toward the Caribbean Sea, a young boy named <strong>Author Francis</strong> would sit on the worn wooden steps of the <strong>Morne Jaloux Church of God</strong>, tapping rhythms with his fingers while the congregation sang. At five years old, Author didn't just hear the music—he <em>felt</em> it in his bones. The stomping feet, the clapping hands, the call-and-response of the gospel choir—it was his first heartbeat.</p>
            
            <div class="snare-drum-note">
                <strong>🎵 The Instrument That Started It All:</strong> His first real instrument wasn't fancy or new. It was a <strong>second-hand snare drum</strong> that Pastor Williams found in the church storage room, its head slightly torn, its shell faded. "Make it sing, son," the pastor said, placing it in Author's small hands. Those words became a command he'd follow for life.
            </div>
            
            <h4>The Church as His First Studio</h4>
            <p>Author taught himself to play that snare before he could properly read. He practiced in the empty church, learning how sound bounced off the wooden walls, how the high ceiling carried the drum's crisp crack. By seven, he was playing during Sunday service—keeping time with the choir, his small body swaying with the Spirit. By nine, Pastor Williams had him leading the youth drum circle.</p>
            
            <p>The Church of God became more than a place of worship—it became Author's laboratory. He experimented with microphone placement for the choir, learned how to reduce feedback when the congregation got especially loud with praise, and began repairing the church's aging speakers with spare parts from St. George's.</p>
            
            <h4>The Awakening: From Sacred to Street Sounds</h4>
            <p>Author started noticing something important. The same voices that shouted "Hallelujah!" on Sundays were the ones singing calypso in the village square on Friday nights. The same hands that clapped in church played steelpan during Carnival. But while the church eventually got decent sound equipment, the musicians outside struggled with crackling speakers and broken amplifiers.</p>
            
            <p class="quote">"Good sound shouldn't be locked inside on Sundays. Every musician—whether in a church or on a street corner—deserves to be heard clearly."</p>
            
            <h4>The Spark: A Village Revelation</h4>
            <p>The turning point came during the Morne Jaloux Harvest Festival. A local soca band was performing, but their sound system kept cutting out just as the crowd was getting into the rhythm. Author, then sixteen, ran home, grabbed some equipment he'd been repairing, and wired up a makeshift system right there in the village square.</p>
            
            <p>The band leader hugged him after the set. "Young man, you saved the night! You understand our sound better than any technician from the city." That evening, watching the sunset over Morne Jaloux, Author Francis knew his purpose: <strong>to give every Caribbean musician—in church or in the streets—the clear, powerful sound they deserved.</strong></p>
        </div>
        
        <div class="mission-section">
            <h3>Our Mission Today</h3>
            <p>To empower Caribbean musicians, producers, and audio enthusiasts with high-quality equipment that honors our unique sounds, withstands our environment, and inspires creativity across every genre—from gospel to dancehall.</p>
        </div>
        
        <div class="story-section">
            <h3>What Makes Caribésounds Different</h3>
            <p>What started as a one-man operation in a church storage room has grown into the Caribbean's premier music equipment provider—but our philosophy remains the same:</p>
            
            <div class="what-we-offer">
                <div class="offer-card">
                    <h4>🎵 Caribbean-Tested Equipment</h4>
                    <p>Every product we carry is evaluated for Caribbean conditions—humidity-resistant, durable for outdoor events, and capable of reproducing our region's unique frequencies.</p>
                </div>
                
                <div class="offer-card">
                    <h4>🎵 Musician-to-Musician Advice</h4>
                    <p>Our team includes working musicians who understand your needs. We don't just sell gear—we provide solutions that work for Caribbean music styles.</p>
                </div>
                
                <div class="offer-card">
                    <h4>🎵 Community Commitment</h4>
                    <p>We sponsor music programs in Caribbean churches and schools, provide equipment for community events, and support the next generation of musicians.</p>
                </div>
                
                <div class="offer-card">
                    <h4>🎵 From Repair to Retail</h4>
                    <p>Our repair services ensure your equipment lasts longer, and our partnerships with top brands give you access to the latest technology.</p>
                </div>
            </div>
            
            <p style="margin-top: 2rem;">That original second-hand snare drum now sits in our St. George's headquarters—a daily reminder of where we started and why we continue: because every musician deserves equipment that's as passionate about their sound as they are.</p>
            
            <div class="founder-signature">
                "That old snare drum taught me that you don't need perfect gear to make perfect sound—you just need to listen with your whole heart. That's the beat we've been keeping ever since."<br><br>
                — <strong>Author Francis</strong><br>
                Founder & CEO, Caribésounds
            </div>
        </div>
        
        <h3 style="margin-top: 3rem;">What We Offer</h3>
        <ul>
            <li>🎸 Bass Guitars from top brands</li>
            <li>🎹 Synthesizers & Keyboards for every skill level</li>
            <li>🥁 Complete Drum Sets & Percussion</li>
            <li>🎻 Violins for classical and contemporary musicians</li>
            <li>🔊 Professional Audio Equipment & Accessories</li>
            <li>🎤 Microphones for studio and stage</li>
            <li>🎛️ Mixing Boards & Sound Systems</li>
            <li>🔧 Repair Services & Technical Support</li>
        </ul>
    </div>
</body>
</html>