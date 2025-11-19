@php
    $priorityColors = [
        'urgent' => 'bg-red-100 text-red-700',
        'high'   => 'bg-amber-100 text-amber-700',
        'normal' => 'bg-slate-100 text-slate-700',
    ];
    $priorityClass = $priorityColors[$ticket->priority] ?? $priorityColors['normal'];
@endphp

<div class="group rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md">
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h3 class="truncate text-sm font-semibold text-slate-900">
                {{ $ticket->title }}
            </h3>
            <p class="mt-1 line-clamp-2 text-xs text-slate-500">
                {{ Str::limit($ticket->description, 120) }}
            </p>
        </div>

        <span class="ml-2 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $priorityClass }}">
            {{ ucfirst($ticket->priority) }}
        </span>
    </div>

    <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500">
        <span>
            {{ $ticket->owner->name ?? 'User' }}
            · {{ $ticket->created_at?->diffForHumans() }}
        </span>
        @if($ticket->assignee)
            <span class="truncate">
                Assigned to <span class="font-medium text-slate-700">{{ $ticket->assignee->name }}</span>
            </span>
        @else
            <span class="italic text-slate-400">Unassigned</span>
        @endif
    </div>

    <div class="mt-2 flex items-center justify-between">
        <button
            type="button"
            wire:click="openTicket({{ $ticket->id }})"
            class="inline-flex items-center text-xs font-medium text-slate-700 hover:text-slate-900"
        >
            View details
        </button>

        <div class="flex gap-1">
            @foreach($statusActions as $action)
                <button
                    type="button"
                    wire:click="updateStatusQuick({{ $ticket->id }}, '{{ $action['status'] }}')"
                    class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-medium text-slate-700 hover:bg-slate-100"
                >
                    {{ $action['label'] }}
                </button>
            @endforeach
        </div>
    </div>
</div>
