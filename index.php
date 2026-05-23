<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$dept_query = "SELECT * FROM departments";
$depts = $conn->query($dept_query);
?>

<div class="bg-gradient-to-r from-blue-900 to-cyan-700 py-12 px-4 text-white">
    <div class="max-w-4xl mx-auto text-center mb-6">
        <h1 class="text-3xl font-bold mb-2">Book an Appointment</h1>
        <p class="text-xs text-cyan-200">Powered by automated AI Diagnostic Triage assistance</p>
    </div>

    <form action="book.php" method="POST" class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg text-gray-800 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Patient Name</label>
                <input type="text" name="name" placeholder="Full Name" required class="border p-2 rounded w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone Number</label>
                <input type="text" name="phone" placeholder="Contact Number" required class="border p-2 rounded w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Appointment Date</label>
                <input type="date" name="date" required class="border p-2 rounded w-full text-sm">
            </div>
        </div>

        <div>
            <div class="flex justify-between items-center mb-1">
                <label class="block text-xs font-bold text-gray-500 uppercase">Describe Your Symptoms (AI Smart Analysis)</label>
                <span id="ai-status" class="text-xs font-semibold text-gray-400 bg-gray-100 px-2 py-0.5 rounded">AI Idle</span>
            </div>
            <textarea id="symptom-input" name="symptoms" rows="2" placeholder="e.g., I have sharp chest pain spreading to my left arm, or child has a high fever with rashes..." class="border p-2 rounded w-full text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></textarea>
        </div>

        <div id="ai-analysis-panel" class="hidden bg-slate-50 border border-slate-200 p-3 rounded-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-2 transition-all">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">AI Triage Prediction</span>
                <p id="ai-prediction-text" class="text-sm font-semibold text-slate-800 mt-0.5">Detecting clinical markers...</p>
            </div>
            <div class="flex gap-2">
                <span id="ai-badge-dept" class="px-2.5 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold uppercase"></span>
                <span id="ai-badge-risk" class="px-2.5 py-1 bg-gray-100 text-gray-800 rounded text-xs font-bold uppercase"></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Assigned Department</label>
                <select id="department-select" name="department_id" required class="border p-2 rounded w-full text-sm bg-gray-50">
                    <option value="">Select Department</option>
                    <?php if($depts && $depts->num_rows > 0): while($row = $depts->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                    <?php endwhile; endif; ?>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold p-2.5 rounded transition w-full text-sm shadow">
                    Confirm Appointment Booking
                </button>
            </div>
        </div>
    </form>
</div>

<div class="max-w-7xl mx-auto my-12 px-4 text-center">
    <h2 class="text-2xl font-bold mb-8 text-blue-900">Why Choose City Centre?</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded shadow-sm border-t-4 border-blue-500">
            <h3 class="text-3xl font-bold text-blue-600">75+</h3>
            <p class="text-sm text-gray-500">Specialties</p>
        </div>
        <div class="bg-white p-6 rounded shadow-sm border-t-4 border-emerald-500">
            <h3 class="text-3xl font-bold text-emerald-600">400+</h3>
            <p class="text-sm text-gray-500">Hospitals</p>
        </div>
        <div class="bg-white p-6 rounded shadow-sm border-t-4 border-purple-500">
            <h3 class="text-3xl font-bold text-purple-600">10,000+</h3>
            <p class="text-sm text-gray-500">Pharmacies</p>
        </div>
        <div class="bg-white p-6 rounded shadow-sm border-t-4 border-cyan-500">
            <h3 class="text-3xl font-bold text-cyan-600">11,000+</h3>
            <p class="text-sm text-gray-500">Doctors</p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto my-16 px-4">
    <h2 class="text-2xl font-bold text-center mb-2 text-blue-900">Advised a Procedure or Surgery?</h2>
    <p class="text-center text-sm text-gray-500 mb-8">Be price assured for your treatment</p>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="space-y-2 bg-white p-4 rounded shadow">
            <?php
            if($depts && $depts->num_rows > 0) {
                $depts->data_seek(0); 
                $first_dept_row = $depts->fetch_assoc();
                $default_dept_id = $first_dept_row['id'];
                
                $depts->data_seek(0); 
                $active_dept = isset($_GET['dept']) ? intval($_GET['dept']) : $default_dept_id; 
                
                while($row = $depts->fetch_assoc()): 
                    $active_class = ($row['id'] == $active_dept) ? 'bg-cyan-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200';
                ?>
                    <a href="index.php?dept=<?php echo $row['id']; ?>" class="block p-3 rounded font-medium transition <?php echo $active_class; ?>">
                        <?php echo $row['name']; ?>
                    </a>
                <?php endwhile; 
            }
            ?>
        </div>

        <div class="md:col-span-3 bg-white p-8 rounded shadow flex flex-col md:flex-row gap-8 items-center">
            <?php
            if(isset($active_dept)) {
                $stmt = $conn->prepare("SELECT * FROM departments WHERE id = ?");
                $stmt->bind_param("i", $active_dept);
                $stmt->execute();
                $result = $stmt->get_result()->fetch_assoc();
                
                if($result):
                ?>
                    <div class="w-full md:w-2/5 bg-blue-50 border h-48 rounded flex items-center justify-center text-blue-700 font-semibold text-center p-4">
                        Clinical Presentation for <?php echo $result['name']; ?> Center
                    </div>
                    <div class="w-full md:w-3/5">
                        <h3 class="text-2xl font-bold text-blue-800 mb-3"><?php echo $result['name']; ?></h3>
                        <p class="text-gray-600 leading-relaxed text-sm"><?php echo $result['description']; ?></p>
                    </div>
                <?php endif; 
            }
            ?>
        </div>
    </div>
</div>

<script>
document.getElementById('symptom-input').addEventListener('input', function() {
    const text = this.value.toLowerCase();
    const statusLabel = document.getElementById('ai-status');
    const panel = document.getElementById('ai-analysis-panel');
    const predictionText = document.getElementById('ai-prediction-text');
    const badgeDept = document.getElementById('ai-badge-dept');
    const badgeRisk = document.getElementById('ai-badge-risk');
    const selectDept = document.getElementById('department-select');

    if (text.trim().length < 5) {
        statusLabel.innerText = "AI Idle";
        statusLabel.className = "text-xs font-semibold text-gray-400 bg-gray-100 px-2 py-0.5 rounded";
        panel.classList.add('hidden');
        return;
    }

    statusLabel.innerText = "Processing Text...";
    statusLabel.className = "text-xs font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded animate-pulse";

    // Ultimate Expanded Dataset Feature Mapping Sets (Comprehensive Medical Vocabulary)
    const dictionary = {
        1: { 
            name: 'Cardiology', 
            keywords: [
                'chest pain', 'heart', 'heartbeat', 'angina', 'palpitations', 'stroke', 'cardiac', 'left arm', 
                'shortness of breath', 'breathing difficulty', 'high blood pressure', 'bp', 'dizziness while walking',
                'chest tightness', 'heavy chest', 'clogged artery', 'cholesterol', 'heart attack', 'irregular pulse',
                'valve issue', 'hypertension', 'ecg abnormal', 'cardio', 'sweating and chest pain'
            ], 
            risk: 'Critical' 
        },
        2: { 
            name: 'Orthopedics', 
            keywords: [
                'bone', 'fracture', 'joint', 'knee', 'back pain', 'spine', 'muscle strain', 'ligament', 'ankle', 
                'shoulder pain', 'arthritis', 'neck pain', 'sprain', 'swelling in leg', 'slip disc', 'bone crack',
                'knee pain', 'hip pain', 'backache', 'disc prolapse', 'muscle tear', 'wrist pain', 'gout',
                'sciatica', 'heel pain', 'frozen shoulder', 'bone density', 'ligament tear', 'acl'
            ], 
            risk: 'Moderate' 
        },
        3: { 
            name: 'Neurology', 
            keywords: [
                'headache', 'migraine', 'seizure', 'paralysis', 'numbness', 'dizzy', 'brain', 'tremor', 'fainting', 
                'memory loss', 'slurred speech', 'fits', 'nerve pain', 'tingling', 'severe headache', 'body shaking',
                'loss of balance', 'vertigo', 'brain stroke', 'facial palsy', 'sciatica nerve', 'sharp nerve pain',
                'confusion', 'blackout', 'epilepsy', 'muscle weakness one side'
            ], 
            risk: 'High' 
        },
        4: { 
            name: 'General Medicine', 
            keywords: [
                'fever', 'cough', 'cold', 'stomach ache', 'vomiting', 'flu', 'weakness', 'infection', 'ear pain', 
                'earache', 'throat infection', 'head cold', 'loose motion', 'diarrhea', 'allergy', 'headache and fever', 
                'body pain', 'stomach pain', 'acidity', 'gastric', 'food poisoning', 'sore throat', 'tonsils',
                'body ache', 'fatigue', 'loose stool', 'indigestion', 'nausea', 'coughing with phlegm', 'runny nose',
                'urinary infection', 'burning urination', 'uti', 'skin rash', 'itching', 'diabetes checking', 'sugar'
            ], 
            risk: 'Low' 
        },
        5: { 
            name: 'Pediatrics', 
            keywords: [
                'child', 'baby', 'infant', 'pediatric', 'vaccination', 'crying', 'teething', 'child fever', 
                'newborn', 'toddler', 'kids cold', 'chickenpox', 'measles', 'baby rash', 'child cough',
                'pediatrician', 'kid stomach pain', 'infant vomiting', 'bedwetting', 'neonatal', 'vaccine schedule'
            ], 
            risk: 'Low' 
        }
    };

    let predictedId = null;
    let maxMatches = 0;

    // Run Unsupervised Feature Matching Loop
    for (const [id, data] of Object.entries(dictionary)) {
        let matchCount = 0;
        data.keywords.forEach(keyword => {
            if (text.includes(keyword)) {
                matchCount++;
            }
        });

        if (matchCount > maxMatches) {
            maxMatches = matchCount;
            predictedId = id;
        }
    }

    // Dynamic UI Component Updates
    if (predictedId) {
        const matchingDept = dictionary[predictedId];
        
        panel.classList.remove('hidden');
        statusLabel.innerText = "Analysis Complete";
        statusLabel.className = "text-xs font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded";

        predictionText.innerHTML = `Suggested clinical mapping path target: <span class="font-bold text-gray-900">${matchingDept.name}</span>`;
        badgeDept.innerText = matchingDept.name;
        badgeRisk.innerText = `Risk Level: ${matchingDept.risk}`;

        // Set contextual alert badge stylings
        if (matchingDept.risk === 'Critical') {
            badgeRisk.className = "px-2.5 py-1 bg-red-600 text-white rounded text-xs font-bold uppercase animate-bounce";
        } else if (matchingDept.risk === 'High') {
            badgeRisk.className = "px-2.5 py-1 bg-orange-500 text-white rounded text-xs font-bold uppercase";
        } else {
            badgeRisk.className = "px-2.5 py-1 bg-slate-200 text-slate-800 rounded text-xs font-bold uppercase";
        }

        // AUTO-SELECT option inside the dynamic form block elements
        selectDept.value = predictedId;
    } else {
        // Fallback triage when keywords do not map perfectly
        panel.classList.remove('hidden');
        predictionText.innerHTML = `Scanning unstructured data... Please select a channel manually.`;
        badgeDept.innerText = "Undetermined";
        badgeRisk.innerText = "Risk: Routine";
        badgeRisk.className = "px-2.5 py-1 bg-gray-200 text-gray-700 rounded text-xs font-bold uppercase";
    }
});
</script>

<?php include 'includes/footer.php'; ?>