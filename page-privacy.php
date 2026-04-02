<?php
/**
 * Template Name: Privacy Policy
 * Description: Custom privacy policy template
 */
get_header();
?>

    <canvas id="canvas-stars"></canvas>

    <section class="privacy-section">
        <div class="privacy-container" style="max-width: 800px; margin: 50px auto; background: rgba(31, 41, 55, 0.6); border: 1px solid rgba(75, 85, 99, 0.3); padding: 40px; border-radius: 12px; backdrop-filter: blur(10px);">
            <h2 style="font-size: 2.5rem; color: white; margin-bottom: 30px; text-align: center;">Privacy Policy</h2>
            
            <div class="privacy-content" style="color: #d1d5db; line-height: 1.8;">
                <div class="privacy-sections">
                    
                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Who we are</h4>
                        <p>Our website address is: <a href="http://build.nadiaaghios.com" target="_blank" style="color: #3b82f6; text-decoration: none;">http://build.nadiaaghios.com</a>.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Comments</h4>
                        <p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor’s IP address and browser user agent string to help spam detection.</p>
                        <p>An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here: <a href="https://automattic.com/privacy/" target="_blank" style="color: #3b82f6; text-decoration: none;">https://automattic.com/privacy/</a>. After approval of your comment, your profile picture is visible to the public in the context of your comment.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Media</h4>
                        <p>If you upload images to the website, you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Cookies</h4>
                        <p>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year.</p>
                        <p>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</p>
                        <p>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for two days, and screen options cookies last for a year. If you select "Remember Me", your login will persist for two weeks. If you log out of your account, the login cookies will be removed.</p>
                        <p>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after 1 day.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Embedded content from other websites</h4>
                        <p>Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>
                        <p>These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content, including tracking your interaction with the embedded content if you have an account and are logged in to that website.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Who we share your data with</h4>
                        <p>If you request a password reset, your IP address will be included in the reset email.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">How long we retain your data</h4>
                        <p>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>
                        <p>For users that register on our website (if any), we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">What rights you have over your data</h4>
                        <p>If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes.</p>
                    </div>

                    <div class="privacy-item" style="margin-bottom: 30px;">
                        <h4 style="color: white; font-size: 1.25rem; margin-bottom: 10px;">Where your data is sent</h4>
                        <p>Visitor comments may be checked through an automated spam detection service.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Script for starry background -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('canvas-stars');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                let width, height, stars = [];

                function init() {
                    width = canvas.width = window.innerWidth;
                    height = canvas.height = document.documentElement.scrollHeight;
                    stars = [];
                    for (let i = 0; i < 400; i++) {
                        stars.push({
                            x: Math.random() * width,
                            y: Math.random() * height,
                            radius: Math.random() * 1.5 + 0.2,
                            vx: (Math.random() - 0.5) * 0.3,
                            vy: (Math.random() - 0.5) * 0.3,
                            alpha: Math.random(),
                            dAlpha: (Math.random() * 0.02) - 0.01
                        });
                    }
                }

                function draw() {
                    ctx.clearRect(0, 0, width, height);
                    
                    stars.forEach(star => {
                        star.alpha += star.dAlpha;
                        if(star.alpha <= 0.1 || star.alpha >= 1) {
                            star.dAlpha = -star.dAlpha;
                        }

                        ctx.beginPath();
                        ctx.arc(star.x, star.y, star.radius, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(255, 255, 255, ${star.alpha})`;
                        ctx.fill();
                        
                        star.x += star.vx;
                        star.y += star.vy;

                        if (star.x < 0) star.x = width;
                        if (star.x > width) star.x = 0;
                        if (star.y < 0) star.y = height;
                        if (star.y > height) star.y = 0;
                    });
                    requestAnimationFrame(draw);
                }

                window.addEventListener('resize', init);
                init();
                draw();
            }
        });
    </script>

<?php get_footer(); ?>
