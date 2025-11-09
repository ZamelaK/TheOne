<?php $pageTitle = 'My Profile'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <h1 class="text-3xl font-bold">My Profile</h1>

    <div class="card p-6">
        <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
        <form id="profileForm" class="space-y-4">
            <div class="grid grid-cols-1" style="grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" class="input" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Full Name</label>
                    <input type="text" class="input" value="<?php echo htmlspecialchars($_SESSION['full_name'] ?? ''); ?>" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Phone</label>
                    <input type="tel" class="input" id="phone" name="phone">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">ID Number</label>
                    <input type="text" class="input" id="idNumber" name="idNumber">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Preferred Location</label>
                <input type="text" class="input" id="preferredLocation" name="preferredLocation">
            </div>
            
            <div>
                <h3 class="font-semibold mb-2">Preferred Programs</h3>
                <div class="space-y-2">
                    <input type="text" class="input" id="preferredProgram1" name="preferredProgram1" placeholder="First choice">
                    <input type="text" class="input" id="preferredProgram2" name="preferredProgram2" placeholder="Second choice">
                    <input type="text" class="input" id="preferredProgram3" name="preferredProgram3" placeholder="Third choice">
                </div>
            </div>
            
            <button type="submit" class="button button-primary">Save Profile</button>
        </form>
    </div>
</div>

<script>
    async function loadProfile() {
        try {
            const response = await fetch('/api/profile.php');
            const profile = await response.json();
            
            if (profile.phone) document.getElementById('phone').value = profile.phone;
            if (profile.id_number) document.getElementById('idNumber').value = profile.id_number;
            if (profile.preferred_location) document.getElementById('preferredLocation').value = profile.preferred_location;
            if (profile.preferred_program_1) document.getElementById('preferredProgram1').value = profile.preferred_program_1;
            if (profile.preferred_program_2) document.getElementById('preferredProgram2').value = profile.preferred_program_2;
            if (profile.preferred_program_3) document.getElementById('preferredProgram3').value = profile.preferred_program_3;
        } catch (error) {
            console.error('Failed to load profile:', error);
        }
    }
    
    document.getElementById('profileForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const data = {
            phone: document.getElementById('phone').value,
            idNumber: document.getElementById('idNumber').value,
            preferredLocation: document.getElementById('preferredLocation').value,
            preferredProgram1: document.getElementById('preferredProgram1').value,
            preferredProgram2: document.getElementById('preferredProgram2').value,
            preferredProgram3: document.getElementById('preferredProgram3').value,
        };
        
        try {
            const response = await fetch('/api/profile.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                alert('Profile updated successfully!');
            } else {
                alert('Failed to update profile');
            }
        } catch (error) {
            alert('An error occurred. Please try again.');
        }
    });
    
    loadProfile();
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
