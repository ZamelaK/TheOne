<?php $pageTitle = 'My Documents'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold">My Documents</h1>
        <button onclick="showAddDocumentModal()" class="button button-primary">Add Document</button>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Date Uploaded</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="documentsTable">
                <tr>
                    <td colspan="4" style="text-align: center; color: hsl(210 15% 35%)">Loading...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div id="addDocumentModal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000;">
    <div class="card p-6" style="max-width: 500px; width: 100%;">
        <h2 class="text-xl font-semibold mb-4">Add Document</h2>
        <form id="addDocumentForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Document Name</label>
                <input type="text" class="input" id="docName" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Type</label>
                <select class="input" id="docType">
                    <option value="id">ID</option>
                    <option value="transcript">Transcript</option>
                    <option value="essay">Essay</option>
                    <option value="certificate">Certificate</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="button button-primary">Add</button>
                <button type="button" onclick="hideAddDocumentModal()" class="button" style="background: hsl(210 30% 88%)">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    async function loadDocuments() {
        try {
            const response = await fetch('/api/documents.php');
            const documents = await response.json();
            
            const tbody = document.getElementById('documentsTable');
            
            if (documents.length > 0) {
                tbody.innerHTML = documents.map(doc => `
                    <tr>
                        <td class="font-medium">${doc.name}</td>
                        <td>${doc.type.toUpperCase()}</td>
                        <td>${new Date(doc.date_uploaded).toLocaleDateString()}</td>
                        <td>
                            <button onclick="deleteDocument(${doc.id})" class="text-sm" style="color: hsl(0 70% 55%)">Delete</button>
                        </td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; color: hsl(210 15% 35%)">No documents yet</td></tr>';
            }
        } catch (error) {
            console.error('Failed to load documents:', error);
        }
    }
    
    function showAddDocumentModal() {
        document.getElementById('addDocumentModal').classList.remove('hidden');
        document.getElementById('addDocumentModal').style.display = 'flex';
    }
    
    function hideAddDocumentModal() {
        document.getElementById('addDocumentModal').classList.add('hidden');
        document.getElementById('addDocumentModal').style.display = 'none';
        document.getElementById('addDocumentForm').reset();
    }
    
    document.getElementById('addDocumentForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const data = {
            name: document.getElementById('docName').value,
            type: document.getElementById('docType').value
        };
        
        try {
            const response = await fetch('/api/documents.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            if (response.ok) {
                hideAddDocumentModal();
                loadDocuments();
            } else {
                alert('Failed to add document');
            }
        } catch (error) {
            alert('An error occurred. Please try again.');
        }
    });
    
    async function deleteDocument(id) {
        if (!confirm('Are you sure you want to delete this document?')) return;
        
        try {
            const response = await fetch(`/api/documents.php?id=${id}`, { method: 'DELETE' });
            if (response.ok) {
                loadDocuments();
            } else {
                alert('Failed to delete document');
            }
        } catch (error) {
            alert('An error occurred. Please try again.');
        }
    }
    
    loadDocuments();
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
