<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MerlivoToday - Fresh Flowers & Floral Arrangements | Local Florist</title>
    <meta name="description" content="MerlivoToday offers beautiful fresh flowers, custom floral arrangements, wedding bouquets, and seasonal decorations. Expert florists serving the community with passion and creativity since 1987.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .nav-container-x7k9 {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .nav-wrapper-m3p8 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
        }

        .logo-brand-q5w2 {
            font-size: 2rem;
            font-weight: bold;
            color: #27ae60;
            text-decoration: none;
        }

        .nav-menu-r8t4 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-b6y1 {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-link-b6y1:hover {
            color: #27ae60;
        }

        .hero-section-z9x5 {
            background: linear-gradient(rgba(39, 174, 96, 0.8), rgba(46, 204, 113, 0.8)), url('https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero-content-a4n7 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-f2k8 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle-l9p3 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-v7s1 {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-v7s1:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .section-wrapper-h8j4 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .section-title-d3m9 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .services-grid-k5n2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .service-card-w1q6 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .service-card-w1q6:hover {
            transform: translateY(-5px);
        }

        .service-icon-u9e4 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .about-section-t7r2 {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            margin: 4rem 0;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .about-grid-p8x3 {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 3rem;
            align-items: center;
        }

        .about-image-y4k7 {
            border-radius: 15px;
            overflow: hidden;
        }

        .about-image-y4k7 img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .history-timeline-s6m1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            margin: 4rem 0;
        }

        .timeline-item-n3z8 {
            display: flex;
            margin-bottom: 2rem;
            align-items: center;
        }

        .timeline-year-c9v5 {
            background: rgba(255,255,255,0.2);
            padding: 1rem;
            border-radius: 10px;
            margin-right: 2rem;
            font-weight: bold;
            min-width: 100px;
            text-align: center;
        }

        .reviews-section-j2l4 {
            background: #f8f9fa;
            padding: 4rem 2rem;
            margin: 4rem 0;
        }

        .reviews-grid-x5b9 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review-card-m7n3 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .review-stars-q8w4 {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .reviewer-info-k1p7 {
            display: flex;
            align-items: center;
            margin-top: 1rem;
        }

        .reviewer-avatar-z3x6 {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
            background: #27ae60;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .specialty-section-f4g8 {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .specialty-grid-h9j2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .specialty-item-l6k9 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .footer-container-a8s3 {
            background: #2c3e50;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-grid-r5t7 {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section-d2m4 h3 {
            margin-bottom: 1rem;
            color: #27ae60;
        }

        .contact-link-p9x1 {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-link-p9x1:hover {
            color: #27ae60;
        }

        .modal-overlay-b7n5 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-v3k8 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-x4j7 {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .seasonal-section-w8q2 {
            background: url('https://images.pexels.com/photos/1458318/pexels-photo-1458318.jpeg') center/cover;
            background-attachment: fixed;
            padding: 4rem 2rem;
            position: relative;
        }

        .seasonal-overlay-e5r9 {
            background: rgba(46, 204, 113, 0.9);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .seasonal-content-t1y6 {
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
        }

        .process-section-u7i3 {
            background: white;
            padding: 4rem 2rem;
        }

        .process-steps-n4m8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .process-step-g6l2 {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .step-number-c9z4 {
            background: rgba(255,255,255,0.2);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .nav-menu-r8t4 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-f2k8 {
                font-size: 2.5rem;
            }
            
            .about-grid-p8x3 {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-n3z8 {
                flex-direction: column;
                text-align: center;
            }
            
            .timeline-year-c9v5 {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-x7k9">
        <div class="nav-wrapper-m3p8">
            <a href="#home" class="logo-brand-q5w2">MerlivoToday</a>
            <ul class="nav-menu-r8t4">
                <li><a href="#home" class="nav-link-b6y1">Home</a></li>
                <li><a href="#services" class="nav-link-b6y1">Services</a></li>
                <li><a href="#about" class="nav-link-b6y1">About Us</a></li>
                <li><a href="#history" class="nav-link-b6y1">Our Story</a></li>
                <li><a href="#specialties" class="nav-link-b6y1">Specialties</a></li>
                <li><a href="#seasonal" class="nav-link-b6y1">Seasonal</a></li>
                <li><a href="#process" class="nav-link-b6y1">Our Process</a></li>
                <li><a href="#reviews" class="nav-link-b6y1">Reviews</a></li>
                <li><a href="#contact" class="nav-link-b6y1">Contact</a></li>
                <li><span class="nav-link-b6y1" onclick="openModal('privacy')">Privacy</span></li>
                <li><span class="nav-link-b6y1" onclick="openModal('terms')">Terms</span></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-z9x5">
        <div class="hero-content-a4n7">
            <h1 class="hero-title-f2k8">Beautiful Flowers for Every Moment</h1>
            <p class="hero-subtitle-l9p3">Creating stunning floral arrangements that bring joy and elegance to your special occasions since 1987</p>
            <a href="#contact" class="cta-button-v7s1">Order Your Flowers Today</a>
        </div>
    </section>

    <section id="services" class="section-wrapper-h8j4">
        <h2 class="section-title-d3m9">Our Floral Services</h2>
        <div class="services-grid-k5n2">
            <div class="service-card-w1q6">
                <div class="service-icon-u9e4">🌹</div>
                <h3>Wedding Bouquets</h3>
                <p>Exquisite bridal bouquets and wedding arrangements crafted to make your special day unforgettable. We work closely with couples to create personalized floral designs that reflect their unique style and vision.</p>
            </div>
            <div class="service-card-w1q6">
                <div class="service-icon-u9e4">🎉</div>
                <h3>Event Decorations</h3>
                <p>Transform any venue with our stunning event floral decorations. From corporate gatherings to birthday celebrations, we provide comprehensive floral design services that create the perfect atmosphere.</p>
            </div>
            <div class="service-card-w1q6">
                <div class="service-icon-u9e4">💐</div>
                <h3>Fresh Arrangements</h3>
                <p>Daily fresh flower arrangements using the finest blooms sourced from local and international growers. Perfect for home decoration, office spaces, or as thoughtful gifts for loved ones.</p>
            </div>
            <div class="service-card-w1q6">
                <div class="service-icon-u9e4">🌿</div>
                <h3>Sympathy Flowers</h3>
                <p>Compassionate floral tributes to honor and remember loved ones. We understand the importance of these moments and create respectful, beautiful arrangements that provide comfort during difficult times.</p>
            </div>
            <div class="service-card-w1q6">
                <div class="service-icon-u9e4">🎁</div>
                <h3>Gift Bouquets</h3>
                <p>Surprise someone special with our carefully curated gift bouquets. Each arrangement is designed to convey your heartfelt message, whether it's love, appreciation, congratulations, or friendship.</p>
            </div>
            <div class="service-card-w1q6">
                <div class="service-icon-u9e4">🏢</div>
                <h3>Corporate Services</h3>
                <p>Professional floral services for businesses including weekly arrangements, grand opening displays, and corporate event decorations. We help create welcoming environments that impress clients and employees.</p>
            </div>
        </div>
    </section>

    <section id="about" class="section-wrapper-h8j4">
        <div class="about-section-t7r2">
            <div class="about-grid-p8x3">
                <div class="about-image-y4k7">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Florist at work">
                </div>
                <div>
                    <h2>About MerlivoToday</h2>
                    <p>For over three decades, MerlivoToday has been the trusted choice for exceptional floral artistry in our community. Founded by master florist Elena Merlivo in 1987, our family-owned business has grown from a small neighborhood flower shop into a renowned floral design studio.</p>
                    <br>
                    <p>Our team of skilled artisans combines traditional techniques with contemporary design trends to create breathtaking arrangements that exceed expectations. We believe that flowers have the power to transform spaces, elevate moods, and create lasting memories.</p>
                    <br>
                    <p>Every arrangement that leaves our studio is a testament to our commitment to quality, creativity, and customer satisfaction. We source our flowers from the finest growers, ensuring freshness and longevity in every bloom.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-timeline-s6m1">
        <div class="section-wrapper-h8j4">
            <h2 class="section-title-d3m9" style="color: white;">Our Journey Through Time</h2>
            <div class="timeline-item-n3z8">
                <div class="timeline-year-c9v5">1987</div>
                <div>
                    <h3>The Beginning</h3>
                    <p>Elena Merlivo opened the first MerlivoToday shop with a vision to bring European floral artistry to the local community. Starting with just three employees and a passion for beautiful flowers.</p>
                </div>
            </div>
            <div class="timeline-item-n3z8">
                <div class="timeline-year-c9v5">1995</div>
                <div>
                    <h3>Expansion Era</h3>
                    <p>Due to growing demand, we expanded our operations and began offering wedding and event services. This marked the beginning of our reputation as the go-to florist for special occasions.</p>
                </div>
            </div>
            <div class="timeline-item-n3z8">
                <div class="timeline-year-c9v5">2003</div>
                <div>
                    <h3>Innovation Phase</h3>
                    <p>Introduced sustainable practices and began working with eco-friendly suppliers. We also launched our signature preservation techniques that extend the life of our arrangements.</p>
                </div>
            </div>
            <div class="timeline-item-n3z8">
                <div class="timeline-year-c9v5">2015</div>
                <div>
                    <h3>Digital Transformation</h3>
                    <p>Embraced modern technology while maintaining our artisanal approach. Implemented advanced ordering systems and expanded our reach through digital platforms.</p>
                </div>
            </div>
            <div class="timeline-item-n3z8">
                <div class="timeline-year-c9v5">2024</div>
                <div>
                    <h3>Today & Beyond</h3>
                    <p>Continuing to serve our community with the same passion and dedication that started it all, while constantly innovating and adapting to meet our customers' evolving needs.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties" class="specialty-section-f4g8">
        <div class="section-wrapper-h8j4">
            <h2 class="section-title-d3m9" style="color: white;">Our Signature Specialties</h2>
            <div class="specialty-grid-h9j2">
                <div class="specialty-item-l6k9">
                    <h3>Garden Rose Collections</h3>
                    <p>Featuring rare and heirloom varieties sourced from exclusive growers. Our garden roses are known for their exceptional fragrance and unique color variations.</p>
                </div>
                <div class="specialty-item-l6k9">
                    <h3>Tropical Arrangements</h3>
                    <p>Exotic blooms that bring a touch of paradise to any setting. We specialize in birds of paradise, orchids, and other tropical flowers that create stunning focal points.</p>
                </div>
                <div class="specialty-item-l6k9">
                    <h3>Wildflower Meadows</h3>
                    <p>Natural, organic arrangements that capture the beauty of wild meadows. Perfect for rustic weddings and nature-inspired events.</p>
                </div>
                <div class="specialty-item-l6k9">
                    <h3>Succulent Gardens</h3>
                    <p>Low-maintenance living arrangements featuring carefully selected succulents and air plants. These modern designs are perfect for contemporary spaces.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="seasonal" class="seasonal-section-w8q2">
        <div class="seasonal-overlay-e5r9"></div>
        <div class="section-wrapper-h8j4">
            <div class="seasonal-content-t1y6">
                <h2 class="section-title-d3m9" style="color: white;">Seasonal Celebrations</h2>
                <p style="font-size: 1.2rem; margin-bottom: 2rem;">Throughout the year, we celebrate nature's changing seasons with specially curated collections that capture the essence of each time of year.</p>
                <div class="specialty-grid-h9j2">
                    <div class="specialty-item-l6k9">
                        <h3>Spring Awakening</h3>
                        <p>Fresh tulips, daffodils, and cherry blossoms that herald the arrival of spring. Bright, cheerful arrangements that celebrate new beginnings.</p>
                    </div>
                    <div class="specialty-item-l6k9">
                        <h3>Summer Abundance</h3>
                        <p>Vibrant sunflowers, peonies, and hydrangeas that capture the warmth and energy of summer. Perfect for outdoor celebrations and garden parties.</p>
                    </div>
                    <div class="specialty-item-l6k9">
                        <h3>Autumn Harvest</h3>
                        <p>Rich chrysanthemums, dahlias, and seasonal foliage in warm earth tones. These arrangements embody the cozy feeling of fall.</p>
                    </div>
                    <div class="specialty-item-l6k9">
                        <h3>Winter Elegance</h3>
                        <p>Sophisticated arrangements featuring evergreens, white roses, and silver accents. Creating warmth and beauty during the coldest months.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-u7i3">
        <div class="section-wrapper-h8j4">
            <h2 class="section-title-d3m9">Our Creative Process</h2>
            <p style="text-align: center; font-size: 1.1rem; margin-bottom: 2rem;">From concept to creation, we follow a meticulous process to ensure every arrangement exceeds your expectations.</p>
            <div class="process-steps-n4m8">
                <div class="process-step-g6l2">
                    <div class="step-number-c9z4">1</div>
                    <h3>Consultation</h3>
                    <p>We listen to your vision, preferences, and requirements to understand exactly what you're looking for.</p>
                </div>
                <div class="process-step-g6l2">
                    <div class="step-number-c9z4">2</div>
                    <h3>Design</h3>
                    <p>Our expert designers create a custom concept that brings your vision to life while adding our artistic touch.</p>
                </div>
                <div class="process-step-g6l2">
                    <div class="step-number-c9z4">3</div>
                    <h3>Selection</h3>
                    <p>We carefully select the freshest, highest-quality flowers and materials from our trusted suppliers.</p>
                </div>
                <div class="process-step-g6l2">
                    <div class="step-number-c9z4">4</div>
                    <h3>Creation</h3>
                    <p>Our skilled artisans handcraft your arrangement with precision, care, and attention to every detail.</p>
                </div>
                <div class="process-step-g6l2">
                    <div class="step-number-c9z4">5</div>
                    <h3>Delivery</h3>
                    <p>We ensure your flowers arrive fresh and beautiful, exactly when and where you need them.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-j2l4">
        <div class="section-wrapper-h8j4">
            <h2 class="section-title-d3m9">What Our Customers Say</h2>
            <div class="reviews-grid-x5b9">
                <div class="review-card-m7n3">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"MerlivoToday created the most beautiful wedding bouquet I could have ever imagined. Elena and her team understood my vision perfectly and delivered something even more stunning than I had dreamed. The flowers stayed fresh throughout our entire celebration!"</p>
                    <div class="reviewer-info-k1p7">
                        <div class="reviewer-avatar-z3x6">S</div>
                        <div>
                            <strong>Sarah Mitchell</strong><br>
                            <small>Bride, June 2024</small>
                        </div>
                    </div>
                </div>
                <div class="review-card-m7n3">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"I've been ordering corporate arrangements from MerlivoToday for over five years. Their consistency, creativity, and professionalism are unmatched. Our office always looks welcoming and fresh thanks to their weekly deliveries."</p>
                    <div class="reviewer-info-k1p7">
                        <div class="reviewer-avatar-z3x6">M</div>
                        <div>
                            <strong>Michael Rodriguez</strong><br>
                            <small>Office Manager</small>
                        </div>
                    </div>
                </div>
                <div class="review-card-m7n3">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"When my mother passed away, MerlivoToday helped us create a beautiful tribute that perfectly honored her memory. Their compassion and artistry during such a difficult time meant everything to our family."</p>
                    <div class="reviewer-info-k1p7">
                        <div class="reviewer-avatar-z3x6">J</div>
                        <div>
                            <strong>Jennifer Chen</strong><br>
                            <small>Family Service</small>
                        </div>
                    </div>
                </div>
                <div class="review-card-m7n3">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"The seasonal arrangements from MerlivoToday transform our restaurant's atmosphere throughout the year. Customers constantly compliment the beautiful flowers, and they've become a signature part of our dining experience."</p>
                    <div class="reviewer-info-k1p7">
                        <div class="reviewer-avatar-z3x6">D</div>
                        <div>
                            <strong>David Thompson</strong><br>
                            <small>Restaurant Owner</small>
                        </div>
                    </div>
                </div>
                <div class="review-card-m7n3">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"I surprised my wife with a custom anniversary arrangement, and MerlivoToday exceeded all expectations. The attention to detail and the way they incorporated her favorite flowers and colors was absolutely perfect."</p>
                    <div class="reviewer-info-k1p7">
                        <div class="reviewer-avatar-z3x6">R</div>
                        <div>
                            <strong>Robert Kim</strong><br>
                            <small>Anniversary Gift</small>
                        </div>
                    </div>
                </div>
                <div class="review-card-m7n3">
                    <div class="review-stars-q8w4">★★★★★</div>
                    <p>"As an event planner, I've worked with many florists, but MerlivoToday consistently delivers exceptional quality and service. Their creativity and reliability make them my go-to choice for all special events."</p>
                    <div class="reviewer-info-k1p7">
                        <div class="reviewer-avatar-z3x6">L</div>
                        <div>
                            <strong>Lisa Anderson</strong><br>
                            <small>Event Planner</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact" class="footer-container-a8s3">
        <div class="footer-grid-r5t7">
            <div class="footer-section-d2m4">
                                <h3>Contact Information</h3>
                <p>📍 1247 Blossom Avenue<br>
                Garden District, FL 33156</p>
                <p>📞 <a href="tel:+13055429876" class="contact-link-p9x1">(305) 542-9876</a></p>
                <p>✉️ <a href="mailto:hello@merlivotoday.com" class="contact-link-p9x1">hello@merlivotoday.com</a></p>
                <p>🕒 Monday - Saturday: 8:00 AM - 7:00 PM<br>
                Sunday: 10:00 AM - 5:00 PM</p>
            </div>
            <div class="footer-section-d2m4">
                <h3>Our Services</h3>
                <ul style="list-style: none;">
                    <li>• Wedding & Bridal Flowers</li>
                    <li>• Corporate Arrangements</li>
                    <li>• Special Event Decorations</li>
                    <li>• Sympathy & Funeral Flowers</li>
                    <li>• Daily Fresh Bouquets</li>
                    <li>• Seasonal Collections</li>
                </ul>
            </div>
            <div class="footer-section-d2m4">
                <h3>Quick Links</h3>
                <ul style="list-style: none;">
                    <li><a href="#services" class="contact-link-p9x1">Our Services</a></li>
                    <li><a href="#about" class="contact-link-p9x1">About Us</a></li>
                    <li><a href="#history" class="contact-link-p9x1">Our Story</a></li>
                    <li><a href="#reviews" class="contact-link-p9x1">Customer Reviews</a></li>
                    <li><span class="contact-link-p9x1" onclick="openModal('privacy')" style="cursor: pointer;">Privacy Policy</span></li>
                    <li><span class="contact-link-p9x1" onclick="openModal('terms')" style="cursor: pointer;">Terms of Service</span></li>
                </ul>
            </div>
            <div class="footer-section-d2m4">
                <h3>Follow Our Journey</h3>
                <p>Stay connected with MerlivoToday for the latest floral trends, seasonal collections, and special offers.</p>
                <p style="margin-top: 1rem;">
                    <strong>Emergency Orders:</strong><br>
                    <a href="tel:+13055429876" class="contact-link-p9x1">(305) 542-9876</a>
                </p>
                <p style="margin-top: 1rem; font-size: 0.9rem; opacity: 0.8;">
                    Serving the community with beautiful flowers since 1987
                </p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #34495e;">
            <p>© 2024 MerlivoToday. All rights reserved. | Crafted with love and passion for flowers</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-b7n5">
        <div class="modal-content-v3k8">
            <button class="modal-close-x4j7" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Last updated: December 2024</strong></p>
            
            <h3>Information We Collect</h3>
            <p>At MerlivoToday, we collect information you provide directly to us, such as when you place an order, contact us, or sign up for our newsletter. This may include your name, email address, phone number, delivery address, and payment information.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Process and fulfill your flower orders</li>
                <li>Communicate with you about your orders and our services</li>
                <li>Send you promotional materials (with your consent)</li>
                <li>Improve our services and customer experience</li>
                <li>Comply with legal obligations</li>
            </ul>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy. We may share your information with trusted service providers who assist us in operating our business, such as delivery services and payment processors.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of receiving promotional communications from us at any time.</p>
            
            <h3>Cookies</h3>
            <p>Our website may use cookies to enhance your browsing experience. You can choose to disable cookies through your browser settings, though this may affect some functionality of our site.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at:</p>
            <p>Email: privacy@merlivotoday.com<br>
            Phone: (305) 542-9876<br>
            Address: 1247 Blossom Avenue, Garden District, FL 33156</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-b7n5">
        <div class="modal-content-v3k8">
            <button class="modal-close-x4j7" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Last updated: December 2024</strong></p>
            
            <h3>Acceptance of Terms</h3>
            <p>By using MerlivoToday's services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
            
            <h3>Our Services</h3>
            <p>MerlivoToday provides floral design and delivery services. We reserve the right to modify or discontinue any service at any time without notice.</p>
            
            <h3>Orders and Payment</h3>
            <p>All orders are subject to acceptance by MerlivoToday. We reserve the right to refuse or cancel any order for any reason. Payment is due at the time of order placement. We accept major credit cards and cash payments.</p>
            
            <h3>Delivery</h3>
            <p>We make every effort to deliver orders on the requested date and time. However, delivery times are estimates and not guaranteed. Delivery may be affected by weather conditions, traffic, or other circumstances beyond our control.</p>
            
            <h3>Product Substitutions</h3>
            <p>Due to seasonal availability and other factors, we may need to substitute flowers or containers while maintaining the overall design, color scheme, and value of your arrangement.</p>
            
            <h3>Cancellations and Refunds</h3>
            <p>Orders may be cancelled up to 24 hours before the scheduled delivery date for a full refund. Cancellations made less than 24 hours before delivery may be subject to a cancellation fee.</p>
            
            <h3>Care Instructions</h3>
            <p>We provide care instructions with our arrangements. Following these instructions will help ensure the longevity of your flowers. We cannot guarantee the lifespan of fresh flowers due to factors beyond our control.</p>
            
            <h3>Liability</h3>
            <p>Our liability is limited to the purchase price of the floral arrangement. We are not responsible for any indirect, incidental, or consequential damages.</p>
            
            <h3>Intellectual Property</h3>
            <p>All content on our website, including designs, text, graphics, and logos, is the property of MerlivoToday and is protected by copyright and other intellectual property laws.</p>
            
            <h3>Governing Law</h3>
            <p>These terms are governed by the laws of the State of Florida. Any disputes will be resolved in the courts of Florida.</p>
            
            <h3>Contact Information</h3>
            <p>For questions about these Terms of Service, contact us at:</p>
            <p>Email: legal@merlivotoday.com<br>
            Phone: (305) 542-9876<br>
            Address: 1247 Blossom Avenue, Garden District, FL 33156</p>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Modal functions
        function openModal(type) {
            const modal = document.getElementById(type + '-modal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(type) {
            const modal = document.getElementById(type + '-modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal-overlay-b7n5')) {
                e.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.nav-container-x7k9');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                nav.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.service-card-w1q6, .review-card-m7n3, .specialty-item-l6k9, .process-step-g6l2').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '1';
        });

        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.5s ease';
    </script>

<a href="/" alt="stats counter free" target="_blank" >
<img  src="https://sstatic1.histats.com/0.gif?4977134&101" alt="stats counter free" border="0">
    
</body>
</html>


