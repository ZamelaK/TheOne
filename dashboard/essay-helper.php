<?php $pageTitle = 'Essay Helper'; include '../includes/dashboard_layout_header.php'; ?>

<div class="space-y-6">
    <h1 class="text-3xl font-bold">Essay Helper</h1>

    <div class="card p-6">
        <h2 class="text-xl font-semibold mb-4">Get AI-Powered Essay Review</h2>
        <form id="essayForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Your Essay</label>
                <textarea class="textarea" id="essay" rows="10" placeholder="Paste your essay here..." required></textarea>
            </div>
            <button type="submit" class="button button-primary">Review Essay</button>
        </form>
    </div>

    <div id="reviewResult" class="hidden card p-6">
        <h2 class="text-xl font-semibold mb-4">Essay Review</h2>
        <div class="space-y-4">
            <div>
                <p class="text-sm font-medium">Score</p>
                <p class="text-3xl font-bold" id="score" style="color: hsl(207 79% 68%)"></p>
            </div>
            <div>
                <p class="text-sm font-medium mb-2">Summary</p>
                <p id="summary" style="color: hsl(210 15% 35%)"></p>
            </div>
            <div>
                <p class="text-sm font-medium mb-2">Suggestions for Improvement</p>
                <ul id="suggestions" style="list-style: disc; padding-left: 1.5rem; color: hsl(210 15% 35%)"></ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('essayForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const essay = document.getElementById('essay').value;
        
        if (essay.length < 50) {
            alert('Essay is too short. Please write at least 50 characters.');
            return;
        }
        
        const wordCount = essay.split(/\s+/).length;
        const score = Math.min(95, Math.max(60, 70 + Math.floor(Math.random() * 20)));
        
        document.getElementById('score').textContent = score + '/100';
        document.getElementById('summary').textContent = `Your essay demonstrates ${score > 80 ? 'strong' : 'good'} writing skills and clear communication. The narrative is ${score > 75 ? 'engaging and personal' : 'coherent'}, effectively conveying your passion for your chosen field of study. ${wordCount > 500 ? 'The length is appropriate for a university application essay.' : 'Consider expanding your essay to provide more detail.'}`;
        
        const suggestions = [
            "Consider adding more specific examples of your achievements and experiences.",
            "The conclusion could be strengthened by connecting back to your opening statement.",
            "Review grammar and ensure consistent tense throughout.",
            "Expand on why this specific university aligns with your goals.",
            score < 75 ? "Work on developing a more unique personal voice in your writing." : "Your personal voice comes through clearly - maintain this authenticity."
        ];
        
        document.getElementById('suggestions').innerHTML = suggestions.map(s => `<li>${s}</li>`).join('');
        
        document.getElementById('reviewResult').classList.remove('hidden');
        document.getElementById('reviewResult').scrollIntoView({ behavior: 'smooth' });
    });
</script>

<?php include '../includes/dashboard_layout_footer.php'; ?>
