<div class="min-h-screen bg-slate-100 px-4 py-6 md:px-8">

    {{-- Header --}}
    <header class="mx-auto max-w-5xl mb-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Tickets
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Create and track your support tickets.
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
                        placeholder="Search your tickets..."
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
                    <option value="archived">Archived</option>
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

                {{-- Show archived checkbox --}}
                <label class="inline-flex items-center gap-1 text-xs text-slate-700">
                    <input
                        type="checkbox"
                        wire:model.live="showArchived"
                        class="h-3.5 w-3.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                    >
                    Show archived
                </label>

                {{-- View toggle --}}
                <div class="inline-flex rounded-md border border-slate-200 bg-slate-50 p-0.5 text-xs font-medium text-slate-600 shadow-sm">
                    <button
                        type="button"
                        wire:click="$set('viewMode', 'list')"
                        class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 transition
                            {{ $viewMode === 'list' ? 'bg-white text-slate-900 shadow-sm' : 'hover:bg-slate-100' }}"
                    >
                        {{-- list icon --}}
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
                    <button
                        type="button"
                        wire:click="$set('viewMode', 'kanban')"
                        class="inline-flex items-center gap-1 rounded-md px-2.5 py-1.5 transition
                            {{ $viewMode === 'kanban' ? 'bg-white text-slate-900 shadow-sm' : 'hover:bg-slate-100' }}"
                    >
                        {{-- kanban icon --}}
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                        </svg>
                        Kanban
                    </button>
                </div>

                {{-- New ticket --}}
                <button
                    type="button"
                    wire:click="create"
                    class="inline-flex items-center gap-2 rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-slate-800"
                >
                    <span class="text-lg leading-none">＋</span>
                    New Ticket
                </button>
            </div>

        </div>
    </header>

    {{-- CONTENT --}}
    <main class="mx-auto max-w-5xl">

        {{-- LIST VIEW --}}
        @if($viewMode === 'list')
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Title
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Priority
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Created
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500 text-right">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($tickets as $ticket)
                                @php
                                    $statusColors = [
                                        'open' => 'bg-emerald-100 text-emerald-700',
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'resolved' => 'bg-slate-100 text-slate-700',
                                    ];
                                    $priorityColors = [
                                        'urgent' => 'bg-red-100 text-red-700',
                                        'high'   => 'bg-orange-100 text-orange-700',
                                        'normal' => 'bg-slate-100 text-slate-700',
                                    ];
                                    $statusClass = $statusColors[$ticket->status] ?? $statusColors['open'];
                                    $priorityClass = $priorityColors[$ticket->priority] ?? $priorityColors['normal'];
                                    $rowDim = $ticket->is_archived ? 'opacity-60' : '';
                                @endphp
                                <tr class="hover:bg-slate-50/70 {{ $rowDim }}">
                                    <td class="max-w-[260px] px-4 py-3 align-top">
                                        <div class="truncate text-sm font-medium text-slate-900">
                                            {{ $ticket->title }}
                                        </div>
                                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">
                                            {{ Str::limit($ticket->description, 120) }}
                                        </p>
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
                                    <td class="px-4 py-3 align-top text-xs text-slate-500 whitespace-nowrap">
                                        {{ $ticket->created_at?->diffForHumans() }}
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex justify-end gap-2 text-xs">
                                            <button
                                                type="button"
                                                wire:click="view({{ $ticket->id }})"
                                                class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                                            >
                                                View
                                            </button>
                                            <button
                                                type="button"
                                                wire:click="edit({{ $ticket->id }})"
                                                class="inline-flex items-center rounded-md bg-slate-900 px-2.5 py-1 text-xs font-medium text-white shadow-sm hover:bg-slate-800"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                wire:click="confirmArchive({{ $ticket->id }})"
                                                class="inline-flex items-center rounded-md border border-amber-200 bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100"
                                                title="Archive"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="4" rx="1"></rect>
                                                    <path d="M5 7v11a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7"></path>
                                                    <path d="M10 12h4"></path>
                                                </svg>
                                            </button>
                                            <button
                                                type="button"
                                                wire:click="confirmDelete({{ $ticket->id }})"
                                                class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2 py-1 text-xs font-medium text-red-700 hover:bg-red-100"
                                                title="Delete"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">
                                        You don’t have any tickets yet. Click
                                        <span class="font-semibold text-slate-700">“New Ticket”</span>
                                        to create your first one.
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
            $byStatus = [
                'open' => $tickets->where('status', 'open'),
                'pending' => $tickets->where('status', 'pending'),
                'resolved' => $tickets->where('status', 'resolved'),
            ];
            $statusMeta = [
                'open' => ['label' => 'Open', 'dot' => 'bg-emerald-500'],
                'pending' => ['label' => 'Pending', 'dot' => 'bg-amber-500'],
                'resolved' => ['label' => 'Resolved', 'dot' => 'bg-slate-400'],
            ];
        @endphp

        <div class="grid gap-4 md:grid-cols-3">
            @foreach (['open', 'pending', 'resolved'] as $statusKey)
                @php
                    $columnTickets = $byStatus[$statusKey];
                    $meta = $statusMeta[$statusKey];
                @endphp

                <section
                    class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-sm"
                    ondragover="event.preventDefault()"
                    ondrop="
                        event.preventDefault();
                        const id = event.dataTransfer.getData('text/plain');
                        if (id) {
                            Livewire.dispatch('ticketDropped', { ticketId: id, status: '{{ $statusKey }}' });
                        }
                    "
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full {{ $meta['dot'] }}"></span>
                            <h2 class="text-sm font-semibold text-slate-900">{{ $meta['label'] }}</h2>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                            {{ $columnTickets->count() }} ticket{{ $columnTickets->count() === 1 ? '' : 's' }}
                        </span>
                    </div>

                    <div class="mt-1 flex-1 space-y-2 overflow-y-auto max-h-[60vh] pr-1">
                        @forelse($columnTickets as $ticket)
                            @php
                                $priorityColors = [
                                    'urgent' => 'bg-red-100 text-red-700',
                                    'high'   => 'bg-orange-100 text-orange-700',
                                    'normal' => 'bg-slate-100 text-slate-700',
                                ];
                                $priorityClass = $priorityColors[$ticket->priority] ?? $priorityColors['normal'];
                                $cardDim = $ticket->is_archived ? 'opacity-60' : '';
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
                                        {{ $ticket->created_at?->diffForHumans() }}
                                    </span>
                                </div>

                                <div class="mt-2 flex items-center justify-end gap-2 text-[11px]">
                                    <button
                                        type="button"
                                        wire:click="view({{ $ticket->id }})"
                                        class="rounded-md border border-slate-200 bg-white px-2 py-1 text-[11px] font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        View
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="edit({{ $ticket->id }})"
                                        class="rounded-md bg-slate-900 px-2 py-1 text-[11px] font-medium text-white hover:bg-slate-800"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="confirmArchive({{ $ticket->id }})"
                                        class="rounded-md border border-amber-200 bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 hover:bg-amber-100"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="4" rx="1"></rect>
                                            <path d="M5 7v11a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7"></path>
                                            <path d="M10 12h4"></path>
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="confirmDelete({{ $ticket->id }})"
                                        class="rounded-md border border-red-200 bg-red-50 px-2 py-1 text-[11px] font-medium text-red-700 hover:bg-red-100"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                        </svg>
                                    </button>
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

    {{-- Create/Edit modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 px-4 py-6">
            <div class="relative w-full max-w-lg rounded-xl border border-slate-200 bg-white p-6 shadow-2xl">
                {{-- Close button --}}
                <button
                    type="button"
                    wire:click="closeModal"
                    class="absolute right-3 top-3 rounded-full p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>

                <h2 class="mb-4 text-lg font-semibold text-slate-900">
                    {{ $editingId ? 'Edit Ticket' : 'Create Ticket' }}
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    {{-- Title --}}
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-slate-700">
                            Title
                        </label>
                        <input
                            type="text"
                            wire:model="title"
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                            placeholder="Short summary of your issue"
                        >
                        @error('title')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="space-y-1">
                        <label class="text-xs font-medium text-slate-700">
                            Description
                        </label>
                        <textarea
                            wire:model="description"
                            rows="5"
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                            placeholder="Describe your issue in more detail..."
                        ></textarea>
                        @error('description')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Priority + visibility --}}
                    <div class="flex flex-col gap-3 md:flex-row md:items-center">
                        <div class="w-full md:w-1/2 space-y-1">
                            <label class="text-xs font-medium text-slate-700">
                                Priority
                            </label>
                            <select
                                wire:model="priority"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                            >
                                <option value="normal">Normal</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                            @error('priority')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-2 md:w-1/2 mt-1 md:mt-6">
                            <input
                                id="is_public"
                                type="checkbox"
                                wire:model.live="is_public"
                                class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                            >
                            <label for="is_public" class="text-xs text-slate-700">
                                Public ticket (admin can see)
                            </label>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end gap-2">
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-xs font-medium text-white shadow-sm hover:bg-slate-800"
                        >
                            {{ $editingId ? 'Save changes' : 'Create ticket' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- View modal --}}
    @if($showViewModal && $currentTicket)
        <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 px-4 py-6">
            <div class="relative w-full max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-2xl">
                {{-- Close button --}}
                <button
                    type="button"
                    wire:click="closeViewModal"
                    class="absolute right-3 top-3 rounded-full p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>

                {{-- Header --}}
                <div class="mb-4 flex flex-col gap-1">
                    <h2 class="text-lg font-semibold text-slate-900">
                        {{ $currentTicket->title }}
                    </h2>
                    <p class="text-xs text-slate-500">
                        Created {{ $currentTicket->created_at?->diffForHumans() }}
                    </p>
                    <div class="flex flex-wrap gap-2 text-[11px]">
                        @php
                            $statusColors = [
                                'open' => 'bg-emerald-100 text-emerald-700',
                                'pending' => 'bg-amber-100 text-amber-700',
                                'resolved' => 'bg-slate-100 text-slate-700',
                            ];
                            $priorityColors = [
                                'urgent' => 'bg-red-100 text-red-700',
                                'high'   => 'bg-orange-100 text-orange-700',
                                'normal' => 'bg-slate-100 text-slate-700',
                            ];
                            $statusClass = $statusColors[$currentTicket->status] ?? $statusColors['open'];
                            $priorityClass = $priorityColors[$currentTicket->priority] ?? $priorityColors['normal'];
                        @endphp

                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-medium {{ $statusClass }}">
                            Status: {{ ucfirst($currentTicket->status) }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-medium {{ $priorityClass }}">
                            Priority: {{ ucfirst($currentTicket->priority) }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-700">
                            {{ $currentTicket->is_public ? 'Public' : 'Private' }}
                        </span>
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

                {{-- Notes (user-visible only) --}}
                <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3 space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Notes
                    </h3>

                    @php
                        // User only sees public notes
                        $visibleNotes = $currentTicket->notes
                            ? $currentTicket->notes->where('is_internal', false)
                            : collect();
                    @endphp

                    {{-- Existing notes --}}
                    <div class="max-h-56 space-y-2 overflow-y-auto">
                        @forelse($visibleNotes as $note)
                            <div class="rounded-md border border-slate-200 bg-white px-3 py-2">
                                <div class="flex items-center justify-between text-[11px] text-slate-500">
                                    <span>
                                        {{ $note->user->name ?? 'User' }}
                                        · {{ $note->created_at?->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-800">
                                    {{ $note->body }}
                                </p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">
                                No notes have been added to this ticket yet.
                            </p>
                        @endforelse
                    </div>

                    {{-- Add note form --}}
                    <form wire:submit.prevent="addNote" class="space-y-2 pt-2 border-t border-slate-200">
                        <label class="text-xs font-medium text-slate-700">
                            Add a note
                        </label>
                        <textarea
                            wire:model="noteBody"
                            rows="3"
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                            placeholder="Write a message to the support team..."
                        ></textarea>
                        @error('noteBody')
                            <p class="text-xs text-red-500">{{ $message }}</p>
                        @enderror

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md bg-slate-900 px-3 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-slate-800"
                            >
                                Add note
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 flex justify-end">
                    <button
                        type="button"
                        wire:click="closeViewModal"
                        class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>




<!-- Modal -->
{{-- Archive confirm modal --}}
@if($confirmingArchiveId)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 px-4 py-6">
        <div class="w-full max-w-sm rounded-xl border border-amber-200 bg-white p-5 shadow-2xl">
            <h2 class="mb-2 text-sm font-semibold text-slate-900">
                Archive ticket?
            </h2>
            <p class="mb-4 text-xs text-slate-600">
                Archived tickets are hidden by default but can still be shown later.
            </p>
            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    wire:click="$set('confirmingArchiveId', null)"
                    class="inline-flex items-center rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    wire:click="archiveTicket"
                    class="inline-flex items-center rounded-md bg-amber-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-amber-700"
                >
                    Yes, archive
                </button>
            </div>
        </div>
    </div>
@endif

{{-- Delete confirm modal --}}
@if($confirmingDeleteId)
    <div class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 px-4 py-6">
        <div class="w-full max-w-sm rounded-xl border border-red-200 bg-white p-5 shadow-2xl">
            <h2 class="mb-2 text-sm font-semibold text-slate-900">
                Delete ticket?
            </h2>
            <p class="mb-4 text-xs text-slate-600">
                This action cannot be undone. The ticket and its notes will be permanently deleted.
            </p>
            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    wire:click="$set('confirmingDeleteId', null)"
                    class="inline-flex items-center rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    wire:click="deleteTicket"
                    class="inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700"
                >
                    Yes, delete
                </button>
            </div>
        </div>
    </div>
@endif
