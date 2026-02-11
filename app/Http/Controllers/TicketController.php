<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tickets = Ticket::query()
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $ticket = new Ticket();
        return view('tickets.create', compact('ticket'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        try {
            Ticket::create($data);
            return redirect()->route('tickets.index')
                ->with('success', 'Tiket berhasil ditambahkan.');
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Gagal menambahkan tiket: '.$e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket): View
    {
        return view('tickets.edit', compact('ticket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $this->validatedData($request);

        try {
            $ticket->update($data);
            return redirect()->route('tickets.index')
                ->with('success', 'Tiket berhasil diperbarui.');
        } catch (QueryException $e) {
            return back()->withInput()
                ->with('error', 'Gagal memperbarui tiket: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        try {
            $ticket->delete();
            return redirect()->route('tickets.index')
                ->with('success', 'Tiket berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->with('error', 'Gagal menghapus tiket: '.$e->getMessage());
        }
    }

    /**
     * Validate request data for creating/updating a ticket.
     *
     * @return array<string, mixed>
     */
    protected function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:draft,available,sold_out'],
            'event_date' => ['required', 'date'],
        ]);
    }
}

