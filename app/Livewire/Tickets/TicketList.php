<?php

namespace App\Livewire\Tickets;

use App\Models\Ticket;
use App\Models\TicketNote;
use Livewire\Component;
use Livewire\WithPagination;

class TicketList extends Component
{
    use WithPagination;

    public $search = '';
    public $viewMode = 'list';

    // create/edit modal
    public $showModal = false;
    public $editingId = null;

    // view modal
    public $showViewModal = false;
    public ?Ticket $currentTicket = null;

    // form fields
    public $title = '';
    public $description = '';
    public $priority = 'normal';
    public $is_public = true;
    public $noteBody = '';
    public $filterVisibility = 'all'; // all, public, private
    public $filterPriority   = 'all'; // all, normal, high, urgent
    public $showArchived     = false;

    public $confirmingDeleteId  = null;
    public $confirmingArchiveId = null;
    protected $queryString = ['search'];

    protected $rules = [
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'priority'    => 'required|in:normal,high,urgent',
        'is_public'   => 'boolean',
    ];

    protected $listeners = [
        'ticketDropped' => 'updateTicketStatusFromDrop',
    ];

    public function confirmArchive($ticketId)
    {
        $this->confirmingArchiveId = $ticketId;
    }

    public function archiveTicket()
    {
        if (! $this->confirmingArchiveId) return;

        $ticket = Ticket::where('user_id', auth()->id())
            ->findOrFail($this->confirmingArchiveId);

        $ticket->update(['is_archived' => true]);

        $this->confirmingArchiveId = null;

        if ($this->currentTicket && $this->currentTicket->id == $ticket->id) {
            $this->currentTicket->refresh();
        }
    }

    public function confirmDelete($ticketId)
    {
        $this->confirmingDeleteId = $ticketId;
    }

    public function deleteTicket()
    {
        if (!$this->confirmingDeleteId) return;

        $ticket = Ticket::where('user_id', auth()->id())
            ->findOrFail($this->confirmingDeleteId);

        $ticket->delete();

        $this->confirmingDeleteId = null;

        // Close modal if we were viewing it
        if ($this->currentTicket && $this->currentTicket->id == $ticket->id) {
            $this->closeViewModal();
        }
    }

    public function updateTicketStatusFromDrop($ticketId, $status)
    {
        if (! in_array($status, ['open', 'pending', 'resolved'], true)) {
            return;
        }

        $ticket = Ticket::where('user_id', auth()->id())->findOrFail($ticketId);

        $ticket->update([
            'status' => $status,
        ]);

        // If this ticket is currently open in the view modal, refresh it
        if ($this->currentTicket && $this->currentTicket->id == $ticketId) {
            $this->currentTicket->refresh();
        }

        // Re-render will happen automatically
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function addNote()
    {
        $this->validate([
            'noteBody' => 'required|string',
        ]);

        if (! $this->currentTicket) {
            return;
        }

        // Ensure the ticket belongs to this user
        $ticket = Ticket::where('user_id', auth()->id())
            ->findOrFail($this->currentTicket->id);

        TicketNote::create([
            'ticket_id'   => $ticket->id,
            'user_id'     => auth()->id(),
            'body'        => $this->noteBody,
            'is_internal' => false, // user notes are always public
        ]);

        $this->noteBody = '';

        // Refresh ticket + notes
        $this->currentTicket = Ticket::with(['notes.user'])
            ->where('user_id', auth()->id())
            ->findOrFail($ticket->id);
    }

    // open modal for creating a new ticket
    public function create()
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    // open modal for editing an existing ticket
    public function edit($ticketId)
    {
        $ticket = Ticket::where('user_id', auth()->id())->findOrFail($ticketId);

        $this->editingId   = $ticket->id;
        $this->title       = $ticket->title;
        $this->description = $ticket->description;
        $this->priority    = $ticket->priority;
        $this->is_public   = $ticket->is_public;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            // update
            $ticket = Ticket::where('user_id', auth()->id())->findOrFail($this->editingId);

            $ticket->update([
                'title'       => $this->title,
                'description' => $this->description,
                'priority'    => $this->priority,
                'is_public'   => $this->is_public,
            ]);
        } else {
            // create
            Ticket::create([
                'user_id'     => auth()->id(),
                'title'       => $this->title,
                'description' => $this->description,
                'priority'    => $this->priority,
                'is_public'   => $this->is_public,
                'status'      => 'open',
            ]);
        }

        $this->closeModal();
        $this->resetPage(); // refresh list
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    protected function resetForm()
    {
        $this->title       = '';
        $this->description = '';
        $this->priority    = 'normal';
        $this->is_public   = true;
        $this->editingId   = null;
    }

    public function view($ticketId)
    {
        $this->currentTicket = Ticket::with(['notes.user'])
            ->where('user_id', auth()->id()) // user can only see their own tickets
            ->findOrFail($ticketId);

        $this->noteBody = '';
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->currentTicket = null;
    }

    public function render()
    {
        $query = Ticket::query()
            ->where('user_id', auth()->id());

        // SEARCH
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // VISIBILITY + ARCHIVED FILTER
        if ($this->filterVisibility === 'archived') {
            $query->where('is_archived', true);
        } else {
            if (! $this->showArchived) {
                $query->where('is_archived', false);
            }

            if ($this->filterVisibility === 'public') {
                $query->where('is_public', true);
            } elseif ($this->filterVisibility === 'private') {
                $query->where('is_public', false);
            }
        }

        // PRIORITY FILTER
        if (in_array($this->filterPriority, ['normal', 'high', 'urgent'], true)) {
            $query->where('priority', $this->filterPriority);
        }

        // archived last
        $tickets = $query
            ->orderBy('is_archived')       // 0 (false) first, 1 (true) last
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.tickets.ticket-list', [
            'tickets' => $tickets,
        ]);
    }


}
