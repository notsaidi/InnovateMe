    <?php include 'header.php'; ?>
     <?php include '../controller/IdeaC.php';?>



    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Welcome to InnovateMe Page</h1>
                <h3>See your latest ideas and posts here</h3>
                
            </div>
        </div>
        <div class="hero-bg"></div>
<div class="geometric-shapes">
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="shape shape3"></div>
    <div class="shape shape4"></div>
    <div class="shape shape5"></div>
    <div class="shape shape6"></div>
</div>
    </section>
    <!-- Dashboard Section -->
    <section class="dashboard-section" id="dashboard">
        <div style="margin-bottom: 20px;">
            <div style="margin-left: 50%; "class="stat-icon" id = "dali">💡</div>
        <a href="addidea.php" class="cta-button" style="background: #004d99; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;margin-left: 47.5%;">
            ➕ Add New Idea
        </a>
    </div>
    

    <style>
/* Mobile Menu */
.hamburger {
	display:flex;
	flex-direction: column;
	cursor: pointer;
	gap: 6px;
	z-index: 1001;
}

.hamburger span {
	width: 25px;
	height: 3px;
	background: #ffffffff;
	border-radius: 2px;
	transition: all 0.5s ease;
}

.hamburger.active span:nth-child(1) {
	transform: rotate(45deg) translate(10px, 10px);
}

.hamburger.active span:nth-child(2) {
	opacity: 0;
}

.hamburger.active span:nth-child(3) {
	transform: rotate(-45deg) translate(8px, -8px);
}
/* Floating animation */
@keyframes float {
     0%   { transform: translate(0, 0); }
    50%  { transform: translate(0px, -30px); }
     100%   { transform: translate(0, 0); }
    
}

#dali {
    display: inline-block;
    animation: float 3s ease-in-out infinite;
    width: 80px;
	height: 80px;
    align-items: center;
	justify-content: center;
	font-size: 60px;
}

.cta-button:hover {
    transform: translateY(-10px);
}

</style>
    </section>

    <!-- Analytics Section -->
    <section class="analytics-section" id="analytics">
        <!-- ...analytics content... -->
    </section>

    <!-- Reports Section -->
    <section class="reports-section" id="reports">
        <!-- ...reports content... -->
    </section>

    <!-- Ideas/Posts Section -->
    <section class="reports-section" id="post">
        <style>
            /* Light blue button style for Update & Delete */
            .blue-btn {
                background-color: #4da6ff; /* light blue */
                color: white;
                padding: 17px 24px; /* bigger buttons */
                border: none;
                border-radius: 30px;
                text-decoration: none;
                cursor: pointer;
                font-size: 16px; /* larger text */
                font-weight: 500;
                transition: background 0.3s, transform 0.2s;
            }

            .blue-btn:hover {
                background-color: #80c1ff;
                transform: translateY(-2px);
            }

            /* Card description */
            .stat-description {
               max-height: 80px;          /* default collapsed height */
    overflow: hidden;          /* hide text beyond 80px */
    color: white;
    font-size: 16px;
    transition: max-height 0.3s ease;

    /* fix overflow without breaking the toggle */
    white-space: normal;
    overflow-wrap: break-word;
            }

            /* View More text style (unchanged, simple text) */
            .view-more-btn {
                margin-top: 5px;
                font-size: 12px;
                background: none;
                border: none;
                color: #00aaff;
                cursor: pointer;
                padding: 0;
            }
        </style>

        <div class="dashboard-container">
            <h2 class="section-title">Ideas Draft</h2>
            <div style="text-align:center; margin-bottom: 20px;">
    <input type="text" id="searchInput" placeholder="Search ideas by title..." 
           style="padding: 10px 15px; width: 50%; border-radius: 10px; border: 1px solid #ccc;">
</div>

            <div class="stats-grid">
                <?php
                include_once '../controller/IdeaC.php';
                $ideaC = new IdeaC();
                $list = $ideaC->listIdea(); // fetch all ideas

                foreach ($list as $p) {
                ?>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon">💡</div>
                            <div>
                                <button class="upvote-btn" data-id="<?= $p['id'] ?>">
                                    👍 <span class="vote-count"><?= $p['votes'] ?></span>
                                       </button>

                                <!-- Title -->
                                <div class="stat-title"><?= htmlspecialchars($p['title']) ?></div>
                                
                                <!-- Category -->
                                <div class="stat-category"><?= htmlspecialchars($p['category']) ?></div>
                                
                                <!-- Description -->
                                <div class="stat-description">
                                    <?= htmlspecialchars($p['description']) ?>
                                </div>
                                
                                <!-- Date -->
                                <div class="stat-date"><?= htmlspecialchars($p['created_at']) ?></div>

                                <!-- View More button (simple text) -->
                                <button class="view-more-btn">View More</button>
                            </div>
                        </div>

                        <!-- Update & Delete buttons -->
                        <div style="margin-top: 15px;">
                            <a href="updateIdea.php?id=<?= $p['id'] ?>" class="blue-btn">Update</a>
                            <a href="deleteIdea.php?id=<?= $p['id'] ?>" class="blue-btn">Delete</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <script>
        // View More toggle
        document.querySelectorAll('.view-more-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const statCard = btn.closest('.stat-card');
        const desc = statCard.querySelector('.stat-description');

        // If expanded
        if (desc.classList.contains('expanded')) {
            desc.classList.remove('expanded');
            desc.style.maxHeight = '80px';
            btn.textContent = 'View More';

        } else {
            // Expand text
            desc.classList.add('expanded');
            desc.style.maxHeight = 'none';
            btn.textContent = 'View Less';
        }
    });
});

        </script>
    </section>








    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="contact-grid" style="justify-content: center;">
            <div class="contact-info">
                <h3>Creators</h3>
                <div class="contact-item">
                    <div class="contact-details">
                        <p>Anas Saidi, Eya Dhkil, Mohamed Ali Aniba ,khadija Chrif</p>
                    </div>
                </div>

                <h3>Get in Touch</h3>
                <div class="contact-item">
                    <div class="contact-details">
                        <h4>Email</h4>
                        <p>InnovateMe@gmail.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-details">
                        <h4>Phone</h4>
                        <p>+212 636 490</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
     
<script>
const searchInput = document.getElementById('searchInput');
const statCards = document.querySelectorAll('.stat-card');

searchInput.addEventListener('keyup', function() {
    const filter = searchInput.value.toLowerCase();

    statCards.forEach(card => {
        const title = card.querySelector('.stat-title').textContent.toLowerCase();
        if(title.includes(filter)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('upvote-btn')) {
        const btn = e.target;
        const ideaId = btn.dataset.id;
        const voteCount = btn.nextElementSibling; // the span next to the button

        fetch('upvote.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(ideaId)
        })
        .then(res => res.json())
        .then(data => {
            if(data.success && voteCount) {
                voteCount.textContent = data.votes; // updates instantly
            }
        })
        .catch(err => console.error(err));
    }
});

</script>

    <?php include 'footer.php'; ?>
