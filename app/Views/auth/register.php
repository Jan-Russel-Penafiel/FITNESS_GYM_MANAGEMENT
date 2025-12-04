<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gym-black via-gym-gray to-gym-black py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full space-y-8">
        <div>
            <div class="mx-auto h-20 w-20 bg-gym-gold rounded-full flex items-center justify-center">
                <i class="fas fa-user-plus text-3xl text-gym-black"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
                Join John's Gym
            </h2>
            <p class="mt-2 text-center text-sm text-gray-400">
                Start your fitness journey with us
            </p>
        </div>
        
        <form class="mt-8 space-y-6" action="<?= base_url('/auth/register') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gym-gold">Personal Information</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-300">First Name</label>
                            <input id="first_name" name="first_name" type="text" required 
                                   class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                                   placeholder="First Name"
                                   value="<?= old('first_name') ?>">
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-300">Last Name</label>
                            <input id="last_name" name="last_name" type="text" required 
                                   class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                                   placeholder="Last Name"
                                   value="<?= old('last_name') ?>">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300">Email Address</label>
                        <input id="email" name="email" type="email" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Email Address"
                               value="<?= old('email') ?>">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300">Phone Number</label>
                        <input id="phone" name="phone" type="tel" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Phone Number"
                               value="<?= old('phone') ?>">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-300">Date of Birth</label>
                            <input id="date_of_birth" name="date_of_birth" type="date" 
                                   class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm"
                                   value="<?= old('date_of_birth') ?>">
                        </div>
                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-300">Gender</label>
                            <select id="gender" name="gender" 
                                    class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm">
                                <option value="">Select Gender</option>
                                <option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                                <option value="other" <?= old('gender') === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-300">Address</label>
                        <textarea id="address" name="address" rows="3"
                                  class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                                  placeholder="Your Address"><?= old('address') ?></textarea>
                    </div>
                </div>

                <!-- Account & Emergency Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gym-gold">Account Information</h3>
                    
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-300">Username</label>
                        <input id="username" name="username" type="text" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Username"
                               value="<?= old('username') ?>">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                        <input id="password" name="password" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Password (min. 6 characters)">
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-300">Confirm Password</label>
                        <input id="confirm_password" name="confirm_password" type="password" required 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Confirm Password">
                    </div>

                    <h4 class="text-md font-medium text-gym-gold mt-6">Emergency Contact</h4>
                    
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-gray-300">Emergency Contact Name</label>
                        <input id="emergency_contact_name" name="emergency_contact_name" type="text" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Emergency Contact Name"
                               value="<?= old('emergency_contact_name') ?>">
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-300">Emergency Contact Phone</label>
                        <input id="emergency_contact_phone" name="emergency_contact_phone" type="tel" 
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                               placeholder="Emergency Contact Phone"
                               value="<?= old('emergency_contact_phone') ?>">
                    </div>
                </div>
            </div>

            <!-- Health & Fitness Information -->
            <div class="space-y-4">
                <h3 class="text-lg font-medium text-gym-gold">Health & Fitness Information</h3>
                
                <div>
                    <label for="medical_conditions" class="block text-sm font-medium text-gray-300">Medical Conditions (Optional)</label>
                    <textarea id="medical_conditions" name="medical_conditions" rows="2"
                              class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                              placeholder="Any medical conditions we should be aware of"><?= old('medical_conditions') ?></textarea>
                </div>

                <div>
                    <label for="fitness_goals" class="block text-sm font-medium text-gray-300">Fitness Goals</label>
                    <textarea id="fitness_goals" name="fitness_goals" rows="3"
                              class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold sm:text-sm" 
                              placeholder="What are your fitness goals?"><?= old('fitness_goals') ?></textarea>
                </div>
            </div>

            <!-- Terms and Conditions -->
            <div class="flex items-center">
                <input id="agree-terms" name="agree-terms" type="checkbox" required
                       class="h-4 w-4 text-gym-gold focus:ring-gym-gold border-gray-300 rounded bg-gym-gray">
                <label for="agree-terms" class="ml-2 block text-sm text-gray-300">
                    I agree to the 
                    <a href="#" class="text-gym-gold hover:text-gym-gold-light">Terms of Service</a> 
                    and 
                    <a href="#" class="text-gym-gold hover:text-gym-gold-light">Privacy Policy</a>
                </label>
            </div>

            <div>
                <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-gym-black bg-gym-gold hover:bg-gym-gold-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gym-gold transition-colors duration-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-user-plus text-gym-black group-hover:text-gym-gray"></i>
                    </span>
                    Create Account
                </button>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-400">
                    Already have an account? 
                    <a href="<?= base_url('/auth/login') ?>" 
                       class="font-medium text-gym-gold hover:text-gym-gold-light">
                        Sign in here
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

<!-- Background Animation -->
<div class="fixed inset-0 -z-10">
    <div class="absolute inset-0 bg-gym-black"></div>
    <div class="absolute top-0 left-0 w-full h-full">
        <div class="animate-pulse absolute top-10 left-10 w-2 h-2 bg-gym-gold rounded-full opacity-30"></div>
        <div class="animate-pulse absolute top-20 right-20 w-1 h-1 bg-gym-gold rounded-full opacity-20" style="animation-delay: 1s;"></div>
        <div class="animate-pulse absolute bottom-20 left-20 w-3 h-3 bg-gym-gold rounded-full opacity-25" style="animation-delay: 2s;"></div>
        <div class="animate-pulse absolute bottom-10 right-10 w-2 h-2 bg-gym-gold rounded-full opacity-30" style="animation-delay: 3s;"></div>
    </div>
</div>
<?= $this->endSection() ?>