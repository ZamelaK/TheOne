            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        async function logout() {
            try {
                await fetch('/api/auth.php?action=logout', { method: 'POST' });
                window.location.href = '/index.php';
            } catch (error) {
                console.error('Logout failed:', error);
            }
        }
    </script>
</body>
</html>
