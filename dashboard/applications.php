<?php $pageTitle = 'Applications'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <h1 class="text-3xl font-bold">My Applications</h1>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>University</th>
                    <th>Program</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody id="applicationsTable">
                <tr>
                    <td colspan="5" style="text-align: center; color: hsl(210 15% 35%)">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    async function loadApplications() {
        try {
            const response = await fetch('/api/applications.php');
            const applications = await response.json();
            
            const tbody = document.getElementById('applicationsTable');
            
            if (applications.length > 0) {
                tbody.innerHTML = applications.map(app => `
                    <tr data-testid="row-application-${app.id}">
                        <td class="font-medium">${app.university}</td>
                        <td>${app.program}</td>
                        <td>
                            <span class="badge badge-${app.status === 'Accepted' ? 'success' : app.status === 'Rejected' ? 'danger' : 'warning'}" data-testid="badge-status-${app.id}">
                                ${app.status}
                            </span>
                        </td>
                        <td>${new Date(app.date_submitted).toLocaleDateString()}</td>
                        <td class="text-sm" style="color: hsl(210 15% 35%)">${app.feedback || 'Awaiting review'}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: hsl(210 15% 35%)">No applications yet</td></tr>';
            }
        } catch (error) {
            console.error('Failed to load applications:', error);
        }
    }
    
    loadApplications();
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
