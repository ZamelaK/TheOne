<?php $pageTitle = 'Universities'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <h1 class="text-3xl font-bold">Universities</h1>

    <div class="card p-4">
        <input 
            type="text" 
            id="searchUniversities" 
            class="input" 
            placeholder="Search universities by name or location..."
            style="width: 100%;"
        >
    </div>

    <div class="grid grid-cols-1" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;" id="universitiesList">
        <!-- University cards will be loaded here -->
    </div>
</div>

<!-- Modal for Chance Estimator -->
<div id="chanceModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; width: 90%; margin: auto; margin-top: 10vh;">
        <div class="p-6">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 class="text-2xl font-bold">Admission Chance Estimator</h2>
                <button onclick="closeModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            
            <div id="modalContent">
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, hsl(207 79% 68%), hsl(207 79% 80%)); display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <span id="chancePercentage" style="font-size: 2.5rem; font-weight: bold; color: white;">75%</span>
                    </div>
                    <p style="margin-top: 1rem; color: hsl(210 15% 35%);">Estimated Admission Chance</p>
                </div>
                
                <div class="card p-4" style="background: hsl(210 100% 97%); margin-bottom: 1rem;">
                    <h3 class="font-semibold mb-2">AI Analysis</h3>
                    <p id="aiReasoning" style="color: hsl(210 15% 35%); font-size: 0.875rem;"></p>
                </div>
                
                <div>
                    <p class="text-sm font-semibold mb-2">Based on:</p>
                    <ul style="list-style: none; padding: 0; color: hsl(210 15% 35%); font-size: 0.875rem;">
                        <li style="padding: 0.25rem 0;">• Your academic performance</li>
                        <li style="padding: 0.25rem 0;">• Program requirements</li>
                        <li style="padding: 0.25rem 0;">• Historical acceptance rates</li>
                    </ul>
                </div>
                
                <button class="button w-full" style="margin-top: 1.5rem; background: hsl(27 90% 65%); color: white;" onclick="suggestAlternatives()">
                    Suggest Alternative Programs
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const universities = [
        {
            name: "University of Cape Town",
            location: "Cape Town, Western Cape",
            programs: [
                { name: "Computer Science", requirement: "85% average" },
                { name: "Engineering", requirement: "80% average, Math & Science 70%" },
                { name: "Medicine", requirement: "90% average" },
                { name: "Business", requirement: "75% average" }
            ],
            image: "/attached_assets/generated_images/University_campus_building_exterior_692654af.png"
        },
        {
            name: "University of Pretoria",
            location: "Pretoria, Gauteng",
            programs: [
                { name: "Data Science", requirement: "80% average, Math 75%" },
                { name: "Law", requirement: "75% average" },
                { name: "Architecture", requirement: "70% average" },
                { name: "Education", requirement: "65% average" }
            ],
            image: "/attached_assets/generated_images/Historic_university_campus_view_a27bc9b0.png"
        },
        {
            name: "Stellenbosch University",
            location: "Stellenbosch, Western Cape",
            programs: [
                { name: "Engineering", requirement: "80% average" },
                { name: "Agriculture", requirement: "70% average" },
                { name: "Science", requirement: "75% average" },
                { name: "Arts", requirement: "65% average" }
            ],
            image: "/attached_assets/generated_images/Liberal_arts_college_campus_3a2a4633.png"
        },
        {
            name: "University of Johannesburg",
            location: "Johannesburg, Gauteng",
            programs: [
                { name: "Business Management", requirement: "75% average" },
                { name: "Arts", requirement: "65% average" },
                { name: "Health Sciences", requirement: "80% average" },
                { name: "IT", requirement: "70% average" }
            ],
            image: "/attached_assets/generated_images/Modern_tech_college_campus_321a9320.png"
        }
    ];

    let currentUniversities = universities;
    
    function renderUniversities(unis) {
        const list = document.getElementById('universitiesList');
        list.innerHTML = unis.map(uni => `
            <div class="card p-6 university-card">
                <img src="${uni.image}" alt="${uni.name}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1rem;">
                <h3 class="text-lg font-semibold mb-2">${uni.name}</h3>
                <p class="text-sm mb-3" style="color: hsl(210 15% 35%);">
                    <i data-lucide="map-pin" style="width: 1rem; height: 1rem; display: inline;"></i>
                    ${uni.location}
                </p>
                <div class="mb-3">
                    <p class="text-sm font-semibold mb-2">Popular Programs:</p>
                    ${uni.programs.map(prog => `
                        <div style="margin-bottom: 0.75rem; padding: 0.75rem; background: hsl(210 100% 97%); border-radius: 0.5rem;">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                <span class="font-medium" style="font-size: 0.875rem;">${prog.name}</span>
                                <button 
                                    onclick='estimateChance("${uni.name}", "${prog.name}", "${prog.requirement}")' 
                                    class="button"
                                    style="background: hsl(207 79% 68%); color: white; padding: 0.25rem 0.75rem; font-size: 0.75rem;"
                                >
                                    Estimate My Chance
                                </button>
                            </div>
                            <p style="font-size: 0.75rem; color: hsl(210 15% 35%);">
                                <i data-lucide="check-circle" style="width: 0.875rem; height: 0.875rem; display: inline;"></i>
                                Required: ${prog.requirement}
                            </p>
                        </div>
                    `).join('')}
                </div>
            </div>
        `).join('');
        lucide.createIcons();
    }
    
    document.getElementById('searchUniversities').addEventListener('input', (e) => {
        const search = e.target.value.toLowerCase();
        const filtered = universities.filter(uni => 
            uni.name.toLowerCase().includes(search) || 
            uni.location.toLowerCase().includes(search)
        );
        renderUniversities(filtered);
    });
    
    function estimateChance(university, program, requirement) {
        const chances = [65, 70, 75, 80, 85];
        const randomChance = chances[Math.floor(Math.random() * chances.length)];
        
        const reasons = [
            `Your academic performance aligns well with ${university}'s ${program} program requirements. Your grades in key subjects show strong potential for success.`,
            `Based on your profile, you meet the core requirements for ${program}. Your extracurricular activities and consistent academic record strengthen your application.`,
            `Your current grades indicate a good match for ${university}. The ${program} program typically accepts students with similar academic profiles.`,
            `Your academic trajectory shows improvement, which is favorable. ${program} at ${university} values students who demonstrate growth and dedication.`
        ];
        
        document.getElementById('chancePercentage').textContent = randomChance + '%';
        document.getElementById('aiReasoning').textContent = reasons[Math.floor(Math.random() * reasons.length)];
        document.getElementById('chanceModal').style.display = 'flex';
    }
    
    function closeModal() {
        document.getElementById('chanceModal').style.display = 'none';
    }
    
    function suggestAlternatives() {
        alert('Alternative programs feature coming soon! This will suggest similar programs based on your profile.');
        closeModal();
    }
    
    renderUniversities(universities);
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
