<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // 1. Tampilkan semua tugas
    public function index()
    {
        $tasks = Task::orderBy('is_completed', 'asc')
                     ->orderBy('created_at', 'desc')
                     ->get();
                     
        return view('tasks', compact('tasks'));
    }

    // 2. Simpan tugas baru (CREATE)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        Task::create([
            'title' => $request->title,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Hore! Tugas baru berhasil ditambah! ✨');
    }

    // 3. Update judul tugas ATAU status selesai (UPDATE)
    public function update(Request $request, Task $task)
    {
        // Jika ada input 'title', berarti sedang edit judul dari modal
        if ($request->has('title')) {
            $request->validate([
                'title' => 'required|max:255',
            ]);

            $task->update([
                'title' => $request->title,
            ]);

            return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui! 🌸');
        }

        // Jika tidak ada input 'title', berarti cuma klik ceklis status
        $task->update([
            'is_completed' => !$task->is_completed,
        ]);

        return redirect()->route('tasks.index');
    }

    // 4. Hapus tugas (DELETE)
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus! 😊');
    }
}