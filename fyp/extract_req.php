<?php
include 'db_connect.php';

function extractRequirements($abstract){
    $fr_keywords = ['manage', 'calculate', 'retrieve', 'store', 'update', 'delete', 'generate', 'allow', 'enable', 'input', 'output', 'result', 'user can', 'shall', 'must', 'perform', 'executes', 'read', 'write', 'validate', 'authenticate', 'create', 'display', 'send', 'receive', 'verify', 'provide', 'mark', 'monitor', 'admin can view', 'voice-based', 'interface', 'limitations', 'delivery', 'predicting', 'analyzing', 'android application', 'different levels', 'will measure', 'Perceived Stress Scale', 'notifies', 'synchronizes', 'designed to', 'apply algorithms'];

    $nfr_keywords = ['performance', 'reliability', 'scalability', 'security', 'privacy', 'compliance', 'regulation', 'speed', 'time', 'latency', 'throughput', 'accuracy',  'user-friendly', 'accessibility', 'responsiveness', 'maintainability', 'portability',  'compatibility', 'memory', 'storage', 'bandwidth', 'fast', 'optimize', 'secure', 'safety', 'encrypted', 'reliable', 'uptime', 'maintainable', 'scalable', 'modular', 'usable', 'intuitive', 'compatible', 'interoperable', 'portable', 'configurable', 'flexible', 'responsive', 'real-time', 'legal', 'regulatory', 'standard', 'robust', 'fault-tolerant', 'constraint' ,  'one click', 'flexibility', 'efficiency', 'effortless', 'highly functional', 'user experience'];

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

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $sql = "SELECT abstract FROM projects WHERE id=$id";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        list($functional, $nonfunctional) = extractRequirements($row['abstract']);

        // Start HTML output with enhanced design
        echo '<div class="requirements-section">';
        echo '<div class="req-header">';
        echo '<i class="fas fa-clipboard-list"></i>';
        echo '<h4>Project Requirements</h4>';
        echo '<span class="req-count">'.(count($functional)+count($nonfunctional)).' requirements found</span>';
        echo '</div>';
        
        echo '<div class="req-body">';
        
        // Functional Requirements Card
        echo '<div class="req-category functional">';
        echo '<div class="category-header">';
        echo '<div class="category-icon functional">';
        echo '<i class="fas fa-cogs"></i>';
        echo '</div>';
        echo '<h5>Functional Requirements</h5>';
        echo '<span class="req-count">'.count($functional).'</span>';
        echo '</div>';
        
        if(!empty($functional)){
            echo '<ul class="req-list">';
            foreach($functional as $index => $f){
                echo '<li class="req-item functional">';
                echo '<span class="req-text">'.htmlspecialchars($f).'</span>';
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<div class="no-requirements">';
            echo '<i class="fas fa-exclamation-circle"></i>';
            echo '<p>No functional requirements detected in the abstract.</p>';
            echo '</div>';
        }
        echo '</div>'; // End functional card
        
        // Non-Functional Requirements Card
        echo '<div class="req-category nonfunctional">';
        echo '<div class="category-header">';
        echo '<div class="category-icon nonfunctional">';
        echo '<i class="fas fa-chart-line"></i>';
        echo '</div>';
        echo '<h5>Non-Functional Requirements</h5>';
        echo '<span class="req-count">'.count($nonfunctional).'</span>';
        echo '</div>';
        
        if(!empty($nonfunctional)){
            echo '<ul class="req-list">';
            foreach($nonfunctional as $n){
                echo '<li class="req-item nonfunctional">';
                echo '<span class="req-text">'.htmlspecialchars($n).'</span>';
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<div class="no-requirements">';
            echo '<i class="fas fa-exclamation-circle"></i>';
            echo '<p>No non-functional requirements detected in the abstract.</p>';
            echo '</div>';
        }
        echo '</div>'; // End nonfunctional card
        
        echo '</div>'; // End req-body
        
        // Add a collapse button
        echo '<div style="padding: 1rem 1.5rem; text-align: right; border-top: 1px solid #e1e8f0;">';
        echo '<button class="collapse-btn" onclick="this.closest(\'.requirements-section\').style.display=\'none\'; this.closest(\'.project-card\').querySelector(\'.show-req-btn\').style.display=\'flex\';">';
        echo '<i class="fas fa-chevron-up"></i> Collapse';
        echo '</button>';
        echo '</div>';
        
        echo '</div>'; // End requirements-section
    }
}
?>