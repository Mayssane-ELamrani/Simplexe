<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Simplexe app web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://png.pngtree.com/background/20211215/original/pngtree-mathematics-books-gray-simplicity-picture-image_1473550.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            color: #f8f9fa;
        }
        .step-card {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            padding: 25px;
            transition: all 0.3s ease;
            color: #212529;
        }
        .hidden { display: none; }
        .progress-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
        }
        .progress-step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #adb5bd;
            color: #212529;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            transition: all 0.3s;
        }
        .progress-step.active {
            background: #0d6b6b;
            color: white;
            transform: scale(1.1);
        }
        .progress-line {
            width: 80px;
            height: 4px;
            background: #adb5bd;
            transition: all 0.3s;
        }
        .progress-line.active { background: #0d6b6b; }
        .btn-success {
            background-color: #0d6b6b;
            border-color: #0d6b6b;
            color: #fff;
        }
        .btn-success:hover {
            background-color: #0b5252;
            border-color: #0b5252;
        }
        h1, h3, h5 { color: #0d6b6b; }
        label { font-weight: 500; }
        .objective-title { color: #fd7e14; font-weight: bold; }
        .constraints-title { color: #6c757d; font-weight: bold; }
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: rgba(13, 107, 107, 0.7);
            color: #fff;
            border-radius: 10px;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h1 class="text-center mb-4 fw-bold">🧮 Méthode du Simplexe</h1>

    <div class="progress-container mb-5">
        <div class="progress-step active" id="step1-ind">1</div>
        <div class="progress-line" id="line1"></div>
        <div class="progress-step" id="step2-ind">2</div>
        <div class="progress-line" id="line2"></div>
        <div class="progress-step" id="step3-ind">3</div>
    </div>

    <!-- Étape 1 -->
    <div class="step-card" id="step1">
        <h3 class="mb-3">Étape 1 : Définir les paramètres</h3>
        <form id="step1-form">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Nombre de variables :</label>
                    <input type="number" id="variables" class="form-control" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre de contraintes :</label>
                    <input type="number" id="contraintes" class="form-control" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type d'optimisation :</label>
                    <select id="optimization-type" class="form-select">
                        <option value="max" selected>Maximisation</option>
                        <option value="min">Minimisation</option>
                    </select>
                </div>
            </div>
            <div class="text-end">
                <button type="button" class="btn btn-success" onclick="nextStep()">Suivant →</button>
            </div>
        </form>
    </div>

    <!-- Étape 2 -->
    <div id="step2" class="step-card hidden">
        <h3 class="mb-3">Étape 2 : Entrer les coefficients</h3>
        <form id="simplex-form" method="POST" action="{{ route('solve.simplex') }}">
            @csrf
            <input type="hidden" name="optimization-type" id="hidden-optimization-type">
            <div id="form-coefficients"></div>
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary" onclick="prevStep()">← Retour</button>
                <button type="button" class="btn btn-success" onclick="showSummary()">Continuer →</button>
            </div>
        </form>
    </div>

    <!-- Étape 3 -->
    <div id="step3" class="step-card hidden">
        <h3 class="mb-3">Étape 3 : Vérification avant calcul</h3>
        <div id="summary" class="mb-4"></div>
        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" onclick="backToEdit()">← Modifier</button>
            <button type="submit" form="simplex-form" class="btn btn-success">💡 Lancer le calcul</button>
        </div>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    Créé par le groupe : Missan El Amrani -- Aya Bihi -- Hiba Chafir -- Aya Er-Rouidi
</div>

<script>
function updateProgress(step) {
    document.querySelectorAll('.progress-step').forEach((s, i) => s.classList.toggle('active', i < step));
    document.querySelectorAll('.progress-line').forEach((l, i) => l.classList.toggle('active', i < step - 1));
}

function nextStep() {
    const n = parseInt(document.getElementById('variables').value);
    const m = parseInt(document.getElementById('contraintes').value);
    if (!n || !m || n < 1 || m < 1) { alert("Veuillez entrer des valeurs valides."); return; }
    generateForm(n, m);
    document.getElementById('step1').classList.add('hidden');
    document.getElementById('step2').classList.remove('hidden');
    updateProgress(2);
}

function prevStep() {
    document.getElementById('step2').classList.add('hidden');
    document.getElementById('step1').classList.remove('hidden');
    updateProgress(1);
}
function backToEdit() {
    document.getElementById('step3').classList.add('hidden');
    document.getElementById('step2').classList.remove('hidden');
    updateProgress(2);
}

function generateForm(n, m) {
    const container = document.getElementById('form-coefficients');
    container.innerHTML = '';
    container.innerHTML += `<h5 class="objective-title mt-3">Fonction objectif Z = Σ (cᵢxᵢ)</h5>`;
    let objHtml = '<div class="row">';
    for (let j = 0; j < n; j++) {
        objHtml += `<div class="col-md-3 mb-3">
                        <label>c<sub>${j+1}</sub> :</label>
                        <input type="number" step="any" name="c[${j}]" class="form-control text-center" required>
                    </div>`;
    }
    objHtml += '</div>';
    container.innerHTML += objHtml;

    container.innerHTML += `<h5 class="constraints-title mt-4">Contraintes (Ax ≤ b)</h5>`;
    for (let i = 0; i < m; i++) {
        let rowHtml = `<div class="mb-3 border p-3 rounded"><strong>Contrainte ${i+1}</strong><div class="row">`;
        for (let j = 0; j < n; j++) {
            rowHtml += `<div class="col-md-2 mb-2">
                            <label>a<sub>${i+1},${j+1}</sub> :</label>
                            <input type="number" step="any" name="A[${i}][${j}]" class="form-control text-center" required>
                        </div>`;
        }
        rowHtml += `<div class="col-md-2 mb-2">
                        <label>b<sub>${i+1}</sub> :</label>
                        <input type="number" step="any" name="b[${i}]" class="form-control text-center" required>
                    </div></div></div>`;
        container.innerHTML += rowHtml;
    }
}

function showSummary() {
    const optimizationType = document.getElementById('optimization-type').value;
    document.getElementById('hidden-optimization-type').value = optimizationType;

    const form = document.getElementById('simplex-form');
    const data = new FormData(form);
    const summaryDiv = document.getElementById('summary');

    let c=[], A=[], b=[];
    for (let [key,value] of data.entries()) {
        if(key.startsWith('c[')) c.push(value);
        if(key.startsWith('b[')) b.push(value);
        if(key.startsWith('A[')) {
            const match = key.match(/A\[(\d+)\]\[(\d+)\]/);
            if(match) { let i=parseInt(match[1]), j=parseInt(match[2]); A[i]=A[i]||[]; A[i][j]=value; }
        }
    }

    let objHtml = c.map((v,i)=>`${optimizationType==='min'?'-':''}${v}x${i+1}`).join(' + ');
    let html = `<h6>Fonction objectif (${optimizationType==='max'?'Maximisation':'Minimisation'}) :</h6>
                <p>Z = ${objHtml}</p>`;

    let constraintSign = optimizationType==='max'? '≤' : '≥';
    html += `<h6>Contraintes :</h6><ul>`;
    for(let i=0;i<A.length;i++){
        html += `<li>${A[i].map((v,j)=>`${v}x${j+1}`).join(' + ')} ${constraintSign} ${b[i]}</li>`;
    }
    html += `</ul>`;

    summaryDiv.innerHTML = html;
    document.getElementById('step2').classList.add('hidden');
    document.getElementById('step3').classList.remove('hidden');
    updateProgress(3);
}
</script>
</body>
</html>
