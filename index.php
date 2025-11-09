<?php
require_once 'includes/auth.php';
if (isLoggedIn()) {
    header('Location: /dashboard/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NextStep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=PT+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center p-4" style="background: hsl(210 100% 97%)">
        <div class="w-full max-w-md space-y-8">
            <div class="text-center">
                <div class="flex justify-center mb-4">
                    <div class="p-3 rounded-lg" style="background: hsla(207, 79%, 68%, 0.1)">
                        <i data-lucide="graduation-cap" style="width: 3rem; height: 3rem; color: hsl(207 79% 68%)"></i>
                    </div>
                </div>
                <h1 class="text-4xl font-bold mb-2">Welcome to NextStep</h1>
                <p style="color: hsl(210 15% 35%)">
                    Your journey to higher education starts here
                </p>
            </div>

            <div class="card p-8">
                <h2 class="text-2xl font-semibold mb-6">Login</h2>
                <form id="loginForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1" for="email">Email</label>
                        <input
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                            id="email"
                            type="email"
                            required
                            data-testid="input-email"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1" for="password">Password</label>
                        <input
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm"
                            id="password"
                            type="password"
                            required
                            data-testid="input-password"
                        />
                    </div>
                    <div class="text-right">
                        <a href="#" class="text-sm hover:underline" style="color: hsl(207 79% 68%)">
                            Forgot your password?
                        </a>
                    </div>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 h-10 px-4 py-2 w-full"
                        style="background: hsl(207 79% 68%); color: hsl(207 100% 98%)"
                        data-testid="button-signin"
                    >
                        Sign In
                    </button>
                </form>
                <p class="text-center mt-4 text-sm" style="color: hsl(210 15% 35%)">
                    Don't have an account? 
                    <a href="/signup.php" class="hover:underline" style="color: hsl(207 79% 68%)" data-testid="link-signup">
                        Sign up
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const response = await fetch('/api/auth.php?action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    window.location.href = '/dashboard/index.php';
                } else {
                    alert(data.message || 'Login failed');
                }
            } catch (error) {
                console.error('Login error:', error);
                alert('An error occurred. Please check the browser console for details.');
            }
        });
    </script>
</body>
</html>
