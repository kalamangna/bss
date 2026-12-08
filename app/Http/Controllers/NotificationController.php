<?php
namespace App\Http\Controllers;
use App\Models\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $visibleNotifications = fn (Builder $query) => $query
            ->where(fn (Builder $query) => $query->whereNull('user_id')->orWhere('user_id', auth()->id()));

        return view('notifications.index', [
            'notifications' => $visibleNotifications(SystemNotification::query())->latest()->paginate(20),
            'unreadCount' => $visibleNotifications(SystemNotification::query())->whereNull('read_at')->count(),
        ]);
    }

    public function read(SystemNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === null || $notification->user_id === auth()->id(), 403);
        $notification->update(['read_at' => now()]);

        return to_route('notifications.index');
    }
}