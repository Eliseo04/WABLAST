<?php
/**
 * One-off script to test Broadcast sendNext flow.
 * Run from project root: php scripts/test_broadcast.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Broadcast;
use App\Models\Contact;
use App\Models\BroadcastMessage;
use App\Models\Admin;

try {
    echo "Starting broadcast test...\n";

    if (Contact::count() == 0) {
        Contact::create(['name' => 'Alice Tester', 'phone_number' => '+621234567890']);
        Contact::create(['name' => 'Bob Tester', 'phone_number' => '+621234567891']);
        echo "Created sample contacts.\n";
    } else {
        echo "Contacts exist: " . Contact::count() . "\n";
    }

    $adminId = Admin::value('id');
    if (!$adminId) {
        $admin = Admin::create([
            'username' => 'auto_admin',
            'name' => 'Auto Admin',
            'email' => 'auto@example.test',
            'phone' => '+621000000000',
            'password' => bcrypt('password'),
        ]);
        $adminId = $admin->id;
        echo "Created admin id={$adminId}\n";
    } else {
        echo "Using existing admin id={$adminId}\n";
    }

    $b = Broadcast::create([
        'admin_id' => $adminId,
        'title' => 'Automated Test Broadcast ' . date('YmdHis'),
        'message' => 'Halo dari test script at ' . date('Y-m-d H:i:s'),
        'delay' => 30,
        'status' => 'sending',
    ]);

    echo "Created broadcast id={$b->id}\n";

    $contactIds = Contact::limit(2)->pluck('id')->toArray();
    foreach ($contactIds as $cid) {
        BroadcastMessage::create([
            'broadcast_id' => $b->id,
            'contact_id' => $cid,
            'status' => 'pending',
        ]);
    }

    echo "Created " . count($contactIds) . " pending messages.\n";

    $ctrl = $app->make(App\Http\Controllers\Main\BroadcastController::class);

    // call sendNext repeatedly until done
    for ($i = 0; $i < 10; $i++) {
        $res = $ctrl->sendNext($b->id);
        if ($res instanceof Illuminate\Http\JsonResponse) {
            $content = $res->getContent();
            echo "sendNext response: " . $content . "\n";
            $arr = json_decode($content, true);
            if (isset($arr['done']) && $arr['done']) {
                echo "Broadcast finished.\n";
                break;
            }
        } else {
            echo "Unexpected response type\n";
            break;
        }
    }

    echo "Test completed.\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
