<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- BARU: untuk Query Builder & DB::transaction
use Illuminate\View\View;

class AdminEventController extends Controller
{
    public function index(): View
    {
        // DIUBAH (Slide 17 & 21): Tambah withCount('registrations') & paginate(20)
        $events = Event::query()
            ->withCount('registrations')
            ->orderBy('event_date')
            ->orderBy('id')
            ->paginate(20);

        // BARU (Slide 23): Query Builder untuk rekap jumlah event per kategori
        $rekapKategori = DB::table('events')
            ->select('category')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        // DIUBAH: Kirim $rekapKategori juga ke view
        return view('events.manage', compact('events', 'rekapKategori'));
    }
    public function create(): View
    {
        return view('events.form', ['event' => new Event()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Event::create($this->validatedData($request));
        return to_route('events.manage')->with('status', 'Event ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('events.form', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validatedData($request);

        // DIUBAH (Slide 26): Bungkus update + insert log ke dalam DB::transaction
        DB::transaction(function () use ($event, $data) {
            $event->update($data);

            DB::table('event_logs')->insert([
                'event_id' => $event->id,
                'action' => 'event_updated',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return to_route('events.manage')->with('status', 'Event dan log perubahan berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();
        return to_route('events.manage')->with('status', 'Event dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'event_date' => ['required', 'date_format:Y-m-d'],
        ]);
    }
}
