<?php include 'includes/config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Partners - Caribésounds</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .partners-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .partners-hero {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #eaeaea;
        }
        .partners-hero h2 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .partners-hero p {
            color: #666;
            font-size: 1.1rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .partners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        .partner-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .partner-card:hover {
            transform: translateY(-5px);
        }
        .partner-name {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        .partner-name a {
            color: #2c3e50;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .partner-name a:hover {
            color: #3498db;
        }
        .partner-message {
            color: #666;
            font-style: italic;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 3px solid #3498db;
        }
        .partner-website {
            margin-top: 1.5rem;
        }
        .partner-website a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
            padding: 0.5rem 1rem;
            border: 2px solid #3498db;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .partner-website a:hover {
            background: #3498db;
            color: white;
        }
        .company-category {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }
        .category-title {
            color: #2c3e50;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><h1>🎵 Caribésounds</h1></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="partners.php" class="active">Partners</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="cart.php">Cart 🛒 (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a></li>
        </ul>
    </nav>

    <div class="partners-container">
        <div class="partners-hero">
            <h2>Our Trusted Partners</h2>
            <p>Caribésounds proudly collaborates with the world's leading audio and musical instrument brands to bring you the highest quality equipment and exceptional service. Each partnership is built on shared values of quality, innovation, and musical excellence.</p>
        </div>

        <div class="company-category">
            <h3 class="category-title">Musical Instruments</h3>
            <div class="partners-grid">
                <!-- Yamaha -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.yamaha.com" target="_blank">Yamaha</a></div>
                    <div class="partner-message">
                        "We are profoundly honored to partner with Caribésounds, bringing Yamaha's legacy of musical excellence to the vibrant Caribbean music scene. 
                        Together, we're empowering musicians across the islands with instruments that inspire creativity. 
                        Caribésounds' deep understanding of regional musical needs perfectly complements our commitment to quality. 
                        This partnership represents a beautiful harmony of Japanese craftsmanship and Caribbean passion. 
                        We look forward to many years of making music together with the Caribbean community."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.yamaha.com" target="_blank">Visit Yamaha</a>
                    </div>
                </div>

                <!-- Fender -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.fender.com" target="_blank">Fender</a></div>
                    <div class="partner-message">
                        "Fender is thrilled to partner with Caribésounds, connecting our iconic American instruments with the soulful sounds of the Caribbean. 
                        We admire how Caribésounds nurtures musical talent across the islands with genuine care and expertise. 
                        This partnership allows us to bring the Fender experience to passionate musicians in every corner of the Caribbean. 
                        Together, we're writing a new chapter in the story of Caribbean music. 
                        We're honored to have our instruments become part of your musical journey."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.fender.com" target="_blank">Visit Fender</a>
                    </div>
                </div>

                <!-- Gibson -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.gibson.com" target="_blank">Gibson</a></div>
                    <div class="partner-message">
                        "Gibson is proud to partner with Caribésounds, bringing our legendary craftsmanship to the talented musicians of the Caribbean. 
                        We recognize Caribésounds' authentic commitment to musical heritage and innovation in the region. 
                        This collaboration allows us to support the rich tapestry of Caribbean music with instruments built to last generations. 
                        We're inspired by how Caribésounds bridges tradition and modernity in music. 
                        Together, we're preserving musical legacies while creating new ones."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.gibson.com" target="_blank">Visit Gibson</a>
                    </div>
                </div>

                <!-- Squire -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://intl.fender.com/" target="_blank">Squier</a></div>
                    <div class="partner-message">
                        "Squier is honored to partner with Caribésounds, providing accessible quality instruments to aspiring Caribbean musicians. 
                        We believe every musician deserves a great start, and Caribésounds shares this vision wholeheartedly. 
                        This partnership helps us reach the next generation of Caribbean artists with instruments they can trust. 
                        We're inspired by Caribésounds' dedication to musical education and community development. 
                        Together, we're lowering barriers and raising musical standards across the islands."
                    </div>
                    <div class="partner-website">
                        <a href="https://intl.fender.com/" target="_blank">Visit Squier</a>
                    </div>
                </div>

                <!-- Ibanez -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.ibanez.com" target="_blank">Ibanez</a></div>
                    <div class="partner-message">
                        "Ibanez is excited to partner with Caribésounds, connecting our innovative designs with the dynamic Caribbean music landscape. 
                        We admire Caribésounds' forward-thinking approach to serving musicians with diverse needs and styles. 
                        This partnership allows us to bring cutting-edge instruments to creative musicians across the Caribbean. 
                        We're particularly inspired by how Caribésounds understands the technical needs of modern Caribbean genres. 
                        Together, we're pushing musical boundaries while respecting tradition."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.ibanez.com" target="_blank">Visit Ibanez</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="company-category">
            <h3 class="category-title">Audio Equipment</h3>
            <div class="partners-grid">
                <!-- Peavey -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.peavey.com" target="_blank">Peavey</a></div>
                    <div class="partner-message">
                        "Peavey Electronics is honored to partner with Caribésounds, bringing our reliable and powerful sound systems to the Caribbean's vibrant music scene. 
                        We recognize Caribésounds' deep understanding of what Caribbean musicians need for both intimate venues and massive festivals. 
                        This partnership represents a perfect match of American engineering and Caribbean musical passion. 
                        We're committed to supporting the growth of Caribbean music through this meaningful collaboration. 
                        Together, we're ensuring every note is heard with clarity and power."
                    </div>
                    <div class="partner-website">
                        <a href="https://peavey.com" target="_blank">Visit Peavey</a>
                    </div>
                </div>

                <!-- Electro-Voice -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.electrovoice.com" target="_blank">Electro-Voice</a></div>
                    <div class="partner-message">
                        "Electro-Voice is proud to partner with Caribésounds, delivering professional audio solutions tailored for Caribbean environments. 
                        We value Caribésounds' expertise in addressing the unique acoustic challenges of tropical climates and outdoor venues. 
                        This collaboration allows us to bring EV's legendary reliability to musicians who depend on their equipment daily. 
                        We're inspired by how Caribésounds prioritizes both sound quality and equipment durability. 
                        Together, we're setting new standards for audio excellence in the Caribbean."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.electrovoice.com" target="_blank">Visit Electro-Voice</a>
                    </div>
                </div>

                <!-- Allen & Heath -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.allen-heath.com" target="_blank">Allen & Heath</a></div>
                    <div class="partner-message">
                        "Allen & Heath is delighted to partner with Caribésounds, bringing British audio excellence to Caribbean sound engineers and producers. 
                        We appreciate Caribésounds' technical expertise and their commitment to educating users about professional audio equipment. 
                        This partnership allows us to support the growing professional audio community across the Caribbean islands. 
                        We're impressed by how Caribésounds bridges the gap between technical sophistication and user-friendly operation. 
                        Together, we're empowering audio professionals to achieve their creative vision."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.allen-heath.com" target="_blank">Visit Allen & Heath</a>
                    </div>
                </div>

                <!-- Shure -->
                <div class="partner-card">
                     <div class="partner-name"><a href="https://www.shure.com" target="_blank">Shure</a></div>
                    <div class="partner-message">
        "Shure is proud to partner with Caribésounds, connecting our legendary microphone heritage with the vibrant voices of the Caribbean. 
        We admire how Caribésounds understands the unique vocal and instrumental needs of Caribbean music—from gospel choirs to dancehall artists. 
        This partnership allows us to bring microphones that capture every nuance of Caribbean musical expression with unmatched clarity. 
        We're committed to providing equipment that withstands the energy of Caribbean performances while delivering studio-quality sound. 
        Together, we're ensuring that every Caribbean voice and instrument is heard exactly as intended—pure, powerful, and authentic."
                     </div>
                     <div class="partner-website">
                         <a href="https://www.shure.com" target="_blank">Visit Shure</a>
                     </div>
                </div>

                <!-- Korg -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.korg.com" target="_blank">Korg</a></div>
                    <div class="partner-message">
                        "Korg is thrilled to partner with Caribésounds, connecting our innovative electronic instruments with Caribbean musical creativity. 
                        We admire how Caribésounds understands the fusion of traditional Caribbean sounds with modern electronic music production. 
                        This partnership allows us to bring cutting-edge music technology to forward-thinking Caribbean artists. 
                        We're excited to see how Caribbean musicians will innovate with our instruments through this collaboration. 
                        Together, we're exploring new sonic possibilities while honoring musical roots."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.korg.com" target="_blank">Visit Korg</a>
                    </div>
                </div>

                <!-- Roland -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.roland.com" target="_blank">Roland</a></div>
                    <div class="partner-message">
                        "Roland is honored to partner with Caribésounds, bringing our innovative musical technology to the creatively rich Caribbean region. 
                        We value Caribésounds' commitment to both traditional musical values and technological advancement. 
                        This partnership represents a meeting of Japanese innovation and Caribbean musical heritage. 
                        We're excited to support Caribbean musicians as they incorporate digital tools into their authentic sound. 
                        Together, we're helping shape the future of Caribbean music production and performance."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.roland.com" target="_blank">Visit Roland</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="company-category">
            <h3 class="category-title">Percussion & Specialty</h3>
            <div class="partners-grid">
                <!-- Pearl -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.pearldrum.com" target="_blank">Pearl</a></div>
                    <div class="partner-message">
                        "Pearl is proud to partner with Caribésounds, bringing our world-class percussion instruments to the rhythmically rich Caribbean. 
                        We admire how Caribésounds understands the central role of percussion in Caribbean musical traditions. 
                        This partnership allows us to support drummers who carry forward centuries of rhythmic heritage. 
                        We're committed to providing instruments that can withstand the passion of Caribbean drumming. 
                        Together, we're keeping Caribbean rhythms powerful, precise, and profoundly moving."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.pearldrum.com" target="_blank">Visit Pearl</a>
                    </div>
                </div>

                <!-- Ludwig -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.ludwig-drums.com" target="_blank">Ludwig</a></div>
                    <div class="partner-message">
                        "Ludwig is honored to partner with Caribésounds, connecting our legendary drum heritage with Caribbean musical excellence. 
                        We recognize Caribésounds' deep respect for both traditional craftsmanship and modern musical needs. 
                        This partnership allows us to bring drums with historic legacy to musicians creating today's Caribbean sound. 
                        We're inspired by how Caribésounds values the art of drumming as fundamental to musical expression. 
                        Together, we're ensuring that the heartbeat of Caribbean music remains strong and authentic."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.ludwig-drums.com" target="_blank">Visit Ludwig</a>
                    </div>
                </div>

                <!-- Tama -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.tama.com" target="_blank">Tama</a></div>
                    <div class="partner-message">
                        "Tama is excited to partner with Caribésounds, bringing our innovative drum technology to Caribbean percussionists. 
                        We appreciate Caribésounds' focus on durability and reliability—qualities essential for Caribbean touring musicians. 
                        This partnership represents a commitment to supporting drummers who perform in diverse and demanding conditions. 
                        We're impressed by how Caribésounds understands the technical needs of professional Caribbean drummers. 
                        Together, we're building drum setups that can handle any musical challenge the Caribbean presents."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.tama.com" target="_blank">Visit Tama</a>
                    </div>
                </div>

                <!-- Glasser -->
                <div class="partner-card">
                    <div class="partner-name"><a href="https://www.glasserbows.com" target="_blank">Glasser</a></div>
                    <div class="partner-message">
                        "Glasser is proud to partner with Caribésounds, providing durable and reliable carbon fiber bows to Caribbean string players. 
                        We recognize the unique challenges of maintaining traditional string instruments in tropical climates. 
                        This partnership allows us to support musicians who blend classical technique with Caribbean musical styles. 
                        We're committed to helping preserve and advance string music traditions across the islands. 
                        Together, we're ensuring that every bow stroke delivers beauty and precision, regardless of the environment."
                    </div>
                    <div class="partner-website">
                        <a href="https://www.glasserbows.com" target="_blank">Visit Glasser</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>