<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $materiList = Materi::query()->orderBy('id')->get();
        $activeSlug = $request->get('tab');

        if ($materiList->isEmpty()) {
            return view('materi.index', [
                'materiList' => collect(),
                'activeMateri' => null,
            ]);
        }

        $activeMateri = $activeSlug
            ? $materiList->firstWhere('slug', $activeSlug)
            : null;

        if (! $activeMateri) {
            $activeMateri = $materiList->first();
        }

        return view('materi.index', compact('materiList', 'activeMateri'));
    }

    public function create()
    {
        return view('materi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string|max:500',
            'konten' => 'required|string',
            'icon' => 'nullable|string|max:1000',
        ], [
            'judul.required' => 'Judul materi wajib diisi.',
            'deskripsi_singkat.required' => 'Deskripsi singkat wajib diisi.',
            'konten.required' => 'Konten materi wajib diisi.',
        ]);

        $slug = $this->makeUniqueSlug($validated['judul']);

        Materi::create([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'konten' => $validated['konten'],
            'icon' => ($validated['icon'] ?? null) ?: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        ]);

        return redirect()->route('materi.index', ['tab' => $slug])->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Materi $materi)
    {
        return view('materi.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string|max:500',
            'konten' => 'required|string',
            'icon' => 'nullable|string|max:1000',
        ], [
            'judul.required' => 'Judul materi wajib diisi.',
            'deskripsi_singkat.required' => 'Deskripsi singkat wajib diisi.',
            'konten.required' => 'Konten materi wajib diisi.',
        ]);

        $slug = $materi->slug;
        if ($materi->judul !== $validated['judul']) {
            $slug = $this->makeUniqueSlug($validated['judul'], $materi->id);
        }

        $materi->update([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'konten' => $validated['konten'],
            'icon' => ($validated['icon'] ?? null) ?: $materi->icon,
        ]);

        return redirect()->route('materi.index', ['tab' => $materi->slug])->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $materi->delete();

        return redirect()->route('materi.index')->with('success', 'Materi berhasil dihapus.');
    }

    protected function makeUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        if ($base === '') {
            $base = 'materi';
        }

        $slug = $base;
        $counter = 2;
        while (Materi::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
