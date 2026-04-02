<?php
/**
 * Template Name: Join The Dating Revolution
 * Description: Premium landing page for the dating revolution movement with a CTA to the join form.
 */
get_header(); ?>

<canvas id="canvas-stars"></canvas>

<!-- Hero Section -->
<section class="hero-section" style="min-height: 65vh; position: relative; z-index: 2; display: flex; align-items: center; justify-content: center; text-align: center; padding: 60px 20px;">
    <div style="max-width: 900px; animation: fade-in 1s ease-out;">
        <h1 style="font-family: 'Bell MT', 'Times New Roman', serif; font-size: 4.5rem; color: #3b82f6; margin-bottom: 25px; text-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);">
            The Dating Revolution
        </h1>
        <p style="font-size: 1.35rem; color: #e2e8f0; line-height: 1.8; margin-bottom: 40px;">
            We are rewriting the rules of modern romance. No more endless swiping, superficial profiles, or exhausting text threads. Experience real, verified, and spontaneous face-to-face connections.
        </p>
        <div style="margin-top: 30px;">
            <!-- The specific requirement: "the join button should lead to join form" -->
            <a href="<?php echo home_url('/join'); ?>" class="cta-btn" style="padding: 16px 45px; font-size: 1.25rem; display: inline-block;">
                Join the Revolution
            </a>
        </div>
    </div>
</section>

<!-- Revolution Pillars Section -->
<section style="position: relative; z-index: 2; padding: 80px 20px 100px; background: linear-gradient(180deg, rgba(10, 10, 12, 0) 0%, rgba(10, 10, 12, 0.95) 15%, rgba(10,10,12,1) 100%);">
    <div style="max-width: 1100px; margin: 0 auto; display: grid; gap: 50px;">
        
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="font-size: 2.5rem; color: white; font-family: 'Bell MT', 'Times New Roman', serif;">Why We Are Different</h2>
            <div style="width: 80px; height: 3px; background: #007520; margin: 20px auto 0; border-radius: 2px;"></div>
        </div>

        <!-- Manifesto Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 35px;">
            
            <div style="background: rgba(31, 41, 55, 0.6); border: 1px solid rgba(75, 85, 99, 0.4); border-radius: 20px; padding: 45px 35px; text-align: center; backdrop-filter: blur(10px); transition: all 0.4s ease; cursor: default;" onmouseover="this.style.transform='translateY(-12px)'; this.style.borderColor='rgba(59,130,246,0.6)'; this.style.boxShadow='0 15px 30px rgba(59,130,246,0.15)';" onmouseout="this.style.transform='none'; this.style.borderColor='rgba(75, 85, 99, 0.4)'; this.style.boxShadow='none';">
                <div style="font-size: 3.5rem; margin-bottom: 25px; text-shadow: 0 4px 10px rgba(0,0,0,0.3);">⚖️</div>
                <h3 style="color: #3b82f6; font-size: 1.6rem; margin-bottom: 15px; font-family: 'Bell MT', 'Times New Roman', serif;">End the Inequality</h3>
                <p style="color: #d1d5db; line-height: 1.7; font-size: 1.05rem;">
                    Online dating has created an unbalanced ecosystem. We're removing the "better than" status digital personas create and focusing on the raw, authentic IRL connection.
                </p>
            </div>
            
            <div style="background: rgba(31, 41, 55, 0.6); border: 1px solid rgba(75, 85, 99, 0.4); border-radius: 20px; padding: 45px 35px; text-align: center; backdrop-filter: blur(10px); transition: all 0.4s ease; cursor: default;" onmouseover="this.style.transform='translateY(-12px)'; this.style.borderColor='rgba(59,130,246,0.6)'; this.style.boxShadow='0 15px 30px rgba(59,130,246,0.15)';" onmouseout="this.style.transform='none'; this.style.borderColor='rgba(75, 85, 99, 0.4)'; this.style.boxShadow='none';">
                <div style="font-size: 3.5rem; margin-bottom: 25px; text-shadow: 0 4px 10px rgba(0,0,0,0.3);">🛡️</div>
                <h3 style="color: #3b82f6; font-size: 1.6rem; margin-bottom: 15px; font-family: 'Bell MT', 'Times New Roman', serif;">Verified Connections</h3>
                <p style="color: #d1d5db; line-height: 1.7; font-size: 1.05rem;">
                    No catfishing. No bots. No criminal subscriptions. Our strict ID-verification process ensures that the person you're preparing to meet is exactly who they claim to be.
                </p>
            </div>

            <div style="background: rgba(31, 41, 55, 0.6); border: 1px solid rgba(75, 85, 99, 0.4); border-radius: 20px; padding: 45px 35px; text-align: center; backdrop-filter: blur(10px); transition: all 0.4s ease; cursor: default;" onmouseover="this.style.transform='translateY(-12px)'; this.style.borderColor='rgba(59,130,246,0.6)'; this.style.boxShadow='0 15px 30px rgba(59,130,246,0.15)';" onmouseout="this.style.transform='none'; this.style.borderColor='rgba(75, 85, 99, 0.4)'; this.style.boxShadow='none';">
                <div style="font-size: 3.5rem; margin-bottom: 25px; text-shadow: 0 4px 10px rgba(0,0,0,0.3);">🌱</div>
                <h3 style="color: #3b82f6; font-size: 1.6rem; margin-bottom: 15px; font-family: 'Bell MT', 'Times New Roman', serif;">Personal Growth</h3>
                <p style="color: #d1d5db; line-height: 1.7; font-size: 1.05rem;">
                    It's not just about finding the "perfect match." It's about personal growth, building confidence, and having meaningful conversations naturally in person.
                </p>
            </div>
        </div>

        <div style="background: rgba(0, 117, 32, 0.15); border: 1px solid rgba(0, 117, 32, 0.4); border-radius: 24px; padding: 60px 40px; text-align: center; margin-top: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <h2 style="color: white; font-size: 2.2rem; margin-bottom: 20px; font-family: 'Bell MT', 'Times New Roman', serif;">Ready to leave the apps behind?</h2>
            <p style="color: #d1d5db; font-size: 1.15rem; max-width: 680px; margin: 0 auto 35px auto; line-height: 1.7;">
                Step into the real world. Real people, genuine conversations, and spontaneous chemistry wait for you. Join Grounded Dating today and be part of the change.
            </p>
            <!-- The specific requirement: "the join button should lead to join form" -->
            <a href="<?php echo home_url('/join'); ?>" class="cta-btn" style="padding: 16px 40px; font-size: 1.25rem; display: inline-block; background-color: #007520; color: white; border-radius: 40px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 117, 32, 0.4);" onmouseover="this.style.backgroundColor='#009028'; this.style.transform='translateY(-3px)';" onmouseout="this.style.backgroundColor='#007520'; this.style.transform='none';">
                Take the Leap &mdash; Go to Join Form
            </a>
        </div>
        
    </div>
</section>

<script>
    const canvas = document.getElementById('canvas-stars');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let width, height, stars = [];

        function init() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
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
</script>

<?php get_footer(); ?>
