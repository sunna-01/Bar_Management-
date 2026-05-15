<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('notifications.index', compact('notifications'));
    }
    
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())
            ->where('id', $id)
            ->first();
        
        if ($notification) {
            $notification->markAsRead();
        }
        
        return redirect()->back();
    }
    
    public function markAllAsRead()
    {
        auth()->user()->notifications()->unread()->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
    
    public function unreadCount()
    {
        $count = auth()->user()->notifications()->unread()->count();
        
        if (request()->ajax()) {
            return response()->json(['count' => $count]);
        }
        
        return $count;
    }

        public function destroy(Notification $notification)
    {
        // Vérifier que la notification appartient à l'utilisateur connecté
        if ($notification->user_id != auth()->id()) {
            abort(403);
        }
        
        $notification->delete();
        
        return redirect()->back()->with('success', 'Notification supprimée avec succès !');
    }

        public function destroyAll()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->back()->with('error', 'Vous devez être connecté.');
        }
        
        $user->notifications()->delete();
        
        return redirect()->back()->with('success', 'Toutes les notifications ont été supprimées avec succès !');
    }

        public function sync()
    {
        \Artisan::call('notifications:sync-stock');
        return redirect()->route('notifications.index')->with('success', 'Notifications synchronisées avec les stocks !');
    }
}