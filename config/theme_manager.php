<?php

function getCurrentTheme($pdo, $user_id) {
    if (isset($_SESSION['user_theme'])) {
        return $_SESSION['user_theme'];
    }
    
    try {
        $stmt = $pdo->prepare("SELECT theme FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $preferences = $stmt->fetch();
        
        if ($preferences && !empty($preferences['theme'])) {
            $_SESSION['user_theme'] = $preferences['theme'];
            return $preferences['theme'];
        }
    } catch(PDOException $e) {
    }
    
    return 'light';
}
?>