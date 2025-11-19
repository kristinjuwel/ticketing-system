<?php

namespace App\Livewire\Admin\Tickets;

use Livewire\Component;
use App\Models\Ticket;
use App\Models\TicketNote;

class AdminKanban extends Component
{
    public $search = '';
    public $viewMode = 'kanban';

    public $showModal = false;
    public ?Ticket $currentTicket = null;
    public $currentTicketId = null;

    public $editStatus = 'open';
    public $editPriority = 'normal';
    public $editIsPublic = true;
    public $filterVisibility = 'all'; // all, public, private
    public $filterPriority   = 'all'; // all, normal, high, urgent

    public $noteBody = '';
    public $noteIsInternal = false;

    protected $listeners = [
        'adminTicketDropped' => 'updateStatusFromDrop',
    ];

    protected $rules = [
        'editStatus'     => 'required|in:open,pending,resolved',
        'editPriority'   => 'required|in:normal,high,urgent',
        'editIsPublic'   => 'boolean',
        'noteBody'       => 'nullable|string',
        'noteIsInternal' => 'boolean',
    ];

    protected function visibleTicketsQuery()
    {
        $adminId = auth()->id();

        return Ticket::with(['owner', 'assignee', 'notes.user'])
            ->where(function ($q) use ($adminId) {
                $q->where('is_public', true)        // admin can see all public tickets
                ->orWhere('user_id', $adminId);   // and their own tickets (even if private)
            });
    }

    public function updatingSearch()
    {
        // just re-render
    }

    public function openTicket($ticketId)
    {
        $ticket = $this->visibleTicketsQuery()->findOrFail($ticketId);

        $this->currentTicket   = $ticket;
        $this->currentTicketId = $ticket->id;

        $this->editStatus   = $ticket->status;
        $this->editPriority = $ticket->priority;
        $this->editIsPublic = $ticket->is_public;

        $this->noteBody       = '';
        $this->noteIsInternal = false;

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->currentTicket   = null;
        $this->currentTicketId = null;
        $this->noteBody        = '';
        $this->noteIsInternal  = false;
    }

    public function saveTicket()
    {
        $this->validate([
            'editStatus'   => 'required|in:open,pending,resolved',
            'editPriority' => 'required|in:normal,high,urgent',
            'editIsPublic' => 'boolean',
        ]);

        if (! $this->currentTicketId) {
            return;
        }

        // Only operate on tickets admin is allowed to see
        $ticket = $this->visibleTicketsQuery()->findOrFail($this->currentTicketId);

        // Always allow status/priority update
        $data = [
            'status'   => strtolower($this->editStatus),
            'priority' => strtolower($this->editPriority),
        ];

        // Only allow changing is_public if admin is the owner
        if ((int) $ticket->user_id === (int) auth()->id()) {
            $data['is_public'] = $this->editIsPublic;
        }

        $ticket->update($data);

        $this->currentTicket = $ticket->fresh(['owner', 'assignee', 'notes.user']);
    }

    public function assignToMe()
    {
        if (! $this->currentTicketId) {
            return;
        }

        $ticket = Ticket::findOrFail($this->currentTicketId);

        $ticket->update([
            'assigned_to' => auth()->id(),
        ]);

        $this->currentTicket = $ticket->fresh(['owner', 'assignee', 'notes.user']);
    }

    public function addNote()
    {
        $this->validate([
            'noteBody'       => 'required|string',
            'noteIsInternal' => 'boolean',
        ]);

        if (! $this->currentTicketId) {
            return;
        }

        TicketNote::create([
            'ticket_id'   => $this->currentTicketId,
            'user_id'     => auth()->id(),
            'body'        => $this->noteBody,
            'is_internal' => $this->noteIsInternal,
        ]);

        $this->noteBody       = '';
        $this->noteIsInternal = false;

        $this->currentTicket = Ticket::with(['owner', 'assignee', 'notes.user'])
            ->findOrFail($this->currentTicketId);
    }

    public function updateStatusQuick($ticketId, $status)
    {
        if (! in_array($status, ['open', 'pending', 'resolved'], true)) {
            return;
        }

        $ticket = Ticket::findOrFail($ticketId);
        $ticket->update(['status' => $status]);

        if ($this->currentTicketId === $ticketId) {
            $this->currentTicket = $ticket->fresh(['owner', 'assignee', 'notes.user']);
            $this->editStatus    = $this->currentTicket->status;
        }
    }

    public function updateStatusFromDrop($ticketId, $status)
    {
        if (! in_array($status, ['open', 'pending', 'resolved'], true)) {
            return;
        }

        $ticket = Ticket::findOrFail($ticketId);
        $ticket->update(['status' => $status]);

        if ($this->currentTicketId === $ticketId) {
            $this->currentTicket = $ticket->fresh(['owner', 'assignee', 'notes.user']);
            $this->editStatus    = $this->currentTicket->status;
        }
    }

    public function render()
    {
        $query = $this->visibleTicketsQuery();

        if ($this->search) {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                ->orWhere('description', 'like', $search)
                ->orWhereHas('owner', function ($q2) use ($search) {
                    $q2->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search);
                });
            });
        }

        // Visibility filter (remember visibleTicketsQuery already enforces privacy)
        if ($this->filterVisibility === 'public') {
            $query->where('is_public', true);
        } elseif ($this->filterVisibility === 'private') {
            // "Private" for admin = their own private tickets only
            $query->where('is_public', false)
                ->where('user_id', auth()->id());
        }

        // Priority filter
        if (in_array($this->filterPriority, ['normal', 'high', 'urgent'], true)) {
            $query->where('priority', $this->filterPriority);
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.admin.tickets.admin-kanban', [
            'allTickets'      => $tickets,
            'openTickets'     => $tickets->where('status', 'open'),
            'pendingTickets'  => $tickets->where('status', 'pending'),
            'resolvedTickets' => $tickets->where('status', 'resolved'),
        ]);
    }


}
