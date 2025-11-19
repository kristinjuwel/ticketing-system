<div class="min-h-screen bg-slate-100 px-4 py-6 md:px-8">

    {{-- Top bar --}}
    <header class="mx-auto max-w-7xl mb-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Ticket Desk (Admin)
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage all user tickets. Drag between columns or use quick actions.
                </p>
            </div>

            <div class="flex w-full flex-wrap items-center gap-3 md:w-auto md:flex-nowrap">
                {{-- Search --}}
                <div class="relative flex-1 md:w-56">
                    <span class="pointer-events-none absolute inset-y-0 left-2 flex items-center text-slate-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input
                        type="text"
                        wire:model.live="search"
                        placeholder="Search tickets, users..."
                        class="w-full rounded-md border border-slate-300 bg-white py-2 pl-8 pr-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-400 focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                    >
                </div>

                {{-- Visibility filter --}}
                <select
                    wire:model.live="filterVisibility"
                    class="w-32 rounded-md border border-slate-300 bg-white px-2 py-2 text-xs text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                >
                    <option value="all">All</option>
                    <option value="public">Public</option>
                    <option value="private">Private</option>
                </select>

                {{-- Priority filter --}}
                <select
                    wire:model.live="filterPriority"
                    class="w-32 rounded-md border border-slate-300 bg-white px-2 py-2 text-xs text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                >
                    <option value="all">All priorities</option>
                    <option value="normal">Normal</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>

                {{-- View toggle --}}
                <div class="inline-flex rounded-md border border-slate-200 bg-slate-50 p-0.5 text-xs font-medium text-slate-600 shadow-sm">
                    <button
                        type="button"
                        wire:click="$set('viewMode', 'kanban')"
                        class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 transition
                            {{ $viewMode === 'kanban' ? 'bg-white text-slate-900 shadow-sm' : 'hover:bg-slate-100' }}"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                        </svg>
                        
                        Kanban
                    </button>
                    <button
                        type="button"
                        wire:click="$set('viewMode', 'list')"
                        class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 transition
                            {{ $viewMode === 'list' ? 'bg-white text-slate-900 shadow-sm' : 'hover:bg-slate-100' }}"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                        </svg>
                        List
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl">

        {{-- LIST VIEW --}}
        @if($viewMode === 'list')
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Title</th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">User</th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Priority</th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Assignee</th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Created</th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($allTickets as $ticket)
                                @php
                                    $statusColors = [
                                        'open' => 'bg-emerald-100 text-emerald-700',
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'resolved' => 'bg-slate-100 text-slate-700',
                                    ];
                                    $priorityColors = [
                                        'urgent' => 'bg-red-100 text-red-700',
                                        'high'   => 'bg-amber-100 text-amber-700',
                                        'normal' => 'bg-slate-100 text-slate-700',
                                    ];
                                    $statusClass   = $statusColors[$ticket->status] ?? $statusColors['open'];
                                    $priorityClass = $priorityColors[$ticket->priority] ?? $priorityColors['normal'];
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="max-w-[260px] px-4 py-3 align-top">
                                        <div class="truncate text-sm font-medium text-slate-900">
                                            {{ $ticket->title }}
                                        </div>
                                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">
                                            {{ Str::limit($ticket->description, 120) }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-700">
                                        {{ $ticket->owner->name ?? 'User' }}
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $statusClass }}">
                                            {{ ucfirst($ticket->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $priorityClass }}">
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-700">
                                        {{ $ticket->assignee->name ?? 'Unassigned' }}
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-500 whitespace-nowrap">
                                        {{ $ticket->created_at?->diffForHumans() }}
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex justify-end gap-2 text-xs">
                                            <button
                                                type="button"
                                                wire:click="openTicket({{ $ticket->id }})"
                                                class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                                            >
                                                View
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-sm text-slate-500">
                                        No tickets found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- KANBAN VIEW --}}
        @if($viewMode === 'kanban')
            @php
                $columns = [
                    'open'     => ['label' => 'Open',     'dot' => 'bg-emerald-500', 'tickets' => $openTickets],
                    'pending'  => ['label' => 'Pending',  'dot' => 'bg-amber-500',   'tickets' => $pendingTickets],
                    'resolved' => ['label' => 'Resolved', 'dot' => 'bg-slate-400',   'tickets' => $resolvedTickets],
                ];
            @endphp

            <div class="grid gap-4 md:grid-cols-3">
                @foreach($columns as $statusKey => $meta)
                    <section
                        class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                        ondragover="event.preventDefault()"
                        ondrop="
                            event.preventDefault();
                            const id = event.dataTransfer.getData('text/plain');
                            if (id) {
                                Livewire.dispatch('adminTicketDropped', { ticketId: id, status: '{{ $statusKey }}' });
                            }
                        "
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full {{ $meta['dot'] }}"></span>
                                <h2 class="text-sm font-semibold text-slate-900">{{ $meta['label'] }}</h2>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                                {{ $meta['tickets']->count() }} ticket{{ $meta['tickets']->count() === 1 ? '' : 's' }}
                            </span>
                        </div>

                        <div class="mt-1 flex-1 space-y-2 overflow-y-auto max-h-[70vh] pr-1">
                            @forelse($meta['tickets'] as $ticket)
                                @php
                                    $priorityColors = [
                                        'urgent' => 'bg-red-100 text-red-700',
                                        'high'   => 'bg-amber-100 text-amber-700',
                                        'normal' => 'bg-slate-100 text-slate-700',
                                    ];
                                    $priorityClass = $priorityColors[$ticket->priority] ?? $priorityColors['normal'];
                                @endphp

                                <div
                                    class="group rounded-lg border border-slate-200 bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md"
                                    draggable="true"
                                    ondragstart="event.dataTransfer.setData('text/plain', '{{ $ticket->id }}');"
                                >
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <h3 class="truncate text-sm font-semibold text-slate-900">
                                                {{ $ticket->title }}
                                            </h3>
                                            <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">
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
                                        <span>
                                            {{ $ticket->assignee->name ?? 'Unassigned' }}
                                        </span>
                                    </div>

                                    <div class="mt-2 flex items-center justify-between text-[11px]">
                                        <button
                                            type="button"
                                            wire:click="openTicket({{ $ticket->id }})"
                                            class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-50"
                                        >
                                            View
                                        </button>

                                        <div class="flex gap-1">
                                            @if($statusKey !== 'open')
                                                <button
                                                    type="button"
                                                    wire:click="updateStatusQuick({{ $ticket->id }}, 'open')"
                                                    class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-medium text-slate-700 hover:bg-slate-100"
                                                >
                                                    ← Open
                                                </button>
                                            @endif
                                            @if($statusKey !== 'pending')
                                                <button
                                                    type="button"
                                                    wire:click="updateStatusQuick({{ $ticket->id }}, 'pending')"
                                                    class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-medium text-slate-700 hover:bg-slate-100"
                                                >
                                                    Pending
                                                </button>
                                            @endif
                                            @if($statusKey !== 'resolved')
                                                <button
                                                    type="button"
                                                    wire:click="updateStatusQuick({{ $ticket->id }}, 'resolved')"
                                                    class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-[10px] font-medium text-slate-700 hover:bg-slate-100"
                                                >
                                                    ✓ Resolved
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="mt-4 text-xs text-slate-500">
                                    No {{ strtolower($meta['label']) }} tickets.
                                </p>
                            @endforelse
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </main>
    {{-- Ticket details modal --}}
    @if($showModal && $currentTicket)
        <div
            class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 px-4 py-6"
            x-data
        >
            <div class="relative w-full max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-2xl">
                {{-- Close button --}}
                <button
                    wire:click="closeModal"
                    class="absolute right-3 top-3 rounded-full p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>

                {{-- Header --}}
                <div class="mb-4 flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold leading-tight text-slate-900">
                            {{ $currentTicket->title }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            From
                            <span class="font-medium text-slate-700">
                                {{ $currentTicket->owner->name ?? 'User' }}
                            </span>
                            · created {{ $currentTicket->created_at?->diffForHumans() }}
                        </p>
                    </div>

                    <div class="flex gap-2 pt-4">
                        <button
                            type="button"
                            wire:click="assignToMe"
                            class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-100"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Assign to me
                        </button>
                    </div>
                </div>

                {{-- Editable meta --}}
                @php
                    $adminId = auth()->id();
                    $isOwner = $currentTicket->user_id === $adminId;
                @endphp

                <div class="mb-4 grid gap-3 md:grid-cols-4">
                    {{-- Status --}}
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-slate-600">Status</label>
                        <select
                            wire:model="editStatus"
                            class="w-full rounded-md border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                        >
                            <option value="open">Open</option>
                            <option value="pending">Pending</option>
                            <option value="resolved">Resolved</option>
                        </select>
                    </div>

                    {{-- Priority --}}
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-slate-600">Priority</label>
                        <select
                            wire:model="editPriority"
                            class="w-full rounded-md border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                        >
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>

                    {{-- Visibility (only editable if admin is owner) --}}
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-slate-600">Visibility</label>

                        @if($isOwner)
                            <div class="flex items-center gap-2">
                                <input
                                    id="edit_is_public"
                                    type="checkbox"
                                    wire:model.live="editIsPublic"
                                    class="h-3.5 w-3.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                                >
                                <label for="edit_is_public" class="text-xs text-slate-700">
                                    Public ticket (visible to admin)
                                </label>
                            </div>
                        @else
                            {{-- Read-only pill, no toggle --}}
                            <div class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700">
                                {{ $currentTicket->is_public ? 'Public (user allowed access)' : 'Private (user only)' }}
                            </div>
                        @endif
                    </div>

                    {{-- Assigned to --}}
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-slate-600">Assigned to</label>
                        <div class="rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs text-slate-700">
                            {{ $currentTicket->assignee->name ?? 'Unassigned' }}
                        </div>
                    </div>
                </div>


                {{-- Description --}}
                <div class="mb-4 rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                    <h3 class="mb-1 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Description
                    </h3>
                    <p class="whitespace-pre-line text-sm text-slate-800">
                        {{ $currentTicket->description }}
                    </p>
                </div>

                {{-- Notes --}}
                <div class="grid gap-4 md:grid-cols-2">
                    {{-- Existing notes --}}
                    <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                        <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Notes
                        </h3>

                        <div class="max-h-56 space-y-2 overflow-y-auto pr-1 custom-scrollbar">
                            @forelse($currentTicket->notes->sortByDesc('created_at') as $note)
                                <div class="rounded-md border border-slate-200 bg-white px-3 py-2">
                                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                                        <span>
                                            {{ $note->user->name ?? 'User' }}
                                            · {{ $note->created_at?->diffForHumans() }}
                                        </span>
                                        @if($note->is_internal)
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-medium text-amber-700">
                                                Internal
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs text-slate-800">
                                        {{ $note->body }}
                                    </p>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500">
                                    No notes yet.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Add note --}}
                    <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                        <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Add note
                        </h3>

                        <div class="space-y-2">
                            <textarea
                                wire:model="noteBody"
                                rows="4"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                                placeholder="Add a public or internal note about this ticket..."
                            ></textarea>
                            @error('noteBody')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror

                            <div class="flex items-center justify-between">
                                <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                    <input
                                        type="checkbox"
                                        wire:model="noteIsInternal"
                                        class="h-3.5 w-3.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                                    >
                                    <span>Internal (admin-only) note</span>
                                </label>

                                <button
                                    type="button"
                                    wire:click="addNote"
                                    class="inline-flex items-center rounded-md bg-slate-900 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-800"
                                >
                                    Add note
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer actions --}}
                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        wire:click="closeModal"
                        class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                    >
                        Close
                    </button>
                    <button
                        type="button"
                        wire:click="saveTicket"
                        class="inline-flex items-center rounded-md bg-slate-900 px-4 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-800"
                    >
                        Save changes
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
