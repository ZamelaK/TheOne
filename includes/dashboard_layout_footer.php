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

        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('open');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const menuBtn = document.querySelector('.mobile-menu-btn');
            
            if (window.innerWidth <= 768 && sidebar.classList.contains('open')) {
                if (!sidebar.contains(event.target) && !menuBtn.contains(event.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    </script>
</body>
</html>
