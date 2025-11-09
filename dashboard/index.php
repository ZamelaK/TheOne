<?php $pageTitle = 'Dashboard'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Student'); ?>!</h1>
        <p style="color: hsl(210 15% 35%); margin-top: 0.25rem">Here's an overview of your applications</p>
    </div>

    <div class="grid grid-cols-1" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: hsl(210 15% 35%)">Applications Submitted</p>
                    <p class="text-3xl font-bold mt-2" id="totalApps">0</p>
                </div>
                <i data-lucide="file-text" style="width: 2rem; height: 2rem; color: hsl(207 79% 68%)"></i>
            </div>
        </div>
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: hsl(210 15% 35%)">Pending Review</p>
                    <p class="text-3xl font-bold mt-2" id="pendingApps">0</p>
                </div>
                <i data-lucide="clock" style="width: 2rem; height: 2rem; color: hsl(27 90% 65%)"></i>
            </div>
        </div>
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: hsl(210 15% 35%)">Offers Received</p>
                    <p class="text-3xl font-bold mt-2" id="acceptedApps">0</p>
                </div>
                <i data-lucide="check-circle" style="width: 2rem; height: 2rem; color: hsl(120 50% 45%)"></i>
            </div>
        </div>
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm" style="color: hsl(210 15% 35%)">Decisions Received</p>
                    <p class="text-3xl font-bold mt-2" id="totalDecisions">0</p>
                </div>
                <i data-lucide="x-circle" style="width: 2rem; height: 2rem; color: hsl(15 75% 55%)"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2" style="gap: 1.5rem;">
        <div class="card p-6">
            <h2 class="text-xl font-semibold mb-4">Application Status</h2>
            <canvas id="statusChart" width="300" height="300"></canvas>
        </div>
        
        <div class="card p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Applications</h2>
            <div id="recentApplications">Loading...</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    async function loadDashboard() {
        try {
            const response = await fetch('/api/applications.php');
            const applications = await response.json();
            
            const pending = applications.filter(a => a.status === 'Pending' || a.status === 'In Review').length;
            const accepted = applications.filter(a => a.status === 'Accepted').length;
            const rejected = applications.filter(a => a.status === 'Rejected').length;
            
            document.getElementById('totalApps').textContent = applications.length;
            document.getElementById('pendingApps').textContent = pending;
            document.getElementById('acceptedApps').textContent = accepted;
            document.getElementById('totalDecisions').textContent = accepted + rejected;
            
            // Create pie chart
            const ctx = document.getElementById('statusChart');
            if (ctx && typeof Chart !== 'undefined') {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Accepted', 'Rejected'],
                        datasets: [{
                            data: [pending || 1, accepted || 1, rejected || 1],
                            backgroundColor: [
                                'hsl(27 90% 65%)',
                                'hsl(120 50% 45%)',
                                'hsl(15 75% 55%)'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 15,
                                    font: {
                                        family: "'PT Sans', sans-serif",
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + context.parsed;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                console.error('Chart.js not loaded or canvas element not found');
            }
            
            if (applications.length > 0) {
                const recent = applications.slice(0, 5);
                document.getElementById('recentApplications').innerHTML = recent.map(app => `
                    <div style="border-bottom: 1px solid hsl(210 20% 88%); padding: 0.75rem 0">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">${app.university}</p>
                                <p class="text-sm" style="color: hsl(210 15% 35%)">${app.program}</p>
                            </div>
                            <span class="badge badge-${app.status === 'Accepted' ? 'success' : app.status === 'Rejected' ? 'danger' : 'warning'}">
                                ${app.status}
                            </span>
                        </div>
                    </div>
                `).join('');
            } else {
                document.getElementById('recentApplications').innerHTML = '<p style="color: hsl(210 15% 35%)">No applications yet. Start by browsing universities!</p>';
            }
        } catch (error) {
            console.error('Failed to load dashboard data:', error);
        }
    }
    
    loadDashboard();
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
