<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results - BUKC Project Search</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="result.css">
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid justify-content-center">
            <a class="navbar-brand" href="index.html">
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
                $fr_keywords = ['manage', 'calculate', 'retrieve', 'store', 'update', 'delete', 'generate', 'allow', 'enable', 'input', 'output', 'result', 'user can',  'must',  'executes', 'read', 'write', 'validate', 'authenticate', 'display', 'send', 'receive', 'verify', 'provide', 'mark', 'monitor', 'admin can view', 'voice-based', 'interface', 'limitations', 'delivery', 'analyzing', 'android application', 'different levels', 'will measure', 'Perceived Stress Scale', 'notifies', 'synchronizes', 'designed to', 'apply algorithms', 'post on this web', 'distinguish it from other', ' encryption techniques', 'system that enables', 'tracks mobile phones', 'real-time monitoring', 'algorithmically', 'enables the users', 'Providing the user with the facility', 'confimations messages', 'can create the QR code', 'extract black pixels', 'stored with a unique code', 'analyze results', 'develop a VR system using', 'RFID technology is used', 'contains an ultrasonic sensor ', 'helps users create', 'collaborative filtering', 'a web based project'];

                 $nfr_keywords = ['performance', 'reliability', 'scalability', 'privacy', 'compliance', 'regulation', 'speed', 'time', 'latency', 'throughput', 'accuracy', 'user-friendly', 'accessibility', 'responsiveness', 'maintainability', 'portability', 'compatibility', 'memory', 'bandwidth', 'fast', 'optimize', 'safety', 'encrypted', 'reliable', 'uptime', 'maintainable', 'scalable', 'modular', 'usable', 'intuitive', 'compatible', 'interoperable', 'portable', 'configurable', 'flexible', 'responsive', 'real-time', 'legal', 'regulatory', 'standard', 'robust', 'fault-tolerant', 'constraint' , 'one click', 'flexibility', 'efficiency', 'effortless', 'highly functional', 'user experience', 'interactive interface', 'protect passwords', 'increasing overall productivity',];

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
            ?>

            <?php
            if(!isset($_GET['query']) || trim($_GET['query']) === "")  {
                echo "<div class='no-results'>";
                echo "<i class='fas fa-exclamation-triangle'></i>";
                echo "<h3>No Search Query</h3>";
                echo "<p>Please enter a search term to find projects.</p>";
                echo "<a href='index.php' class='back-btn'>Back to Search</a>";
                echo "</div>";
            }else {
                $search = $_GET['query'];

            $search_regex = '[[:<:]]' . preg_replace('/([^\w])/', '\\\\$1', $search) . '[[:>:]]';

            $sql = "SELECT * FROM projects 
             WHERE title REGEXP '$search_regex'
             OR stu_name REGEXP '$search_regex'
             OR year REGEXP '$search_regex'";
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
                        echo "</div>";
                        echo "</div>";
                        
                        if(!empty($row['abstract'])){
                            list($functional, $nonfunctional) = extractRequirements($row['abstract']);

                            if(!empty($functional)){
                                echo "<div class='requirements-section'>";
                                echo "<h4><i class='fas fa-cogs'></i> Functional Requirements</h4>";
                                echo "<ul class='requirements-list functional'>";
                                foreach($functional as $f){
                                    echo "<li>" . $f . "</li>";
                                }
                                echo "</ul>";
                                echo "</div>";
                            }

                            if(!empty($nonfunctional)){
                                echo "<div class='requirements-section'>";
                                echo "<h4><i class='fas fa-chart-line'></i> Non-Functional Requirements</h4>";
                                echo "<ul class='requirements-list nonfunctional'>";
                                foreach($nonfunctional as $n){
                                    echo "<li>" . $n . "</li>";
                                }
                                echo "</ul>";
                                echo "</div>";
                            }
                        } else {
                            echo "<div class='no-abstract'>";
                            echo "<i class='fas fa-info-circle'></i>";
                            echo "<span>No abstract available for functional or non functional extraction.</span>";
                            echo "</div>";
                        }
                        
                        echo "</div>";
                    }
                    
                    echo "</div>";
                } 
                else {
                    echo "<div class='no-results'>";
                    echo "<i class='fas fa-search'></i>";
                    echo "<h3>No Results Found</h3>";
                    echo "<p>We couldn't find any projects matching your search.</p>";
                    echo "<a href='index.php' class='back-btn'>Try Another Search</a>";
                    echo "</div>";
                }
             
                
            }

            if(isset($conn)) {
                $conn->close();
            }
            ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2023 BUKC Final Year Project Search Engine. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-1CmE+AtpL4dpx8pFR3HX6p9qJp0H8LZl5F+UAd33VnKGcZQJ8qKzVJqZJwJwJkZ4" crossorigin="anonymous"></script>
</body>
</html>