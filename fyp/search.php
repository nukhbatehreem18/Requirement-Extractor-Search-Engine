<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results - BUKC Project Search</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="result.css">
</head>
<body>
<nav class="navbar">
    <div class="container-fluid justify-content-center">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-graduation-cap"></i>
            Search Results
        </a>
    </div>
</nav>

<div class="results-container">
    <div class="search-info">
        <?php
        include 'db_connect.php';

        function extractRequirements($abstract){
            $fr_keywords = ['manage','calculate','retrieve','store','update','delete','generate','allow','enable','input','output','result','user can','shall','must','perform','executes','read','write','validate','authenticate','create','display','send','receive','verify','provide','mark','monitor','admin can view','voice-based','interface','limitations','delivery','predicting','analyzing','android application','different levels','will measure','Perceived Stress Scale','notifies','synchronizes','designed to','apply algorithms'];
            $nfr_keywords = ['performance','reliability','scalability','security','privacy','compliance','regulation','speed','time','latency','throughput','accuracy','user-friendly','accessibility','responsiveness','maintainability','portability','compatibility','memory','storage','bandwidth','fast','optimize','secure','safety','encrypted','reliable','uptime','maintainable','scalable','modular','usable','intuitive','compatible','interoperable','portable','configurable','flexible','responsive','real-time','legal','regulatory','standard','robust','fault-tolerant','constraint','one click','flexibility','efficiency','effortless','highly functional','user experience'];

            $sentences = preg_split('/(?<=[.?!])\s+/', $abstract);
            $functional = [];
            $nonfunctional = [];

            foreach($sentences as $sentence){
                foreach($fr_keywords as $kw){
                    if(preg_match('/\b'.preg_quote($kw, '/').'\b/i', $sentence)){
                        $functional[] = trim($sentence);
                        break;
                    }
                }
                foreach($nfr_keywords as $kw){
                    if(preg_match('/\b'.preg_quote($kw, '/').'\b/i', $sentence)){
                        $nonfunctional[] = trim($sentence);
                        break;
                    }
                }
            }

            return [$functional, $nonfunctional];
        }

        if(!isset($_GET['query']) || trim($_GET['query']) === "") {
            echo "<div class='no-results'>";
            echo "<i class='fas fa-exclamation-triangle'></i>";
            echo "<h3>No Search Query</h3>";
            echo "<p>Please enter a search term to find projects.</p>";
            echo "<a href='index.php' class='back-btn'>Back to Search</a>";
            echo "</div>";
        } else {
            $search = $_GET['query'];
            echo "<div class='search-query'>Searching for: <strong>'$search'</strong></div>";

            $sql = "SELECT * FROM projects WHERE title LIKE '%$search%' OR stu_name LIKE '%$search%' OR year LIKE '%$search%'";
            $result = $conn->query($sql);

            if($result->num_rows > 0){
                echo "<div class='results-count'>Found <strong>" . $result->num_rows . "</strong> matching projects</div>";
                echo "<div class='results-list'>";

                while($row = $result->fetch_assoc()){
                    echo "<div class='project-card'>";
                    echo "<div class='project-header'>";
                    echo "<h3 class='project-title'>" . $row['title'] . "</h3>";
                    echo "<div class='project-meta'>";
                    echo "<span class='student-name'><i class='fas fa-user'></i> " . $row['stu_name'] . "</span>";
                    echo "<span class='supervisor'><i class='fas fa-chalkboard-teacher'></i> " . $row['supervisor_name'] . "</span>";
                    echo "<span class='year'><i class='fas fa-calendar-alt'></i> " . $row['year'] . "</span>";
                    echo "</div></div>";

                    // Show abstract first
                    if(!empty($row['abstract'])){
                        echo "<div class='project-abstract'>";
                        echo "<h5><i class='fas fa-file-alt'></i> Abstract</h5>";
                        echo "<p>".$row['abstract']."</p>";
                        echo "</div>";

                        // FR/NFR hidden container
                        echo "<div id='req-".$row['id']."' class='requirements-section' style='display:none;'></div>";
                        // Enhanced button with icon
                        echo '<button class="show-req-btn" data-project-id="'.$row['id'].'">';
                        echo '<i class="fas fa-magic"></i>';
                        echo 'Show Requirements Analysis';
                        echo '</button>';
                    } else {
                        echo "<div class='no-abstract'>";
                        echo "<i class='fas fa-info-circle'></i>";
                        echo "<span>No abstract available.</span>";
                        echo "</div>";
                    }

                    echo "</div>"; // project-card
                }

                echo "</div>"; // results-list
            } else {
                echo "<div class='no-results'>";
                echo "<i class='fas fa-search'></i>";
                echo "<h3>No Results Found</h3>";
                echo "<p>We couldn't find any projects matching your search.</p>";
                echo "<a href='index.php' class='back-btn'>Try Another Search</a>";
                echo "</div>";
            }
        }

        if(isset($conn)) { $conn->close(); }
        ?>
    </div>
