<?php
/**
 * Template Name: Manage Cookies
 */
get_header(); ?>
<section class="privacy-section">
    <div class="privacy-container" style="max-width: 800px; margin: 0 auto; padding: 40px; text-align: left;">
        <div class="privacy-header">
            <h1 style="color: white; margin-bottom: 20px;">Manage Cookies</h1>
            <p style="color: #d1d5db; font-size: 1.1rem; line-height: 1.6;">
                Effective Date: 18 February 2026
            </p>
        </div>
        <div class="privacy-item" style="margin-top: 30px;">
            <h3 style="color: #3b82f6;">Your Cookie Preferences</h3>
            <p style="color: #d1d5db; line-height: 1.6;">Grounded Dating uses minimal cookies to ensure our site runs smoothly. We do not use third-party tracking cookies or advertising networks that follow you across the internet.</p>
            <br>
            <p style="color: #d1d5db; line-height: 1.6;">We believe your data is your own.</p>
        </div>
        
        <div style="margin-top: 40px; background: rgba(31, 41, 55, 0.5); padding: 30px; border-radius: 12px;">
            <h4 style="color: white; margin-bottom: 15px;">Essential Cookies</h4>
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(75, 85, 99, 0.3); padding-bottom: 15px; margin-bottom: 15px;">
                <span style="color: #d1d5db;">Required for the site to function properly.</span>
                <span style="background: #007520; color: white; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">Always Active</span>
            </div>
            
            <h4 style="color: white; margin-bottom: 15px; margin-top: 25px;">Analytics Cookies</h4>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: #d1d5db;">Used to understand how visitors interact with the site (anonymized data).</span>
                <label style="position: relative; display: inline-block; width: 60px; height: 34px;">
                  <input type="checkbox" checked style="opacity: 0; width: 0; height: 0;">
                  <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #3b82f6; transition: .4s; border-radius: 34px;">
                    <span style="position: absolute; content: ''; height: 26px; width: 26px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; transform: translateX(26px);"></span>
                  </span>
                </label>
            </div>
        </div>
        <button class="form-submit-btn" style="margin-top: 30px;" onclick="alert('Preferences saved.')">Save Preferences</button>
    </div>
</section>
<?php get_footer(); ?>
