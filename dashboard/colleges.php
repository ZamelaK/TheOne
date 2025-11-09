<?php $pageTitle = 'Colleges'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <h1 class="text-3xl font-bold">Colleges</h1>

    <div class="grid grid-cols-1" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;" id="collegesList">
        <!-- College cards will be loaded here -->
    </div>
</div>

<script>
    const colleges = [
        {
            name: "Cape Peninsula University of Technology",
            location: "Cape Town, Western Cape",
            programs: ["Information Technology", "Engineering", "Business", "Design"],
            image: "/attached_assets/generated_images/Modern_tech_college_campus_321a9320.png"
        },
        {
            name: "Durban University of Technology",
            location: "Durban, KwaZulu-Natal",
            programs: ["Accounting", "Engineering", "Health Sciences", "Arts"],
            image: "/attached_assets/generated_images/Business_college_campus_building_1a891100.png"
        },
        {
            name: "Tshwane University of Technology",
            location: "Pretoria, Gauteng",
            programs: ["Engineering", "Science", "Management", "Arts"],
            image: "/attached_assets/generated_images/Medical_college_campus_facility_740dd83e.png"
        }
    ];

    const list = document.getElementById('collegesList');
    list.innerHTML = colleges.map(college => `
        <div class="card p-6">
            <img src="${college.image}" alt="${college.name}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1rem;">
            <h3 class="text-lg font-semibold mb-2">${college.name}</h3>
            <p class="text-sm mb-3" style="color: hsl(210 15% 35%)">${college.location}</p>
            <div class="mb-3">
                <p class="text-sm font-medium mb-1">Programs:</p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    ${college.programs.map(prog => `<span class="badge badge-success">${prog}</span>`).join('')}
                </div>
            </div>
            <button class="button button-primary w-full">View Details</button>
        </div>
    `).join('');
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
