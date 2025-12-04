<footer class="bg-gym-black border-t border-gym-gray-light">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Gym Info -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center mb-4">
                    <i class="fas fa-dumbbell text-gym-gold text-2xl mr-3"></i>
                    <h3 class="text-xl font-bold text-white">John's Gym</h3>
                </div>
                <p class="text-gray-400 mb-4 max-w-md">
                    Your premier fitness destination. We're committed to helping you achieve your fitness goals 
                    with state-of-the-art equipment, expert trainers, and a supportive community.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="<?= base_url('/subscriptions/plans') ?>" class="text-gray-400 hover:text-gym-gold transition-colors">Membership Plans</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">Facilities</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">Classes</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">Personal Training</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-gym-gold transition-colors">Nutrition</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-white font-semibold mb-4">Contact Us</h4>
                <div class="space-y-3 text-gray-400">
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-3 text-gym-gold"></i>
                        <span>123 Fitness Street<br>Gym City, GC 12345</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone mr-3 text-gym-gold"></i>
                        <span>(555) 123-4567</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-gym-gold"></i>
                        <span>info@johnsgym.com</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-3 text-gym-gold"></i>
                        <div>
                            <div>Mon-Fri: 5AM-11PM</div>
                            <div>Sat-Sun: 6AM-10PM</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="mt-8 pt-8 border-t border-gym-gray-light">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="text-gray-400 text-sm">
                    © <?= date('Y') ?> John's Gym. All rights reserved.
                </div>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-gym-gold text-sm transition-colors">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-gym-gold text-sm transition-colors">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-gym-gold text-sm transition-colors">Cookie Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>