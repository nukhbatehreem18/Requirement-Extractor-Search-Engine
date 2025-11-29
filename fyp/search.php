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
                $fr_keywords = ['manage', 'process', 'calculate', 'retrieve', 'store', 'update', 'delete', 'generate', 'allow', 'enable', 'provide', 'support', 'handle', 'input', 'output', 'response', 'result', 'user can', 'shall', 'must', 'perform', 'executes', 'read', 'write', 'validate', 'authenticate', 'create', 'display', 'send', 'receive', 'verify', ];
                $nfr_keywords = ['performance', 'reliability', 'scalability', 'availability', 'security', 'privacy', 'compliance', 'regulation', 'speed', 'time', 'latency', 'throughput', 'accuracy', 'interface', 'user-friendly', 'accessibility', 'responsiveness', 'maintainability', 'portability', 'interoperability', 'compatibility', 'memory', 'storage', 'bandwidth', 'fast', 'efficient', 'optimize', 'secure', 'safety', 'encrypted', 'reliable', 'uptime', 'maintainable', 'scalable', 'modular', 'usable', 'intuitive', 'compatible', 'interoperable', 'portable', 'configurable', 'flexible', 'responsive', 'real-time', 'legal', 'regulatory', 'standard', 'robust', 'fault-tolerant'    ];

                $sentences = preg_split('/(?<=[.?!])\s+/', $abstract);
                $functional = [];
                $nonfunctional = [];

                foreach($sentences as $sentence){
                    foreach($fr_keywords as $kw){
                        if(stripos($sentence, $kw) !== false){
                            $functional[] = trim($sentence);
                            break;
                        }
                    }
                    foreach($nfr_keywords as $kw){
                        if(stripos($sentence, $kw) !== false){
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