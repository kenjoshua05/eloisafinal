    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>🥥 Cala Crunch</h4>
                    <p>We're passionate about creating the finest coconut flour cookies...</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#benefits">Health Benefits</a></li>
                        <li><a href="#ingredients">Ingredients</a></li>
                        <li><a href="#contact">Visit Store</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <ul class="footer-links">
                        <li><a href="tel:+631234567890">📞 +63 123 456 7890</a></li>
                        <li><a href="mailto:hello@calacrunch.com">✉️ hello@calacrunch.com</a></li>
                        <li>📍 Polangui, Albay</li>
                        <li>🕒 Mon-Sat: 8AM-7PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Cala Crunch. Made with love and natural ingredients. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <?php if (isset($_SESSION['user_id'])): ?>
        <?php include 'super-admin/components/user_profile_modal.php'; ?>
    <?php endif; ?>

    <script src="script.js"></script>
    <script src="super-admin/components/user-profile-modal.js"></script>
</body>
</html>
