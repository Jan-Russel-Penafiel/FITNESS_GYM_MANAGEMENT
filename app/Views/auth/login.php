<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gym-black via-gym-gray to-gym-black py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-20 w-20 bg-gym-gold rounded-full flex items-center justify-center">
                <i class="fas fa-dumbbell text-3xl text-gym-black"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
                Sign in to your account
            </h2>
            <p class="mt-2 text-center text-sm text-gray-400">
                Welcome back to 
                <span class="font-medium text-gym-gold">John's Gym</span>
            </p>
        </div>
        
        <form class="mt-8 space-y-6" action="<?= base_url('/auth/login') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="remember" value="true">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="username" class="sr-only">Username or Email</label>
                    <input id="username" name="username" type="text" required 
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-t-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold focus:z-10 sm:text-sm" 
                           placeholder="Username or Email"
                           value="<?= old('username') ?>">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" required 
                           class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gym-gray-light placeholder-gray-400 text-white bg-gym-gray rounded-b-md focus:outline-none focus:ring-gym-gold focus:border-gym-gold focus:z-10 sm:text-sm" 
                           placeholder="Password">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox" 
                           class="h-4 w-4 text-gym-gold focus:ring-gym-gold border-gray-300 rounded bg-gym-gray">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-300">
                        Remember me
                    </label>
                </div>

                <div class="text-sm">
                    <a href="#" class="font-medium text-gym-gold hover:text-gym-gold-light">
                        Forgot your password?
                    </a>
                </div>
            </div>

            <div>
                <button type="submit" 
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-gym-black bg-gym-gold hover:bg-gym-gold-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gym-gold transition-colors duration-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-sign-in-alt text-gym-black group-hover:text-gym-gray"></i>
                    </span>
                    Sign in
                </button>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-400">
                    Don't have an account? 
                    <a href="<?= base_url('/auth/register') ?>" 
                       class="font-medium text-gym-gold hover:text-gym-gold-light">
                        Register now
                    </a>
                </p>
            </div>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-6 p-4 bg-gym-gray-light rounded-md">
            <h4 class="text-sm font-medium text-gym-gold mb-2">Demo Credentials:</h4>
            <div class="text-xs text-gray-300 space-y-1">
                <p><strong>Admin:</strong> admin / admin123</p>
                <p><strong>User:</strong> Register to create a new user account</p>
            </div>
        </div>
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