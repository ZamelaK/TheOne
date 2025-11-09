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
        </form>
    </div>

    <div class="card p-6">
        <h2 class="text-xl font-semibold mb-4">Academic Information</h2>
        
        <div class="space-y-6">
            <div>
                <h3 class="font-semibold mb-3" style="color: hsl(207 79% 68%);">Grade 11 Results</h3>
                <div id="grade11Subjects" class="mb-3"></div>
                <button type="button" onclick="addSubject('grade11Subjects')" class="button" style="background: hsl(210 100% 97%); color: hsl(207 79% 68%); padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i data-lucide="plus" style="width: 1rem; height: 1rem; display: inline;"></i>
                    Add Subject
                </button>
            </div>

            <div>
                <h3 class="font-semibold mb-3" style="color: hsl(207 79% 68%);">Grade 12 First Term</h3>
                <div id="grade12Term1Subjects" class="mb-3"></div>
                <button type="button" onclick="addSubject('grade12Term1Subjects')" class="button" style="background: hsl(210 100% 97%); color: hsl(207 79% 68%); padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i data-lucide="plus" style="width: 1rem; height: 1rem; display: inline;"></i>
                    Add Subject
                </button>
            </div>

            <div>
                <h3 class="font-semibold mb-3" style="color: hsl(207 79% 68%);">Grade 12 Second Term</h3>
                <div id="grade12Term2Subjects" class="mb-3"></div>
                <button type="button" onclick="addSubject('grade12Term2Subjects')" class="button" style="background: hsl(210 100% 97%); color: hsl(207 79% 68%); padding: 0.5rem 1rem; font-size: 0.875rem;">
                    <i data-lucide="plus" style="width: 1rem; height: 1rem; display: inline;"></i>
                    Add Subject
                </button>
            </div>
        </div>
        
        <button type="button" onclick="saveAcademicInfo()" class="button button-primary w-full" style="margin-top: 1.5rem;">Save Academic Information</button>
    </div>

    <div class="card p-6">
        <button type="button" onclick="document.getElementById('profileForm').dispatchEvent(new Event('submit'))" class="button button-primary w-full">Save All Changes</button>
    </div>
</div>

<script>
    let subjectCounter = 0;

    function addSubject(containerId) {
        const container = document.getElementById(containerId);
        const subjectId = `subject_${subjectCounter++}`;
        
        const subjectDiv = document.createElement('div');
        subjectDiv.className = 'mb-3';
        subjectDiv.style.cssText = 'display: grid; grid-template-columns: 2fr 1fr auto; gap: 0.5rem; align-items: center;';
        subjectDiv.innerHTML = `
            <input type="text" class="input" placeholder="Subject name" id="${subjectId}_name">
            <input type="number" class="input" placeholder="Grade %" min="0" max="100" id="${subjectId}_grade">
            <button type="button" onclick="this.parentElement.remove()" style="background: hsl(15 75% 55%); color: white; border: none; border-radius: 0.375rem; padding: 0.5rem; cursor: pointer;">
                <i data-lucide="trash-2" style="width: 1rem; height: 1rem;"></i>
            </button>
        `;
        
        container.appendChild(subjectDiv);
        lucide.createIcons();
    }

    async function saveAcademicInfo() {
        alert('Academic information saved! (In demo mode, this data is stored temporarily)');
    }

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
    
    // Initialize with one subject field for each section
    addSubject('grade11Subjects');
    addSubject('grade12Term1Subjects');
    addSubject('grade12Term2Subjects');
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