</div>

<footer>
    <p>&copy; 2023 BUKC Final Year Project Search Engine. All rights reserved.</p>
</footer>

<!-- JavaScript Files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Enhanced Requirements Button Handler
document.querySelectorAll('.show-req-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const projectId = this.dataset.projectId;
        const container = document.getElementById('req-' + projectId);
        const button = this;
        
        if(container.style.display === 'none') {
            // Add loading state
            container.innerHTML = '<div class="requirements-section loading"><div class="spinner"></div></div>';
            container.style.display = 'block';
            
            fetch('extract_req.php?id=' + projectId)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(data => {
                    setTimeout(() => {
                        container.innerHTML = data;
                        container.classList.add('show');
                        button.style.display = 'none';
                        
                        // Animate items sequentially
                        const reqItems = container.querySelectorAll('.req-item');
                        reqItems.forEach((item, index) => {
                            item.style.opacity = '0';
                            item.style.transform = 'translateX(-10px)';
                            
                            setTimeout(() => {
                                item.style.transition = 'all 0.3s ease ' + (index * 0.05) + 's';
                                item.style.opacity = '1';
                                item.style.transform = 'translateX(0)';
                            }, 10);
                        });
                    }, 300);
                })
                .catch(error => {
                    console.error('Error:', error);
                    container.innerHTML = `
                        <div class="requirements-section">
                            <div class="req-header">
                                <i class="fas fa-exclamation-triangle"></i>
                                <h4>Error Loading Requirements</h4>
                            </div>
                            <div class="req-body">
                                <div class="no-requirements">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <p>Failed to load requirements. Please try again.</p>
                                </div>
                            </div>
                        </div>
                    `;
                    container.classList.add('show');
                });
        }
    });
});

// Add collapse functionality
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('collapse-btn') || 
        e.target.closest('.collapse-btn')) {
        const collapseBtn = e.target.classList.contains('collapse-btn') ? 
            e.target : e.target.closest('.collapse-btn');
        const requirementsSection = collapseBtn.closest('.requirements-section');
        const projectCard = collapseBtn.closest('.project-card');
        
        if (requirementsSection && projectCard) {
            // Animate collapse
            requirementsSection.style.maxHeight = requirementsSection.scrollHeight + 'px';
            
            setTimeout(() => {
                requirementsSection.style.transition = 'max-height 0.5s ease';
                requirementsSection.style.maxHeight = '0';
                
                setTimeout(() => {
                    requirementsSection.style.display = 'none';
                    requirementsSection.classList.remove('show');
                    
                    // Show the original button again
                    const showBtn = projectCard.querySelector('.show-req-btn');
                    if (showBtn) {
                        showBtn.style.display = 'flex';
                    }
                }, 500);
            }, 10);
        }
    }
});

// Add animation for requirement items on page load (if any are already visible)
document.addEventListener('DOMContentLoaded', function() {
    const visibleReqItems = document.querySelectorAll('.requirements-section.show .req-item');
    visibleReqItems.forEach((item, index) => {
        item.style.animationDelay = (index * 0.05) + 's';
    });
});
</script>
</body>
</html>