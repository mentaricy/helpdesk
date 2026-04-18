<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index()
    {
        $query = Pengaduan::query();

        if (auth()->user()->role !== 'admin') {
            $query->where('id_user', auth()->id());
        }

        $pengaduan = $query->orderBy('tanggal_lapor', 'desc')->paginate(10);
        return view('pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi_laporan' => 'required|string|min:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['id_user'] = auth()->id();
        $validated['status'] = 'pending';
        $validated['tanggal_lapor'] = now()->toDateString();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('pengaduan', $filename, 'public');
            $validated['foto'] = 'pengaduan/' . $filename;
        }

        Pengaduan::create($validated);

        return redirect('/dashboard')->with('success', '✅ Pengaduan berhasil dibuat! Terima kasih telah melaporkan.');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->id_user !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        return view('pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->id_user !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        return view('pengaduan.edit', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->id_user !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui pengaduan ini.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi_laporan' => 'required|string|min:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:pending,diproses,selesai,ditolak',
        ]);

        if ($request->hasFile('foto')) {
            if ($pengaduan->foto && Storage::disk('public')->exists($pengaduan->foto)) {
                Storage::disk('public')->delete($pengaduan->foto);
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('pengaduan', $filename, 'public');
            $validated['foto'] = 'pengaduan/' . $filename;
        } else {
            unset($validated['foto']);
        }

        if (auth()->user()->role !== 'admin') {
            unset($validated['status']);
        }

        $pengaduan->update($validated);

        return redirect()->route('dashboard')->with('success', '✅ Pengaduan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->id_user !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk menghapus pengaduan ini.');
        }

        if ($pengaduan->foto && Storage::disk('public')->exists($pengaduan->foto)) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        $pengaduan->delete();

        return redirect()->route('dashboard')->with('success', '✅ Pengaduan berhasil dihapus.');
    }
}
