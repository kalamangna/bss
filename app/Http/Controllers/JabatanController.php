<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JabatanController extends Controller
{
    public function index(): View
    {
        return view('jabatan.index', [
            'jabatans' => Jabatan::query()
                ->with(['parent', 'aparatur'])
                ->orderBy('urutan')
                ->orderBy('nama')
                ->get(),
        ]);
    }

    public function show(Jabatan $jabatan): View
    {
        return view('jabatan.show', [
            'jabatan' => $jabatan->load(['parent', 'aparatur', 'children']),
        ]);
    }

    public function create(): View
    {
        return view('jabatan.create', [
            'parentJabatans' => Jabatan::query()->orderBy('urutan')->orderBy('nama')->get(),
        ]);
    }

    public function edit(Jabatan $jabatan): View
    {
        $excludedIds = $this->descendantIds($jabatan);

        return view('jabatan.edit', [
            'jabatan' => $jabatan,
            'parentJabatans' => Jabatan::query()
                ->whereNotIn('id', [$jabatan->id, ...$excludedIds])
                ->orderBy('urutan')
                ->orderBy('nama')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Jabatan::create($this->validatedData($request));

        return to_route('jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $jabatan->update($this->validatedData($request, $jabatan));

        return to_route('jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        if ($jabatan->children()->exists() || $jabatan->aparatur()->exists()) {
            return to_route('jabatan.index')->withErrors([
                'jabatan' => 'Jabatan tidak dapat dihapus karena masih memiliki jabatan turunan atau aparatur.',
            ]);
        }

        $jabatan->delete();

        return to_route('jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Jabatan $jabatan = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', 'integer', 'exists:jabatans,id'],
            'urutan' => ['required', 'integer', 'min:0', 'max:65535'],
            'status_aktif' => ['required', 'boolean'],
        ]);

        if ($jabatan && $data['parent_id'] !== null && $this->isDescendant($jabatan, (int) $data['parent_id'])) {
            throw ValidationException::withMessages([
                'parent_id' => 'Jabatan tidak dapat dipindahkan ke dalam hierarki turunannya sendiri.',
            ]);
        }

        return $data;
    }

    private function isDescendant(Jabatan $jabatan, int $candidateId): bool
    {
        $visited = [];
        $currentId = $candidateId;

        while ($currentId !== null) {
            $currentId = (int) $currentId;

            if (in_array($currentId, $visited, true)) {
                break;
            }

            if ($currentId === $jabatan->id) {
                return true;
            }

            $visited[] = $currentId;
            $currentId = Jabatan::query()->whereKey($currentId)->value('parent_id');
        }

        return false;
    }

    /**
     * @return Collection<int, int>
     */
    private function descendantIds(Jabatan $jabatan): Collection
    {
        $descendantIds = collect();
        $parentIds = collect([$jabatan->id]);

        while ($parentIds->isNotEmpty()) {
            $children = Jabatan::query()
                ->whereIn('parent_id', $parentIds)
                ->pluck('id');

            $newIds = $children->diff($descendantIds);
            if ($newIds->isEmpty()) {
                break;
            }

            $descendantIds = $descendantIds->merge($newIds);
            $parentIds = $newIds;
        }

        return $descendantIds;
    }
}
