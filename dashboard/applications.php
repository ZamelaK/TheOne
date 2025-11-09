<?php $pageTitle = 'Applications'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">My Applications</h1>
        <button onclick="showSubmitApplicationModal()" class="button button-primary">
            <i data-lucide="plus" style="width: 1rem; height: 1rem; display: inline;"></i>
            Submit New Application
        </button>
    </div>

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

<!-- Submit Application Modal -->
<div id="submitApplicationModal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000;">
    <div class="card p-6" style="max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 class="text-2xl font-bold">Submit New Application</h2>
            <button onclick="hideSubmitApplicationModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        
        <form id="submitApplicationForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">University</label>
                <select class="input" id="appUniversity" required>
                    <option value="">Select University</option>
                    <option value="University of Cape Town">University of Cape Town</option>
                    <option value="University of Pretoria">University of Pretoria</option>
                    <option value="Stellenbosch University">Stellenbosch University</option>
                    <option value="University of Johannesburg">University of Johannesburg</option>
                    <option value="University of the Witwatersrand">University of the Witwatersrand</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Program</label>
                <input type="text" class="input" id="appProgram" placeholder="e.g., Computer Science" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Application Type</label>
                <select class="input" id="appType">
                    <option value="Undergraduate">Undergraduate</option>
                    <option value="Postgraduate">Postgraduate</option>
                    <option value="Honours">Honours</option>
                    <option value="Masters">Masters</option>
                    <option value="PhD">PhD</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Expected Start Date</label>
                <select class="input" id="appStartDate">
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Personal Statement</label>
                <textarea class="input" id="appStatement" rows="4" placeholder="Why do you want to study this program?"></textarea>
            </div>
            
            <div class="card p-4" style="background: hsl(210 100% 97%);">
                <p class="text-sm font-semibold mb-2">Required Documents:</p>
                <ul style="list-style: none; padding: 0; font-size: 0.875rem; color: hsl(210 15% 35%);">
                    <li style="padding: 0.25rem 0;">
                        <i data-lucide="check-circle" style="width: 1rem; height: 1rem; display: inline;"></i>
                        ID Document
                    </li>
                    <li style="padding: 0.25rem 0;">
                        <i data-lucide="check-circle" style="width: 1rem; height: 1rem; display: inline;"></i>
                        Academic Transcripts
                    </li>
                    <li style="padding: 0.25rem 0;">
                        <i data-lucide="check-circle" style="width: 1rem; height: 1rem; display: inline;"></i>
                        Personal Statement / Essay
                    </li>
                </ul>
                <p class="text-sm" style="margin-top: 0.5rem;">Upload these in the <a href="/dashboard/documents.php" style="color: hsl(207 79% 68%);">My Documents</a> section</p>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="button button-primary w-full">Submit Application</button>
                <button type="button" onclick="hideSubmitApplicationModal()" class="button w-full" style="background: hsl(210 30% 88%)">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showSubmitApplicationModal() {
        document.getElementById('submitApplicationModal').classList.remove('hidden');
        document.getElementById('submitApplicationModal').style.display = 'flex';
        lucide.createIcons();
    }
    
    function hideSubmitApplicationModal() {
        document.getElementById('submitApplicationModal').classList.add('hidden');
        document.getElementById('submitApplicationModal').style.display = 'none';
        document.getElementById('submitApplicationForm').reset();
    }
    
    document.getElementById('submitApplicationForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const data = {
            university: document.getElementById('appUniversity').value,
            program: document.getElementById('appProgram').value,
            application_type: document.getElementById('appType').value,
            start_date: document.getElementById('appStartDate').value,
            statement: document.getElementById('appStatement').value
        };
        
        try {
            const response = await fetch('/api/applications.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                alert('Application submitted successfully!');
                hideSubmitApplicationModal();
                loadApplications();
            } else {
                alert('Failed to submit application');
            }
        } catch (error) {
            alert('An error occurred. Please try again.');
        }
    });
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
