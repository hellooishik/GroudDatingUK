<?php
/**
 * Template Name: Feedback
 */
get_header(); ?>
<section class="join-section" style="min-height: 80vh;">
    <div class="join-container">
        <div class="join-form-wrapper" style="max-width: 600px; margin: 0 auto; padding: 40px; text-align: left;">
            <h1 style="text-align: center; margin-bottom: 20px;">We Value Your Feedback</h1>
            <p style="color: #9ca3af; text-align: center; margin-bottom: 40px;">How can we improve? Let us know below.</p>
            
            <form class="join-form" id="feedback-form" action="#" method="POST">
                <div class="form-group full-width" style="margin-bottom: 20px;">
                    <label for="feedback-name">Name</label>
                    <input type="text" id="feedback-name" name="feedback_name" required>
                </div>
                
                <div class="form-group full-width" style="margin-bottom: 20px;">
                    <label for="feedback-email">Email Address</label>
                    <input type="email" id="feedback-email" name="feedback_email" required>
                </div>
                
                <div class="form-group full-width" style="margin-bottom: 30px;">
                    <label for="feedback-message">Your Message</label>
                    <textarea id="feedback-message" name="feedback_message" rows="6" required></textarea>
                </div>
                
                <button type="submit" class="form-submit-btn" style="width: 100%;">Submit Feedback</button>
            </form>
            <script>
                document.getElementById('feedback-form').addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('Thank you for your feedback! We appreciate it.');
                    this.reset();
                });
            </script>
        </div>
    </div>
</section>
<?php get_footer(); ?>
