<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

// Fetch departments for the dropdown selector
$dept_query = "SELECT * FROM departments";
$depts = $conn->query($dept_query);
?>

<div class="bg-gradient-to-r from-blue-900 to-cyan-700 py-12 px-4 text-white">
    <div class="max-w-4xl mx-auto text-center mb-6">
        <h1 class="text-3xl font-bold mb-2">Book an Appointment</h1>
        <p class="text-xs text-cyan-200">Powered by automated AI Diagnostic Triage assistance</p>
    </div>

    <!-- Patient Booking Form -->
    <form action="book.php" method="POST" class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg text-gray-800 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Name</label>
                <input type="text" name="name" required class="border p-2 rounded w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone Number</label>
                <input type="text" name="phone" required class="border p-2 rounded w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Appointment Date</label>
                <!-- Added id="appointment-date" for JavaScript chronological boundary restriction -->
                <input type="date" id="appointment-date" name="date" required class="border p-2 rounded w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Time Slot</label>
                <select name="appointment_time" required class="border p-2 rounded w-full text-sm bg-white">
                    <option value="09:00:00">09:00 AM</option>
                    <option value="10:00:00">10:00 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="14:00:00">02:00 PM</option>
                    <option value="15:00:00">03:00 PM</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Describe Your Symptoms</label>
            <textarea id="symptom-input" name="symptoms" rows="2" class="border p-2 rounded w-full text-sm outline-none placeholder-gray-400" placeholder="e.g., experiencing severe chest pain or muscle cramps..."></textarea>
        </div>

        <!-- Real-Time AI Diagnostics Evaluation Display Panel -->
        <div id="ai-analysis-panel" class="hidden bg-slate-50 border p-3 rounded-lg flex justify-between items-center">
            <div>
                <p id="ai-prediction-text" class="text-sm font-semibold text-slate-800"></p>
            </div>
            <span id="ai-badge-risk" class="px-2.5 py-1 rounded text-xs font-bold uppercase"></span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Assigned Department</label>
                <select id="department-select" name="department_id" required class="border p-2 rounded w-full text-sm bg-white">
                    <option value="">Select Department</option>
                    <?php if($depts && $depts->num_rows > 0): while($row = $depts->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                    <?php endwhile; endif; ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold p-2.5 rounded w-full text-sm shadow transition">Confirm Booking</button>
            </div>
        </div>
    </form>
</div>

<script>
// ========================================================
// FEATURE 1: CHRONOLOGICAL INPUT DATE RESTRICTION
// ========================================================
// Restricts calendar selection so patients cannot pick past dates
const dateInput = document.getElementById('appointment-date');
dateInput.min = new Date().toISOString().split('T')[0];

// ========================================================
// FEATURE 2: LIVE NLP SYMPTOM DIAGNOSTIC TRIAGE
// ========================================================
document.getElementById('symptom-input').addEventListener('input', function() {
    const text = this.value.toLowerCase();
    const panel = document.getElementById('ai-analysis-panel');
    const predictionText = document.getElementById('ai-prediction-text');
    const badgeRisk = document.getElementById('ai-badge-risk');
    const selectDept = document.getElementById('department-select');

    if (text.trim().length < 5) {
        panel.classList.add('hidden');
        return;
    }
    
    // Keyword dictionary matching your medical departments matrix
  const dictionary = {
    1: { 
        name: 'Cardiology', 
        risk: 'Critical',
        keywords: [
            'chest pain', 'heart', 'bp', 'palpitations', 'angina', 'cardiac', 'myocardial', 
            'shortness of breath', 'left arm pain', 'jaw pressure', 'sweating', 'dizziness', 
            'irregular pulse', 'fluttering', 'arrhythmia', 'hypertension', 'blood pressure', 
            'clot', 'valve', 'murmur', 'congestive', 'tachycardia', 'bradycardia', 
            'ischemic', 'artery spasm'
        ] 
    },
    2: { 
        name: 'Orthopedics', 
        risk: 'Moderate',
        keywords: [
            'bone', 'fracture', 'joint', 'knee', 'leg cramp', 'cramps', 'muscle catch', 
            'sprain', 'ligament', 'tendon', 'dislocation', 'arthritis', 'back pain', 
            'spine', 'swelling', 'stiffness', 'sciatica', 'cartilage', 'fractured', 
            'broken', 'osteoporosis', 'gout', 'rheumatism', 'disc slip', 'bursitis'
        ] 
    },
    3: { 
        name: 'Neurology', 
        risk: 'High',
        keywords: [
            'migraine', 'seizure', 'paralysis', 'brain', 'severe headache', 'numbness', 
            'tingling', 'stroke', 'epilepsy', 'tremor', 'fainting', 'blackout', 
            'vertigo', 'loss of balance', 'slurred speech', 'concussion', 'neuralgia', 
            'sciatica', 'amnesia', 'dementia', 'spasm', 'twitching', 'nerve pain', 
            'shaking', 'throbbing head'
        ] 
    },
    4: { 
        name: 'General Medicine', 
        risk: 'Low',
        keywords: [
            'fever', 'cough', 'cold', 'infection', 'shivering', 'weakness', 
            'fatigue', 'body ache', 'sore throat', 'headache', 'chills', 'flu', 
            'viral', 'bacterial', 'malaise', 'lethargy', 'runny nose', 'sneezing', 
            'swollen glands', 'dehydration', 'appetite loss', 'sweats', 'inflammation', 
            'exhaustion', 'general malaise'
        ] 
    },
    5: { 
        name: 'Dermatology', 
        risk: 'Low',
        keywords: [
            'skin', 'rash', 'itch', 'allergy', 'redness', 'acne', 'blister', 
            'eczema', 'psoriasis', 'hive', 'dry skin', 'peeling', 'pigmentation', 
            'wart', 'mole', 'burn', 'sunburn', 'lesion', 'fungal', 'ringworm', 
            'dermatitis', 'scalp irritation', 'boil', 'scabs', 'hives'
        ] 
    },
    6: { 
        name: 'Gastroenterology', 
        risk: 'Moderate',
        keywords: [
            'stomach', 'vomiting', 'diarrhea', 'acidity', 'gas', 'indigestion', 'nausea', 
            'bloating', 'cramp', 'belly', 'heartburn', 'acid reflux', 'constipation', 
            'loose motions', 'gastric', 'ulcer', 'abdominals', 'flatulence', 'bile', 
            'vomit', 'food poisoning', 'appendix pain', 'bowel', 'cramping', 'stool'
        ] 
    },
    7: { 
        name: 'Pulmonology', 
        risk: 'High',
        keywords: [
            'asthma', 'breathing', 'wheezing', 'suffocation', 'lungs', 'coughing', 
            'shortness of breath', 'chest tightness', 'bronchitis', 'phlegm', 'mucus', 
            'respiratory', 'copd', 'inhaler', 'gasping', 'pneumonia', 'congestion', 
            'oxygen low', 'chronic cough', 'heavy breathing', 'sinus pressure', 'alveoli', 
            'pleurisy', 'hypoxia', 'shallow breaths'
        ] 
    }
};

    let predictedId = null;
    let maxMatches = 0;

    for (const [id, data] of Object.entries(dictionary)) {
        let matchCount = 0;
        data.keywords.forEach(kw => { if (text.includes(kw)) matchCount++; });
        if (matchCount > maxMatches) { maxMatches = matchCount; predictedId = id; }
    }

    if (predictedId) {
        const dept = dictionary[predictedId];
        panel.classList.remove('hidden');
        predictionText.innerHTML = `AI Suggested Mapping: <b>${dept.name}</b>`;
        badgeRisk.innerText = `Risk: ${dept.risk}`;
        
        // Dynamic styling class allocation based on triage threat matrix
        if (dept.risk === 'Critical') {
            badgeRisk.className = "px-2.5 py-1 bg-red-600 text-white rounded text-xs font-bold uppercase";
        } else if (dept.risk === 'High') {
            badgeRisk.className = "px-2.5 py-1 bg-orange-500 text-white rounded text-xs font-bold uppercase";
        } else {
            badgeRisk.className = "px-2.5 py-1 bg-slate-200 text-slate-800 rounded text-xs font-bold uppercase";
        }
        
        selectDept.value = predictedId;
    }
});
</script>

<?php include 'includes/footer.php'; ?>