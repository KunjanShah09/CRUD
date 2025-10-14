<?php

namespace App\Http\Controllers;

use App\Models\StudentNotification;

class NotificationController extends Controller
{
   public function fetchNotifications() {
    $notifications = StudentNotification::latest()->get();
    return response()->json($notifications);
}

}
