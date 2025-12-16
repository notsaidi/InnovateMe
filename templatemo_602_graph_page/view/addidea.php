<?php include 'header.php'; ?>

<section class="reports-section" id="add-idea">
    <div class="dashboard-container">
        <h2 class="section-title">Add Your Idea</h2>

        <!-- Add Idea Form -->
        <h2 class="section-title1">Idea's Form</h2>
        <form id="ideaForm" method="POST" action="processIdea.php" enctype="multipart/form-data" class="idea-form">
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title">
            </div>
            <span class = "condition de saisie" id = "t"></span>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description"></textarea>
            </div>
             <span class = "condition de saisie"  id = "d"></span>
            

            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category">
                    <option value="">Select Category</option>
                    <option value="Tech">Tech</option>
                    <option value="Business">Business</option>
                    <option value="Design">Design</option>
                    <option value="Other">Other</option>
                </select>
                <span class = "condition de saisie"  id = "c"></span>
                <input type="text" id="otherCategory" name="otherCategory" placeholder="Enter your category" style="display:none; margin-top:10px;">
            </div>
             <span class = "condition de saisie"  id = "oc"></span>
             <h2 class="section-title1">Physical File</h2>
             <div class="form-group" id="fileContainer">
                <label for="nomfichier">nomfichier:</label>
                <input type="text" id="nomfichier" name="nomfichier">
             <span class = "condition de saisie"  id = "n"></span>
                <label for="cheminAcces">cheminAcces:</label>
                <input type="file" id="cheminAcces" name="cheminAcces[]">
                <button type="button" id="addFileBtn">Add another file</button>
  
            </div>
            <span class = "condition de saisie"  id = "ch"></span>
            <!-- Hidden input to store all file names -->
              <input type="hidden" id="allFiles" name="cheminAcces[]">
            <button type="submit" class="cta-button" style="background: #107acc;">Add Idea</button>
        </form>
        
        <!-- Home Button -->
        <button type="button" class="cta-button" style="background: #107acc; margin-top: 20px;"  onclick="goHome()">aboard</button>
    </div>
    <input type="text" id="searchInput" placeholder="Search by title...">

<table id="ideasTable">
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Category</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Build a Chat App</td>
            <td>A chat application for friends</td>
            <td>Tech</td>
        </tr>
        <tr>
            <td>Start a Blog</td>
            <td>Personal blog about cooking</td>
            <td>Business</td>
        </tr>
        <tr>
            <td>Design a Logo</td>
            <td>Logo for a local startup</td>
            <td>Design</td>
        </tr>
    </tbody>
</table>

</section>
<!-- ===== Custom Button Styles ===== -->
<style>
/* Always-visible glow for buttons */
.cta-button {
    box-shadow: 0 0 8px rgba(8, 187, 247, 0.8); /* dark blue glow */
    transition: all 0.2s ease; /* optional smooth effect */
}

.cta-button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px rgba(8, 187, 247, 0.8); /* stronger glow on hover */
}
/* ===== Category Select ===== */
#category {
    background: #107acc;           /* light background */
    color: #edf0f1ff;                /* text color */
    padding: 12px 12px;             /* inner spacing */
    border-radius: 25px;           /* rounded corners */
    border: 1px solid #80c8f0;    /* border color */
    box-shadow: 0 0 8px rgba(8, 187, 247, 0.8); /* subtle glow */
    font-size: 1.2rem;
    transition: all 0.2s ease;
    appearance: none; /* remove default arrow in some browsers */
}

#category:hover {
    box-shadow: 0 0 12px rgba(12, 113, 146, 0.8);
  

}

#category:focus {
    outline: none;
    box-shadow: 0 0 12px rgba(12, 135, 206, 0.8);
}
#cheminAcces::file-selector-button {
    background: #0073e6;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
}

#cheminAcces::file-selector-button:hover {
    background: #005bb5;
}

</style>
</style>

<script>
let valid = true;
// Show/hide "Other" input
const categorySelect = document.getElementById('category');
const otherInput = document.getElementById('otherCategory');

categorySelect.addEventListener('change', function() {
    if (this.value === 'Other') {
        otherInput.style.display = 'block';
    } else {
        otherInput.style.display = 'none';
        otherInput.value = '';
    }
});

// Beginner-friendly JS validation
document.getElementById('ideaForm').addEventListener('submit', function(e) {
    let errors = [];
    // Reset valid flag on each submit
    let valid = true;

    // Clear previous error messages
    const errorSpans = ['t','d','c','oc','n','ch'];
    errorSpans.forEach(id => document.getElementById(id).innerHTML = '');


    const title = document.getElementById('title').value.trim();
    const description = document.getElementById('description').value.trim();
    const category = document.getElementById('category').value;
    const otherCategoryValue = document.getElementById('otherCategory').value.trim();
    const nomfichier = document.getElementById('nomfichier').value.trim();
    const cheminAcces = document.getElementById('cheminAcces').value.trim();
// File validations (loop all dynamically added files)
const fileContainer = document.getElementById('fileContainer'); // ADD THIS

const fileInputs = fileContainer.querySelectorAll('input[type="file"]');
let hasFile = false;

fileInputs.forEach(input => {
    if(input.files.length > 0){
        hasFile = true;
        for(let i = 0; i < input.files.length; i++){
            const file = input.files[i];
            const ext = file.name.split('.').pop().toLowerCase();
            if(ext !== 'pdf' && ext !== 'docx'){
                valid = false;
                document.getElementById('ch').innerHTML = 'Only PDF or DOCX files are allowed.';
            }
        }
    }
});

if(!hasFile){
    valid = false;
    document.getElementById('ch').innerHTML = 'Please select at least one file.';
}

    if (title === ''){
        valid = false;
        document.getElementById('t').innerHTML = 'Title is required.' ;
       
    }
    if (description === ''){
        valid = false;
        document.getElementById('d').innerHTML = 'description is required.' ;
    }
    if (category === '') {
        valid = false;
        document.getElementById('c').innerHTML = 'Please select a category.' ;

    }
    else if (category === 'Other' && otherCategoryValue === ''){
                valid = false;
        document.getElementById('oc').innerHTML = 'Please enter your custom category.' ;
    }
    if (nomfichier === '') {
                valid = false;

        document.getElementById('n').innerHTML = 'nomfichier is required.' ;
    }
    if (cheminAcces === '') {
                valid = false;

        document.getElementById('ch').innerHTML = 'cheminAcces is required.' ;
    }

    if (!valid) {
        e.preventDefault(); // prevent form submission
        
    }
});

// Home button redirect
function goHome() {
    window.location.href = 'index.php'; // adjust if your homepage filename is different
}
function goHomeb() {
    window.location.href = 'indexback.php'; // adjust if your homepage filename is different
}
</script>
<script>
const addFileBtn = document.getElementById('addFileBtn');
const fileContainer = document.getElementById('fileContainer');

addFileBtn.addEventListener('click', () => {
    const newInput = document.createElement('input');
    newInput.type = 'file';
    newInput.name = 'cheminAcces[]'; // important: same name with []
    fileContainer.appendChild(document.createElement('br')); // optional: line break
    fileContainer.appendChild(newInput);
});

</script>
<?php include 'footer.php'; ?>
