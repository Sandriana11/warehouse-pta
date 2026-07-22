<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ActivityPresenter;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    public function index(Request $request, ActivityPresenter $presenter)
    {
        $filters = $request->validate(['date_from'=>'nullable|date','date_to'=>'nullable|date|after_or_equal:date_from',
            'user_id'=>'nullable|integer|exists:users,id','module'=>'nullable|string|max:150','event'=>'nullable|string|max:60',
            'search'=>'nullable|string|max:150','per_page'=>'nullable|integer|in:10,25,50,100','sort'=>'nullable|in:newest,oldest']);
        $query = Activity::query()->with(['causer', 'subject'])
            ->when($filters['date_from'] ?? null, fn ($q,$date) => $q->whereDate('created_at','>=',$date))
            ->when($filters['date_to'] ?? null, fn ($q,$date) => $q->whereDate('created_at','<=',$date))
            ->when($filters['user_id'] ?? null, fn ($q,$id) => $q->where('causer_type',User::class)->where('causer_id',$id))
            ->when($filters['module'] ?? null, fn ($q,$module) => $q->where('subject_type',$module))
            ->when($filters['event'] ?? null, fn ($q,$event) => $q->where('event',$event))
            ->when($filters['search'] ?? null, function ($q,$search) {
                $q->where(fn ($q) => $q->where('description','like',"%{$search}%")->orWhere('event','like',"%{$search}%")
                    ->orWhere('log_name','like',"%{$search}%")->orWhere('properties','like',"%{$search}%")
                    ->orWhereHasMorph('causer',[User::class],fn ($users) => $users->where('name','like',"%{$search}%")));
            });
        ($filters['sort'] ?? 'newest') === 'oldest' ? $query->oldest() : $query->latest();
        $activities = $query->paginate($filters['per_page'] ?? 25)->withQueryString();
        $users = User::orderBy('name')->get(['id','name']);
        $modules = Activity::whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type');
        $events = Activity::whereNotNull('event')->distinct()->orderBy('event')->pluck('event');
        return view('audit_logs.index', compact('activities','users','modules','events','presenter'));
    }

    public function show(Activity $activity, ActivityPresenter $presenter)
    {
        $activity->load(['causer','subject']);
        return view('audit_logs.show', compact('activity','presenter'));
    }
}
