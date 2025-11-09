<?php $pageTitle = 'Universities'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <h1 class="text-3xl font-bold">Universities</h1>

    <div class="grid grid-cols-1" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;" id="universitiesList">
        <!-- University cards will be loaded here -->
    </div>
</div>

<script>
    const universities = [
        {
            name: "University of Cape Town",
            location: "Cape Town, Western Cape",
            programs: ["Computer Science", "Engineering", "Medicine", "Business"],
            image: "/attached_assets/generated_images/University_campus_building_exterior_692654af.png"
        },
        {
            name: "University of Pretoria",
            location: "Pretoria, Gauteng",
            programs: ["Data Science", "Law", "Architecture", "Education"],
            image: "/attached_assets/generated_images/Historic_university_campus_view_a27bc9b0.png"
        },
        {
            name: "Stellenbosch University",
            location: "Stellenbosch, Western Cape",
            programs: ["Engineering", "Agriculture", "Science", "Arts"],
            image: "/attached_assets/generated_images/Liberal_arts_college_campus_3a2a4633.png"
        },
        {
            name: "University of Johannesburg",
            location: "Johannesburg, Gauteng",
            programs: ["Business Management", "Arts", "Health Sciences", "IT"],
            image: "/attached_assets/generated_images/Modern_tech_college_campus_321a9320.png"
        }
    ];

    const list = document.getElementById('universitiesList');
    list.innerHTML = universities.map(uni => `
        <div class="card p-6">
            <img src="${uni.image}" alt="${uni.name}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1rem;">
            <h3 class="text-lg font-semibold mb-2">${uni.name}</h3>
            <p class="text-sm mb-3" style="color: hsl(210 15% 35%)">${uni.location}</p>
            <div class="mb-3">
                <p class="text-sm font-medium mb-1">Programs:</p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    ${uni.programs.map(prog => `<span class="badge badge-success">${prog}</span>`).join('')}
                </div>
            </div>
            <button class="button button-primary w-full">View Details</button>
        </div>
    `).join('');
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
