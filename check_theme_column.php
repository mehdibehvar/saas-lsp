<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Core\Platform\Entities\Theme;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

// Check if column exists
$hasColumn = Schema::hasColumn('core_themes', 'is_active');
echo "Column 'is_active' exists: " . ($hasColumn ? 'YES' : 'NO') . "\n";

// Check column info
if ($hasColumn) {
    $columns = DB::select("SHOW COLUMNS FROM core_themes WHERE Field = 'is_active'");
    if ($columns) {
        echo "Column type: " . $columns[0]->Type . "\n";
        echo "Nullable: " . ($columns[0]->Null === 'YES' ? 'YES' : 'NO') . "\n";
    }
}

// Try a query
try {
    $theme = Theme::where('is_active', true)->first();
    echo "Query successful!\n";
    echo "Found theme: " . ($theme ? 'YES' : 'NO') . "\n";
} catch (\Exception $e) {
    echo "Query failed: " . $e->getMessage() . "\n";
}

exit;
