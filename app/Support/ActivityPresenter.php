<?php
namespace App\Support;

use App\Models\{Asset, Bin, Brand, Category, Department, Location, Rack, User, Vendor, Warehouse};
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Str;

class ActivityPresenter
{
    public function module(Activity $activity): string
    {
        return match (class_basename((string) $activity->subject_type)) {
            'Asset' => 'Items', 'StockMovement' => 'Stock Movement', 'Borrowing' => 'Borrowing',
            'StockOpname' => 'Stock Opname', 'StockTransfer' => 'Stock Transfer',
            'User' => 'User Management', 'Ticket' => 'Tickets',
            default => Str::headline(class_basename((string) $activity->subject_type) ?: ($activity->log_name ?: 'System')),
        };
    }

    public function record(Activity $activity): string
    {
        $subject = $activity->subject;
        if ($subject instanceof Asset) return trim("{$subject->asset_code} — {$subject->asset_name}");
        foreach (['transfer_number', 'movement_number', 'borrowing_code', 'asset_code', 'name', 'title'] as $field) {
            if ($subject && filled($subject->{$field} ?? null)) return (string) $subject->{$field};
        }
        return $subject ? class_basename($subject).' #'.$subject->getKey() : 'Deleted Record'.($activity->subject_id ? ' #'.$activity->subject_id : '');
    }

    public function event(Activity $activity): string
    {
        return strtolower((string) ($activity->event ?: Str::before($activity->description, ' ') ?: 'activity'));
    }

    public function badge(Activity $activity): string
    {
        return match ($this->event($activity)) {
            'created', 'approved' => 'success', 'updated' => 'primary', 'deleted', 'rejected' => 'danger',
            'uploaded' => 'info', 'printed' => 'warning', default => 'secondary',
        };
    }

    public function changes(Activity $activity): array
    {
        $properties = $activity->properties?->toArray() ?? [];
        $before = $properties['old'] ?? [];
        $after = $properties['attributes'] ?? [];
        $keys = array_values(array_unique(array_merge(array_keys($before), array_keys($after))));
        return array_map(fn ($field) => [
            'field' => $field, 'label' => Str::headline(Str::replaceEnd('_id', '', $field)),
            'before' => $this->format($field, $before[$field] ?? null),
            'after' => $this->format($field, $after[$field] ?? null),
        ], $keys);
    }

    public function summary(Activity $activity): string
    {
        $changes = $this->changes($activity);
        if (!$changes) return Str::headline($activity->description ?: $this->event($activity));
        if (count($changes) > 2) return count($changes).' fields changed';
        return collect($changes)->map(fn ($change) => "{$change['label']} changed from {$change['before']} to {$change['after']}")->join('; ');
    }

    private function format(string $field, mixed $value): string
    {
        if ($value === null || $value === '') return '-';
        if (is_bool($value)) return $value ? 'Yes' : 'No';
        if (is_array($value) || is_object($value)) return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $models = ['category_id'=>Category::class,'brand_id'=>Brand::class,'location_id'=>Location::class,
            'warehouse_id'=>Warehouse::class,'rack_id'=>Rack::class,'bin_id'=>Bin::class,'department_id'=>Department::class,
            'supplier_id'=>Vendor::class,'assigned_user_id'=>User::class,'user_id'=>User::class];
        if (isset($models[$field]) && is_numeric($value)) {
            $model = $models[$field]::find($value);
            return (string) ($model?->name ?? $model?->warehouse_name ?? $model?->rack_name ?? $model?->bin_name ?? "#{$value}");
        }
        return Str::headline((string) $value);
    }
}
