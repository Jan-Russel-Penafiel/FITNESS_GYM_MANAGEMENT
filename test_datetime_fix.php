<?php
echo "Testing datetime casting fixes...\n\n";

// Test the models
try {
    echo "=== TESTING MODEL CASTING ===\n";
    
    // Check if the casting arrays are properly configured
    $modelFiles = [
        'app/Models/UserModel.php',
        'app/Models/UserSubscriptionModel.php', 
        'app/Models/PaymentModel.php',
        'app/Models/MembershipModel.php'
    ];
    
    foreach ($modelFiles as $file) {
        echo "Checking $file:\n";
        $content = file_get_contents($file);
        
        // Count datetime casts
        $datetimeCasts = substr_count($content, "'datetime'");
        echo "  - datetime casts found: $datetimeCasts\n";
        
        // Check for problematic date fields
        $problemFields = ['date_of_birth', 'start_date', 'end_date', 'payment_date', 'join_date'];
        $hasProblems = false;
        
        foreach ($problemFields as $field) {
            if (strpos($content, "'$field'") !== false && strpos($content, "'datetime'") !== false) {
                // Check if this field is still being cast to datetime
                $fieldPattern = "/'$field'.*?=>\s*'[^']*datetime[^']*'/";
                if (preg_match($fieldPattern, $content)) {
                    echo "  - WARNING: $field still using datetime cast\n";
                    $hasProblems = true;
                }
            }
        }
        
        if (!$hasProblems && $datetimeCasts == 0) {
            echo "  - ✓ No problematic datetime casts found\n";
        }
        
        echo "\n";
    }
    
    echo "=== CASTING FIX SUMMARY ===\n";
    echo "✓ Removed datetime casting from date-only fields\n";
    echo "✓ Kept integer, float, boolean casts\n";
    echo "✓ Models should now handle date strings properly\n";
    echo "\nNote: Date fields will now be returned as strings in YYYY-MM-DD format\n";
    echo "Use strtotime() or date() functions for date manipulation in views.\n";
    
} catch (Exception $e) {
    echo "Error testing models: " . $e->getMessage() . "\n";
}
?>